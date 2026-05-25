<?php

namespace App\Services;

use App\Models\PerformanceRecord;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Support\Collection;

class WeakSubjectAnalysisService
{
    public function analyzeStudent(User $student): array
    {
        $records = PerformanceRecord::query()
            ->with('subject')
            ->where('student_id', $student->id)
            ->where('category', PerformanceRecord::CATEGORY_MARKS)
            ->get();

        $weakSubjects = $this->detectWeakSubjects($records);

        return [
            'student_id' => $student->id,
            'student_name' => $student->name,
            'weak_subjects' => $weakSubjects,
            'recommendations' => $this->buildRecommendations($weakSubjects),
        ];
    }

    public function analyzeAllStudents(): array
    {
        return User::query()
            ->where('role', User::ROLE_STUDENT)
            ->with(['performanceRecords.subject'])
            ->orderBy('name')
            ->get()
            ->map(fn (User $student) => $this->analyzeStudent($student))
            ->filter(fn (array $item) => count($item['weak_subjects']) > 0)
            ->sortBy(fn (array $item) => collect($item['weak_subjects'])->min('average_score') ?? 100)
            ->values()
            ->all();
    }

    public function detectWeakSubjects(Collection $records): array
    {
        return $records
            ->groupBy('subject_id')
            ->map(function (Collection $subjectRecords) {
                $latestRecord = $subjectRecords->sortByDesc('recorded_at')->first();
                $averageScore = round((float) $subjectRecords->avg(fn (PerformanceRecord $record) => $record->percentage), 1);

                // Provide both the descriptive keys used by services and the
                // simplified keys expected by some Blade views (`name`, `average`).
                return [
                    'subject_id' => $latestRecord?->subject?->id,
                    'subject_name' => $latestRecord?->subject?->name ?? 'Unassigned subject',
                    'subject_code' => $latestRecord?->subject?->code ?? '--',
                    'average_score' => $averageScore,
                    'latest_recorded_at' => $latestRecord?->recorded_at?->format('M d, Y') ?? 'No activity',
                    'recommendation' => $this->recommendationForSubject($latestRecord?->subject?->name ?? ''),
                    'why_weak' => $this->whyWeakForSubject($latestRecord?->subject?->name ?? ''),
                    'daily_goal' => $this->dailyGoalForSubject($latestRecord?->subject?->name ?? ''),
                    'revision_technique' => $this->revisionTechniqueForSubject($latestRecord?->subject?->name ?? ''),
                    'recovery_estimate' => $this->recoveryEstimate($averageScore),
                    'resources' => $this->resourcesForSubject($latestRecord?->subject?->name ?? ''),

                    // Backwards-compatible aliases for views
                    'id' => $latestRecord?->subject?->id,
                    'name' => $latestRecord?->subject?->name ?? 'Unassigned subject',
                    'code' => $latestRecord?->subject?->code ?? '--',
                    'average' => $averageScore,
                    'latest' => $latestRecord?->recorded_at?->format('M d, Y') ?? 'No activity',
                ];
            })
            ->filter(fn (array $subject) => $subject['average_score'] < 40)
            ->sortBy('average_score')
            ->values()
            ->all();
    }

    public function buildRecommendations(array $weakSubjects): array
    {
        if ($weakSubjects === []) {
            return ['No weak subjects detected yet. Continue tracking marks to surface risks early.'];
        }

        return array_values(array_unique(array_map(
            fn (array $subject) => sprintf(
                '%s %s Use %s and aim for %s.',
                $subject['subject_name'],
                $subject['recommendation'],
                $subject['daily_goal'] ?? 'daily practice',
                $subject['recovery_estimate'] ?? 'steady recovery'
            ),
            $weakSubjects
        )));
    }

    public function recommendationForSubject(string $subjectName): string
    {
        $subject = strtolower($subjectName);

        return match (true) {
            str_contains($subject, 'dbms'), str_contains($subject, 'database') => 'Your DBMS concepts need stronger SQL practice and a cleaner revision rhythm.',
            str_contains($subject, 'program'), str_contains($subject, 'coding') => 'Your programming base needs daily coding drills and slower, step-by-step debugging.',
            str_contains($subject, 'math') => 'Your maths foundation will improve fastest through solved examples and short practice loops.',
            str_contains($subject, 'english') => 'Your English work needs reading, vocabulary, and short writing practice every day.',
            str_contains($subject, 'science') => 'Your science revision should use diagrams, definitions, and quick recall checks.',
            default => 'This subject needs reinforcement through guided revision and short practice tasks.',
        };
    }

    private function whyWeakForSubject(string $subjectName): array
    {
        $subject = strtolower($subjectName);

        return match (true) {
            str_contains($subject, 'dbms'), str_contains($subject, 'database') => ['SQL query repetition is low', 'Normalization concepts are still unclear'],
            str_contains($subject, 'program'), str_contains($subject, 'coding') => ['Edge-case tracing is weak', 'Code recall is not consistent'],
            str_contains($subject, 'math') => ['Practice volume is low', 'Formula recall needs reinforcement'],
            str_contains($subject, 'english') => ['Reading practice is inconsistent', 'Vocabulary review is too light'],
            str_contains($subject, 'science') => ['Concept diagrams are not retained', 'Short-answer recall needs work'],
            default => ['The latest marks are still below the recovery threshold', 'The current revision loop needs more structure'],
        };
    }

    private function dailyGoalForSubject(string $subjectName): string
    {
        $subject = strtolower($subjectName);

        return match (true) {
            str_contains($subject, 'dbms'), str_contains($subject, 'database') => 'Practice 10 SQL queries daily.',
            str_contains($subject, 'program'), str_contains($subject, 'coding') => 'Solve 2 coding problems daily.',
            str_contains($subject, 'math') => 'Solve 10 formula-based problems daily.',
            str_contains($subject, 'english') => 'Read one passage and write 5 new words daily.',
            str_contains($subject, 'science') => 'Revise one diagram and answer 3 short questions daily.',
            default => 'Spend 45 minutes on focused revision daily.',
        };
    }

    private function revisionTechniqueForSubject(string $subjectName): string
    {
        $subject = strtolower($subjectName);

        return match (true) {
            str_contains($subject, 'dbms'), str_contains($subject, 'database') => 'Use active recall with SQL snippets and a one-page normalization sheet.',
            str_contains($subject, 'program'), str_contains($subject, 'coding') => 'Trace every solution step-by-step before you run it.',
            str_contains($subject, 'math') => 'Rewrite solved examples from memory and check each step.',
            str_contains($subject, 'english') => 'Combine reading, vocabulary flashcards, and short writing drills.',
            str_contains($subject, 'science') => 'Use diagrams and short oral summaries after each topic.',
            default => 'Mix short revision blocks with one quick self-test every day.',
        };
    }

    private function recoveryEstimate(float $averageScore): string
    {
        return match (true) {
            $averageScore < 30 => '3-4 weeks with steady practice.',
            $averageScore < 40 => '2-3 weeks with consistency.',
            default => '1-2 weeks of focused revision.',
        };
    }

    private function resourcesForSubject(string $subjectName): array
    {
        $subject = strtolower($subjectName);

        return match (true) {
            str_contains($subject, 'dbms'), str_contains($subject, 'database') => [
                ['title' => 'Gate Smashers DBMS Playlist', 'type' => 'Video', 'url' => 'https://www.youtube.com/results?search_query=Gate+Smashers+DBMS+playlist'],
                ['title' => "Jenny's Lectures DBMS", 'type' => 'Video', 'url' => 'https://www.youtube.com/results?search_query=Jenny%27s+Lectures+DBMS'],
                ['title' => 'GeeksforGeeks DBMS', 'type' => 'Notes', 'url' => 'https://www.geeksforgeeks.org/dbms/'],
            ],
            str_contains($subject, 'program'), str_contains($subject, 'coding') => [
                ['title' => 'Striver A2Z DSA', 'type' => 'Roadmap', 'url' => 'https://takeuforward.org/interviews/strivers-sde-sheet-top-coding-interview-problems/'],
                ['title' => 'Apna College DSA', 'type' => 'Video', 'url' => 'https://www.youtube.com/@ApnaCollegeOfficial'],
                ['title' => 'LeetCode', 'type' => 'Practice', 'url' => 'https://leetcode.com/'],
            ],
            str_contains($subject, 'math') => [
                ['title' => 'NPTEL', 'type' => 'Course', 'url' => 'https://nptel.ac.in/'],
                ['title' => 'GeeksforGeeks', 'type' => 'Notes', 'url' => 'https://www.geeksforgeeks.org/'],
            ],
            default => [
                ['title' => 'NPTEL', 'type' => 'Course', 'url' => 'https://nptel.ac.in/'],
                ['title' => 'GeeksforGeeks', 'type' => 'Notes', 'url' => 'https://www.geeksforgeeks.org/'],
            ],
        };
    }

    public function snapshotForStudent(User $student): array
    {
        return $this->analyzeStudent($student);
    }

    public function subjectOptions(): Collection
    {
        return Subject::query()->orderBy('name')->get();
    }
}