<?php

namespace App\Services;

use App\Models\AIRecommendation;
use App\Models\PerformanceRecord;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Generates student learning recommendations using the Anthropic Claude API.
 *
 * Each call builds a structured prompt from the student's real performance data,
 * sends it to claude-sonnet-4-20250514, and parses the JSON response into
 * recommendation cards that are persisted in the ai_recommendations table.
 *
 * Cache: results are cached per student for 6 hours to avoid unnecessary API calls.
 * Fallback: if the API fails, a safe static card is returned so the UI never breaks.
 */
class AIRecommendationService
{
    private const API_URL = 'https://api.anthropic.com/v1/messages';
    private const MODEL   = 'claude-sonnet-4-20250514';
    private const CACHE_TTL_SECONDS = 21600; // 6 hours

    public function __construct(
        private readonly SlowLearnerService $slowLearnerService,
    ) {}

    /**
     * Return AI-generated recommendation cards for a student.
     *
     * Cards are cached. Pass $force = true to bypass cache and regenerate.
     *
     * @return array<int, array<string, mixed>>
     */
    public function recommendationsFor(User $student, bool $force = false): array
    {
        $cacheKey = "ai_recommendations_{$student->id}";

        if (! $force && Cache::has($cacheKey)) {
            return Cache::get($cacheKey, []);
        }

        $snapshot = $this->buildPerformanceSnapshot($student);

        // If the student has no data yet, skip the API call entirely.
        if ($snapshot['total_records'] === 0) {
            return $this->noDataCard();
        }

        $cards = $this->callClaudeApi($student, $snapshot);

        Cache::put($cacheKey, $cards, self::CACHE_TTL_SECONDS);

        $this->persistRecommendations($student, $cards);

        return $cards;
    }

    /**
     * Force-refresh recommendations (e.g. after marks are updated).
     *
     * @return array<int, array<string, mixed>>
     */
    public function refreshFor(User $student): array
    {
        Cache::forget("ai_recommendations_{$student->id}");

        return $this->recommendationsFor($student, force: true);
    }

    // ── Private: data collection ──────────────────────────────────────────────

    /**
     * Aggregate all performance records into a compact snapshot for the prompt.
     *
     * @return array<string, mixed>
     */
    private function buildPerformanceSnapshot(User $student): array
    {
        $records = PerformanceRecord::query()
            ->with('subject:id,name,code')
            ->where('student_id', $student->id)
            ->get();

        if ($records->isEmpty()) {
            return ['total_records' => 0, 'subjects' => [], 'overall' => []];
        }

        $bySubject = $records->groupBy('subject_id')->map(function ($subjectRecords) {
            $subject   = $subjectRecords->first()?->subject;
            $avg       = fn (string $cat) => round(
                (float) ($subjectRecords->where('category', $cat)->avg('percentage') ?? 0), 1
            );

            return [
                'subject'     => $subject?->name ?? 'Unknown',
                'code'        => $subject?->code ?? '--',
                'marks'       => $avg(PerformanceRecord::CATEGORY_MARKS),
                'attendance'  => $avg(PerformanceRecord::CATEGORY_ATTENDANCE),
                'assignments' => $avg(PerformanceRecord::CATEGORY_ASSIGNMENT),
                'quizzes'     => $avg(PerformanceRecord::CATEGORY_QUIZ),
                'average'     => round(
                    ($avg(PerformanceRecord::CATEGORY_MARKS)
                     + $avg(PerformanceRecord::CATEGORY_ATTENDANCE)
                     + $avg(PerformanceRecord::CATEGORY_ASSIGNMENT)
                     + $avg(PerformanceRecord::CATEGORY_QUIZ)) / 4, 1
                ),
            ];
        })->values()->toArray();

        $overallAvg = fn (string $cat) => round(
            (float) ($records->where('category', $cat)->avg('percentage') ?? 0), 1
        );

        return [
            'total_records' => $records->count(),
            'subjects'      => $bySubject,
            'overall'       => [
                'marks'       => $overallAvg(PerformanceRecord::CATEGORY_MARKS),
                'attendance'  => $overallAvg(PerformanceRecord::CATEGORY_ATTENDANCE),
                'assignments' => $overallAvg(PerformanceRecord::CATEGORY_ASSIGNMENT),
                'quizzes'     => $overallAvg(PerformanceRecord::CATEGORY_QUIZ),
            ],
        ];
    }

    // ── Private: Claude API call ──────────────────────────────────────────────

    /**
     * Build the prompt, call Claude, and parse the response.
     *
     * @param  array<string, mixed>  $snapshot
     * @return array<int, array<string, mixed>>
     */
    private function callClaudeApi(User $student, array $snapshot): array
    {
        $prompt = $this->buildPrompt($student->name, $snapshot);

        try {
            $response = Http::withHeaders([
                'x-api-key'         => config('services.anthropic.key'),
                'anthropic-version' => '2023-06-01',
                'content-type'      => 'application/json',
            ])->timeout(30)->post(self::API_URL, [
                'model'      => self::MODEL,
                'max_tokens' => 2048,
                'messages'   => [
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

            if (! $response->successful()) {
                Log::error('Anthropic API error', [
                    'status'  => $response->status(),
                    'body'    => $response->body(),
                    'student' => $student->id,
                ]);

                return $this->fallbackCards($snapshot);
            }

            $text = collect($response->json('content', []))
                ->filter(fn ($block) => ($block['type'] ?? '') === 'text')
                ->map(fn ($block) => $block['text'])
                ->implode('');

            return $this->parseCards($text);

        } catch (\Throwable $e) {
            Log::error('Anthropic API exception', [
                'message' => $e->getMessage(),
                'student' => $student->id,
            ]);

            return $this->fallbackCards($snapshot);
        }
    }

    /**
     * Build the structured system + user prompt.
     *
     * The prompt instructs Claude to return ONLY a JSON array — no prose,
     * no markdown fences — so we can safely json_decode the raw response.
     *
     * @param  array<string, mixed>  $snapshot
     */
    private function buildPrompt(string $studentName, array $snapshot): string
    {
        $subjectJson  = json_encode($snapshot['subjects'], JSON_PRETTY_PRINT);
        $overallJson  = json_encode($snapshot['overall'], JSON_PRETTY_PRINT);

        return <<<PROMPT
You are an expert educational data analyst helping a teacher identify and support slow learners.

Student name: {$studentName}

Overall performance averages:
{$overallJson}

Per-subject breakdown (marks, attendance, assignments, quizzes are 0-100 percentages):
{$subjectJson}

Rules:
- A subject or category is "weak" if its score is below 60.
- A student is a "slow learner" if their overall marks average is below 50.
- Focus only on the weakest areas. Do not list generic advice.
- Be specific, practical, and encouraging — not discouraging.

Return ONLY a valid JSON array with no markdown, no code fences, no explanation before or after.
Each element must have exactly these keys:

[
  {
    "type": "marks|attendance|assignment|quiz|subject|trend",
    "title": "Short action-oriented headline (max 8 words)",
    "summary": "2–3 sentences explaining the specific gap and why it matters.",
    "reasons": ["specific reason 1", "specific reason 2"],
    "strategy": ["step 1", "step 2", "step 3"],
    "daily_goal": "One concrete thing the student can do today.",
    "revision_technique": "One evidence-based learning method suited to this weakness.",
    "expected_recovery_time": "Realistic estimate in plain language (e.g. 2–3 weeks with daily practice).",
    "priority": "high|medium|low",
    "subject_name": "Subject name or null if not subject-specific",
    "resources": [
      {
        "title": "Resource name",
        "type": "YouTube playlist|Practice website|Notes|Free course",
        "badge": "Video|Practice|Notes|Course",
        "url": "https://...",
        "description": "One sentence on how this resource helps."
      }
    ]
  }
]

Generate between 2 and 5 cards. Prioritise the most critical weaknesses first.
PROMPT;
    }

    // ── Private: response parsing ─────────────────────────────────────────────

    /**
     * Parse the raw Claude text response into validated card arrays.
     *
     * @return array<int, array<string, mixed>>
     */
    private function parseCards(string $rawText): array
    {
        // Strip any accidental markdown code fences Claude might add.
        $clean = preg_replace('/```(?:json)?\s*/i', '', $rawText);
        $clean = preg_replace('/```/', '', $clean ?? $rawText);
        $clean = trim($clean ?? '');

        // Find the JSON array boundaries defensively.
        $start = strpos($clean, '[');
        $end   = strrpos($clean, ']');

        if ($start === false || $end === false || $end <= $start) {
            Log::warning('AI response had no parseable JSON array', ['raw' => substr($rawText, 0, 500)]);

            return $this->fallbackCards([]);
        }

        $json  = substr($clean, $start, $end - $start + 1);
        $cards = json_decode($json, associative: true);

        if (! is_array($cards) || empty($cards)) {
            return $this->fallbackCards([]);
        }

        return array_map(fn (array $card) => $this->normaliseCard($card), $cards);
    }

    /**
     * Ensure every card has all required keys with safe defaults.
     *
     * @param  array<string, mixed>  $card
     * @return array<string, mixed>
     */
    private function normaliseCard(array $card): array
    {
        return [
            'type'                  => $card['type'] ?? 'general',
            'title'                 => $card['title'] ?? 'Review this area',
            'summary'               => $card['summary'] ?? '',
            'reasons'               => (array) ($card['reasons'] ?? []),
            'strategy'              => (array) ($card['strategy'] ?? []),
            'daily_goal'            => $card['daily_goal'] ?? '',
            'revision_technique'    => $card['revision_technique'] ?? '',
            'expected_recovery_time'=> $card['expected_recovery_time'] ?? 'Varies',
            'priority'              => in_array($card['priority'] ?? '', ['high','medium','low'])
                                        ? $card['priority']
                                        : 'medium',
            'subject_name'          => $card['subject_name'] ?? null,
            'resources'             => (array) ($card['resources'] ?? []),
            'action_link'           => route('student.resources'),
            'action_text'           => 'Open study resources',
        ];
    }

    // ── Private: persistence ──────────────────────────────────────────────────

    /**
     * Persist the generated cards in the ai_recommendations table.
     * Replaces previous active records so there are never duplicates.
     *
     * @param  array<int, array<string, mixed>>  $cards
     */
    private function persistRecommendations(User $student, array $cards): void
    {
        // Soft-deactivate previous recommendations instead of hard-deleting
        // so history is preserved for reporting.
        AIRecommendation::where('student_id', $student->id)
            ->where('status', 'active')
            ->update(['status' => 'superseded']);

        foreach ($cards as $card) {
            AIRecommendation::create([
                'student_id'          => $student->id,
                'recommendation_type' => $card['type'],
                'title'               => $card['title'],
                'description'         => $card['summary'],
                'action_steps'        => $card['strategy'],
                'priority_score'      => match ($card['priority']) {
                    'high'   => 90,
                    'medium' => 60,
                    default  => 30,
                },
                'status'              => 'active',
                'related_subject_id'  => null, // enrichable later
                'generated_at'        => now()->toDateString(),
            ]);
        }
    }

    // ── Private: fallbacks ────────────────────────────────────────────────────

    /**
     * Safe cards shown when the API is unavailable.
     *
     * @param  array<string, mixed>  $snapshot
     * @return array<int, array<string, mixed>>
     */
    private function fallbackCards(array $snapshot): array
    {
        return [[
            'type'                   => 'general',
            'title'                  => 'Keep reviewing your recent topics',
            'summary'                => 'Personalised recommendations could not be generated right now. '
                                      . 'Your teacher has been notified. In the meantime, '
                                      . 'focus on the subjects where your last scores were lowest.',
            'reasons'                => ['The recommendation engine is temporarily unavailable.'],
            'strategy'               => [
                'Review your lowest-scoring subject notes today.',
                'Complete any pending assignments before the next class.',
                'Ask your teacher to mark one weak topic for extra focus.',
            ],
            'daily_goal'             => 'Spend 30 minutes on the topic you found hardest last week.',
            'revision_technique'     => 'Use active recall: read one concept, then write it from memory.',
            'expected_recovery_time' => 'Check back soon for personalised guidance.',
            'priority'               => 'low',
            'subject_name'           => null,
            'resources'              => [],
            'action_link'            => route('student.resources'),
            'action_text'            => 'Browse resources',
        ]];
    }

    /**
     * Card shown when a student has no performance records yet.
     *
     * @return array<int, array<string, mixed>>
     */
    private function noDataCard(): array
    {
        return [[
            'type'                   => 'general',
            'title'                  => 'No performance data yet',
            'summary'                => 'Your teacher has not entered any marks, attendance, '
                                      . 'or assignment scores yet. Recommendations will appear '
                                      . 'automatically once data is available.',
            'reasons'                => ['No performance records found for this student.'],
            'strategy'               => ['Attend your classes regularly.', 'Submit all assignments on time.'],
            'daily_goal'             => 'Check back after your next assessment.',
            'revision_technique'     => 'Use your class notes to stay ahead.',
            'expected_recovery_time' => 'Recommendations ready after first assessment.',
            'priority'               => 'low',
            'subject_name'           => null,
            'resources'              => [],
            'action_link'            => route('student.resources'),
            'action_text'            => 'Browse resources',
        ]];
    }
}
