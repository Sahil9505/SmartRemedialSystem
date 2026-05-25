<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\PerformanceRecord;
use App\Models\Subject;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class StudentInsightsService
{
    public function subjectProfiles(User $student): Collection
    {
        $recordsBySubject = PerformanceRecord::query()
            ->with(['subject.teacher'])
            ->where('student_id', $student->id)
            ->whereIn('category', [
                PerformanceRecord::CATEGORY_MARKS,
                PerformanceRecord::CATEGORY_ATTENDANCE,
                PerformanceRecord::CATEGORY_ASSIGNMENT,
                PerformanceRecord::CATEGORY_QUIZ,
            ])
            ->get()
            ->groupBy('subject_id');

        return Subject::query()
            ->with('teacher')
            ->orderBy('name')
            ->get()
            ->map(function (Subject $subject) use ($recordsBySubject) {
                $records = $recordsBySubject->get($subject->id, collect());
                $hasData = $records->isNotEmpty();
                $categoryAverage = fn (string $category): float => round((float) ($records->where('category', $category)->avg(fn (PerformanceRecord $record) => $record->percentage) ?? 0), 1);
                $marks = $categoryAverage(PerformanceRecord::CATEGORY_MARKS);
                $attendance = $categoryAverage(PerformanceRecord::CATEGORY_ATTENDANCE);
                $assignments = $categoryAverage(PerformanceRecord::CATEGORY_ASSIGNMENT);
                $quizzes = $categoryAverage(PerformanceRecord::CATEGORY_QUIZ);
                $average = round(($marks + $attendance + $assignments + $quizzes) / 4, 1);

                return [
                    'subject_id' => $subject->id,
                    'subject_name' => $subject->name,
                    'subject_code' => $subject->code,
                    'teacher_name' => $subject->teacher?->name ?? 'Unassigned',
                    'semester' => $subject->semester,
                    'credits' => $subject->credits,
                    'marks' => $marks,
                    'attendance' => $attendance,
                    'assignments' => $assignments,
                    'quizzes' => $quizzes,
                    'average' => $average,
                    'status' => $hasData ? $this->statusForAverage($average) : 'No data',
                    'has_data' => $hasData,
                    'record_count' => $records->count(),
                ];
            })
            ->sortByDesc(fn (array $profile) => (($profile['has_data'] ?? false) ? 1000 : 0) + $profile['average'])
            ->values();
    }

    public function buildDashboard(User $student): array
    {
        $profiles = $this->subjectProfiles($student);
        $trackedProfiles = $profiles->filter(fn (array $profile) => $profile['has_data'] ?? true);
        $overallPerformance = round((float) ($trackedProfiles->avg('average') ?? 0), 1);
        $attendancePercentage = round((float) ($trackedProfiles->avg('attendance') ?? 0), 1);
        $weakSubjects = $trackedProfiles->filter(fn (array $profile) => $profile['average'] < 50)->values();
        $weakSubjectDetails = $this->weakSubjectDetails($student);

        return [
            'overallPerformance' => $overallPerformance,
            'attendancePercentage' => $attendancePercentage,
            'weakSubjectsCount' => $weakSubjects->count(),
            'riskLevel' => $this->riskLevel($overallPerformance, $attendancePercentage, $weakSubjects->count()),
            'performanceTrend' => $this->trendSeries($student),
            'quickRecommendations' => $this->recommendations($student, $profiles),
            'upcomingAssignments' => $this->upcomingAssignments($student),
            'recentActivity' => $this->recentActivity($student),
            'subjectProfiles' => $profiles,
            'weakSubjects' => $weakSubjectDetails,
            'weakSubjectCards' => $weakSubjectDetails,
            'studyResources' => $this->studyResources($student),
            'progressScore' => min(100, max(0, (int) round(($overallPerformance * 0.6) + ($attendancePercentage * 0.4)))),
        ];
    }

    public function weakSubjectDetails(User $student): Collection
    {
        return $this->subjectProfiles($student)
            ->filter(fn (array $profile) => ($profile['has_data'] ?? true) && $profile['average'] < 50)
            ->map(function (array $profile) {
                $subjectName = strtolower($profile['subject_name']);
                $gapSignals = [];

                if ($profile['marks'] < 50) {
                    $gapSignals[] = 'Marks are below the recovery threshold.';
                }
                if ($profile['attendance'] < 75) {
                    $gapSignals[] = 'Attendance is weakening revision continuity.';
                }
                if ($profile['assignments'] < 50) {
                    $gapSignals[] = 'Assignments are not reinforcing the topic enough.';
                }
                if ($profile['quizzes'] < 50) {
                    $gapSignals[] = 'Quiz performance suggests gaps in recall.';
                }

                return [
                    ...$profile,
                    'why_weak' => $gapSignals ?: ['The combined subject average is below the recovery threshold.'],
                    'improvement_tips' => $this->subjectTips($subjectName),
                    'common_mistakes' => $this->subjectMistakes($subjectName),
                    'practice_strategy' => $this->subjectPracticeStrategy($subjectName),
                    'recommended_hours' => $this->recommendedHours($profile),
                    'daily_goal' => $this->subjectDailyGoal($subjectName, $profile),
                    'revision_technique' => $this->subjectPracticeStrategy($subjectName),
                    'expected_recovery_time' => $this->recoveryEstimate((float) $profile['average']),
                    'resources' => $this->resourcePackFor($profile['subject_name']),
                ];
            })
            ->values();
    }

    public function studyResources(User $student): Collection
    {
        return $this->weakSubjectDetails($student)
            ->map(function (array $subject) {
                $resources = $this->resourcePackFor($subject['subject_name']);

                return [
                    'subject_name' => $subject['subject_name'],
                    'subject_code' => $subject['subject_code'],
                    'average' => $subject['average'],
                    'daily_goal' => $subject['daily_goal'],
                    'revision_technique' => $subject['revision_technique'],
                    'recovery_estimate' => $subject['expected_recovery_time'],
                    'why_weak' => $subject['why_weak'],
                    'resources' => $resources,
                ];
            });
    }

    public function progressTracker(User $student): array
    {
        $months = collect(range(5, 0))->map(fn (int $offset) => Carbon::now()->subMonths($offset)->startOfMonth());
        $marksMonthly = $months->mapWithKeys(fn (Carbon $month) => [$month->format('M') => $this->monthlyCategoryAverage($student, PerformanceRecord::CATEGORY_MARKS, $month)]);
        $attendanceMonthly = $months->mapWithKeys(fn (Carbon $month) => [$month->format('M') => $this->attendanceMonthlyAverage($student, $month)]);

        $subjectGrowth = $this->subjectProfiles($student)
            ->filter(fn (array $profile) => $profile['has_data'] ?? true)
            ->map(fn (array $profile) => [
                'subject_name' => $profile['subject_name'],
                'growth' => round($profile['average'] - min($profile['marks'], $profile['attendance'], $profile['assignments'], $profile['quizzes']), 1),
                'average' => $profile['average'],
            ])
            ->sortByDesc('growth')
            ->values();

        return [
            'weeklyImprovement' => round((float) $this->weeklyImprovement($student), 1),
            'marksTrendLabels' => array_keys($marksMonthly->all()),
            'marksTrendValues' => array_values($marksMonthly->all()),
            'attendanceTrendLabels' => array_keys($attendanceMonthly->all()),
            'attendanceTrendValues' => array_values($attendanceMonthly->all()),
            'subjectGrowth' => $subjectGrowth,
            'radialScore' => min(100, max(0, (int) round(($marksMonthly->avg() ?? 0) * 0.7 + ($attendanceMonthly->avg() ?? 0) * 0.3))),
        ];
    }

    private function trendSeries(User $student): array
    {
        return $this->progressTracker($student);
    }

    private function recommendations(User $student, Collection $profiles): array
    {
        $cards = [];
        $attendance = round((float) ($profiles->avg('attendance') ?? 0), 1);
        $marks = round((float) ($profiles->avg('marks') ?? 0), 1);
        $assignments = round((float) ($profiles->avg('assignments') ?? 0), 1);
        $quizzes = round((float) ($profiles->avg('quizzes') ?? 0), 1);
        $trend = $this->trendSeries($student);
        $improvementTrend = round((float) ($trend['weeklyImprovement'] ?? 0), 1);
        $weakSubjects = $profiles->filter(fn (array $profile) => ($profile['has_data'] ?? true) && $profile['average'] < 50)->sortBy('average')->take(3);

        if ($marks < 50) {
            $cards[] = $this->buildSignalCard(
                'marks',
                'Marks recovery sprint',
                sprintf('Your average marks are %s%%, so the fastest gain now is rebuilding core concepts before taking more tests.', number_format($marks, 1)),
                [
                    'Recent assessments show the base score is below the recovery threshold.',
                    'Short revision bursts will help more than long passive reading right now.',
                ],
                [
                    'Study for 90 minutes daily in two focused blocks.',
                    'Close each block with 5 quick questions from the topic you revised.',
                    'Retake one timed quiz at the end of every week to measure recovery.',
                ],
                'Solve 5 concept questions and revise one weak topic from the current syllabus.',
                'Use active recall: read one concept, close the notes, and explain it out loud in your own words.',
                $this->recoveryEstimate($marks),
                'high',
                route('student.resources'),
                'Open study resources',
                null,
                [
                    ['title' => 'Revision planner', 'type' => 'Study routine', 'badge' => 'Plan', 'url' => route('student.progress'), 'description' => 'Track your daily recovery routine.'],
                ]
            );
        }

        if ($attendance < 75) {
            $cards[] = $this->buildSignalCard(
                'attendance',
                'Attendance recovery focus',
                sprintf('Your attendance is %s%%, which can now affect internal eligibility and continuity. The next few lectures matter a lot.', number_format($attendance, 1)),
                [
                    'Missing classes creates gaps that show up again in quizzes and exams.',
                    'A short attendance streak is the quickest way to stabilize learning momentum.',
                ],
                [
                    'Attend the next 5 consecutive lectures without gaps.',
                    'Use each lecture day to revise the same topic for 15 minutes at night.',
                    'Set a phone reminder before every class so attendance does not slip again.',
                ],
                'Attend every scheduled lecture this week and revise the same day.',
                'After each lecture, write a 3-line summary to lock the topic into memory.',
                $this->recoveryEstimate($attendance),
                'high',
                route('student.attendance'),
                'Review attendance',
                null,
                [
                    ['title' => 'Attendance tracker', 'type' => 'Progress view', 'badge' => 'Track', 'url' => route('student.attendance'), 'description' => 'Review and stabilize your attendance.'],
                ]
            );
        }

        if ($assignments < 70) {
            $cards[] = $this->buildSignalCard(
                'assignment',
                'Assignment consistency plan',
                sprintf('Assignment scores are around %s%%, so the best move is to break work into smaller checkpoints instead of submitting in one rush.', number_format($assignments, 1)),
                [
                    'Smaller milestones reduce last-minute mistakes and missing steps.',
                    'Rubric-based self-checking will improve submission quality quickly.',
                ],
                [
                    'Draft the assignment outline on day 1.',
                    'Complete one section each day and self-review it against the rubric.',
                    'Ask for feedback before the final submission, not after it.',
                ],
                'Finish one assignment section and revise one previous mistake daily.',
                'Use a checklist: definition, example, explanation, and final review.',
                $this->recoveryEstimate($assignments),
                'medium',
                route('student.assignments'),
                'Open assignments',
                null,
                [
                    ['title' => 'Assignment workflow', 'type' => 'Planning guide', 'badge' => 'Plan', 'url' => route('student.assignments'), 'description' => 'Follow a smaller, faster work cycle.'],
                ]
            );
        }

        if ($quizzes < 70) {
            $cards[] = $this->buildSignalCard(
                'quiz',
                'Quiz recall booster',
                sprintf('Your quiz average is %s%%, which usually means the concept is understood but recall is still too slow.', number_format($quizzes, 1)),
                [
                    'Quiz performance improves fastest through short, repeated recall drills.',
                    'Daily MCQs will train speed and confidence before the next test.',
                ],
                [
                    'Answer 10 MCQs every day from the weakest topic.',
                    'Review every wrong answer and write the correct idea in one sentence.',
                    'Re-attempt the same quiz after 48 hours to confirm retention.',
                ],
                'Solve 10 MCQs and revisit every incorrect answer once.',
                'Use flashcards and spaced repetition for the hardest concepts.',
                $this->recoveryEstimate($quizzes),
                'medium',
                route('student.quizzes'),
                'Practice quizzes',
                null,
                [
                    ['title' => 'Quiz practice', 'type' => 'Practice hub', 'badge' => 'Practice', 'url' => route('student.quizzes'), 'description' => 'Train quick recall with low-stakes practice.'],
                ]
            );
        }

        if ($improvementTrend > 0) {
            $cards[] = $this->buildSignalCard(
                'trend',
                'Progress is moving in the right direction',
                sprintf('You are improving by about %s%% across recent checks. Keep the same routine and let consistency do the heavy lifting.', number_format($improvementTrend, 1)),
                [
                    'Recent performance is better than the earlier half of your record history.',
                    'The current routine is already working, so the priority is to protect it.',
                ],
                [
                    'Repeat the same study pattern that gave you the latest gain.',
                    'Add one extra revision checkpoint every week.',
                    'Track the next improvement with a simple before/after quiz.',
                ],
                'Keep the current routine and finish one self-check at the end of the day.',
                'Review the concepts you already got right so the improvement holds longer.',
                '1-2 weeks of consistency to lock the progress in.',
                'low',
                route('student.progress'),
                'Track progress',
                null,
                [
                    ['title' => 'Progress tracker', 'type' => 'Growth view', 'badge' => 'Growth', 'url' => route('student.progress'), 'description' => 'Keep the current improvement trend visible.'],
                ]
            );
        }

        foreach ($weakSubjects as $profile) {
            $cards[] = $this->buildSubjectRecoveryCard($profile);
        }

        if ($cards === []) {
            $cards[] = $this->buildSignalCard(
                'general',
                'Keep the current momentum',
                'Your current data does not show a major risk signal, so the best move is to keep collecting records and stay consistent.',
                ['No category is below the intervention threshold yet.'],
                ['Keep reviewing after each class.', 'Track the next assessment carefully.'],
                'Spend 20 minutes reviewing the day’s lesson.',
                'Use short recall drills instead of rereading notes only.',
                'Ongoing consistency will keep you stable.',
                'low',
                route('student.resources'),
                'Browse resources',
                null,
                [
                    ['title' => 'Study resources', 'type' => 'General support', 'badge' => 'Support', 'url' => route('student.resources'), 'description' => 'Browse the resource library anytime.'],
                ]
            );
        }

        return array_values($cards);
    }

    private function upcomingAssignments(User $student): Collection
    {
        return PerformanceRecord::query()
            ->with('subject')
            ->where('student_id', $student->id)
            ->where('category', PerformanceRecord::CATEGORY_ASSIGNMENT)
            ->latest('recorded_at')
            ->take(5)
            ->get()
            ->map(fn (PerformanceRecord $record) => [
                'subject_name' => $record->subject?->name ?? 'General',
                'title' => $record->notes ?: 'Assignment review',
                'score' => round($record->percentage, 1),
                'recorded_at' => $record->recorded_at?->format('M d, Y'),
                'status' => $record->percentage >= 70 ? 'On track' : 'Needs work',
            ]);
    }

    private function recentActivity(User $student): Collection
    {
        return PerformanceRecord::query()
            ->with('subject')
            ->where('student_id', $student->id)
            ->latest('recorded_at')
            ->take(5)
            ->get()
            ->map(fn (PerformanceRecord $record) => [
                'subject_name' => $record->subject?->name ?? 'General',
                'category' => $record->category,
                'summary' => sprintf('%s score recorded at %.1f%%', ucfirst($record->category), $record->percentage),
                'recorded_at' => $record->recorded_at?->format('M d, Y'),
            ]);
    }

    private function weeklyImprovement(User $student): float
    {
        $recent = PerformanceRecord::query()
            ->where('student_id', $student->id)
            ->latest('recorded_at')
            ->take(8)
            ->get();

        if ($recent->count() < 2) {
            return 0.0;
        }

        $firstHalf = $recent->slice((int) floor($recent->count() / 2))->avg('percentage') ?? 0;
        $secondHalf = $recent->take((int) floor($recent->count() / 2))->avg('percentage') ?? 0;

        return $secondHalf - $firstHalf;
    }

    private function monthlyCategoryAverage(User $student, string $category, Carbon $month): float
    {
        $records = PerformanceRecord::query()
            ->where('student_id', $student->id)
            ->where('category', $category)
            ->whereMonth('recorded_at', $month->month)
            ->whereYear('recorded_at', $month->year)
            ->get();

        return round((float) ($records->avg('percentage') ?? 0), 1);
    }

    private function attendanceMonthlyAverage(User $student, Carbon $month): float
    {
        $records = AttendanceRecord::query()
            ->where('student_id', $student->id)
            ->whereMonth('recorded_at', $month->month)
            ->whereYear('recorded_at', $month->year)
            ->get();

        return round((float) ($records->avg('attendance_percentage') ?? 0), 1);
    }

    private function statusForAverage(float $average): string
    {
        return match (true) {
            $average >= 80 => 'Good',
            $average >= 65 => 'Moderate',
            default => 'Weak',
        };
    }

    private function riskLevel(float $marks, float $attendance, int $weakCount): string
    {
        if ($marks < 45 || $attendance < 60 || $weakCount >= 3) {
            return 'Critical';
        }

        if ($marks < 60 || $attendance < 75 || $weakCount >= 2) {
            return 'Watchlist';
        }

        return 'Stable';
    }

    private function recommendedHours(array $profile): int
    {
        $hours = 4;

        if ($profile['average'] < 40) {
            $hours = 10;
        } elseif ($profile['average'] < 50) {
            $hours = 8;
        } elseif ($profile['average'] < 60) {
            $hours = 6;
        }

        return $hours;
    }

    private function subjectTips(string $subjectName): array
    {
        return match (true) {
            str_contains($subjectName, 'dbms') => ['Practice 10 SQL queries daily.', 'Revise normalization and ER diagrams.', 'Solve previous year university questions.'],
            str_contains($subjectName, 'dsa'), str_contains($subjectName, 'program') => ['Solve 2 DSA problems daily.', 'Write code by hand before running it.', 'Review the pattern behind each mistake.'],
            str_contains($subjectName, 'os') => ['Revise process scheduling tables.', 'Practice deadlock and memory management questions.', 'Build one-page concept notes.'],
            str_contains($subjectName, 'cn') => ['Draw protocol stacks from memory.', 'Revise routing and switching basics.', 'Summarize each chapter in a checklist.'],
            default => ['Revise the core concepts first.', 'Attempt one short timed practice set daily.', 'Ask your teacher to review incorrect answers.'],
        };
    }

    private function subjectMistakes(string $subjectName): array
    {
        return match (true) {
            str_contains($subjectName, 'dbms') => ['Low query practice', 'Weak normalization concepts'],
            str_contains($subjectName, 'dsa'), str_contains($subjectName, 'program') => ['Skipping edge cases', 'Poor step tracing'],
            str_contains($subjectName, 'os') => ['Memorizing without diagrams', 'Mixing up scheduling algorithms'],
            str_contains($subjectName, 'cn') => ['Confusing protocol layers', 'Ignoring diagrams and flow charts'],
            default => ['Rushing revision', 'Not checking concept gaps'],
        };
    }

    private function subjectPracticeStrategy(string $subjectName): string
    {
        return match (true) {
            str_contains($subjectName, 'dbms') => 'Practice SQL joins and normalization every day, then solve previous year questions.',
            str_contains($subjectName, 'dsa'), str_contains($subjectName, 'program') => 'Solve two coding problems daily and rewrite the solution once from memory.',
            str_contains($subjectName, 'os') => 'Revise one operating systems concept daily and answer a short question set.',
            str_contains($subjectName, 'cn') => 'Use flashcards for protocols and redraw diagrams from memory.',
            default => 'Use short revision blocks, then test yourself with a quick quiz after each block.',
        };
    }

    private function resourcePackFor(string $subjectName): array
    {
        return match (true) {
            str_contains(strtolower($subjectName), 'dbms') => [
                ['title' => 'Gate Smashers DBMS Playlist', 'type' => 'YouTube playlist', 'badge' => 'Video', 'url' => 'https://www.youtube.com/results?search_query=Gate+Smashers+DBMS+playlist', 'description' => 'Concept-first DBMS walkthroughs.'],
                ['title' => "Jenny's Lectures DBMS", 'type' => 'YouTube playlist', 'badge' => 'Video', 'url' => 'https://www.youtube.com/results?search_query=Jenny%27s+Lectures+DBMS', 'description' => 'Step-by-step DBMS revision in a clear teaching style.'],
                ['title' => 'GeeksforGeeks DBMS', 'type' => 'Practice / notes', 'badge' => 'Notes', 'url' => 'https://www.geeksforgeeks.org/dbms/', 'description' => 'Quick revision notes and short practice material.'],
                ['title' => 'HackerRank SQL', 'type' => 'Practice website', 'badge' => 'Practice', 'url' => 'https://www.hackerrank.com/domains/sql', 'description' => 'Daily SQL drills to rebuild confidence.'],
            ],
            str_contains(strtolower($subjectName), 'dsa'), str_contains(strtolower($subjectName), 'program') => [
                ['title' => 'Striver A2Z DSA', 'type' => 'Study path', 'badge' => 'Roadmap', 'url' => 'https://takeuforward.org/interviews/strivers-sde-sheet-top-coding-interview-problems/', 'description' => 'Structured DSA roadmap for consistent practice.'],
                ['title' => 'Apna College DSA', 'type' => 'YouTube playlist', 'badge' => 'Video', 'url' => 'https://www.youtube.com/@ApnaCollegeOfficial', 'description' => 'Friendly explanations for interview and exam topics.'],
                ['title' => 'LeetCode', 'type' => 'Practice website', 'badge' => 'Practice', 'url' => 'https://leetcode.com/', 'description' => 'Daily problem solving with instant feedback.'],
            ],
            str_contains(strtolower($subjectName), 'os') => [
                ['title' => 'Neso Academy OS', 'type' => 'YouTube playlist', 'badge' => 'Video', 'url' => 'https://www.youtube.com/@nesoacademy', 'description' => 'Clear OS concept breakdowns with examples.'],
                ['title' => 'Gate Smashers OS', 'type' => 'YouTube playlist', 'badge' => 'Video', 'url' => 'https://www.youtube.com/@GateSmashers', 'description' => 'Exam-focused operating systems revision.'],
                ['title' => 'GeeksforGeeks OS', 'type' => 'Practice / notes', 'badge' => 'Notes', 'url' => 'https://www.geeksforgeeks.org/operating-systems/', 'description' => 'Short notes for scheduling, paging, and concurrency.'],
            ],
            str_contains(strtolower($subjectName), 'cn') => [
                ['title' => 'Knowledge Gate CN', 'type' => 'YouTube playlist', 'badge' => 'Video', 'url' => 'https://www.youtube.com/@KnowledgeGate', 'description' => 'Network layers, protocols, and diagrams explained clearly.'],
                ['title' => 'GeeksforGeeks CN', 'type' => 'Practice / notes', 'badge' => 'Notes', 'url' => 'https://www.geeksforgeeks.org/computer-network-tutorials/', 'description' => 'Focused revision notes for networking concepts.'],
                ['title' => 'Neso Academy CN', 'type' => 'YouTube playlist', 'badge' => 'Video', 'url' => 'https://www.youtube.com/@nesoacademy', 'description' => 'Compact revision for protocol and topology topics.'],
            ],
            default => [
                ['title' => 'GeeksforGeeks', 'type' => 'Notes / practice', 'badge' => 'Notes', 'url' => 'https://www.geeksforgeeks.org/', 'description' => 'Topic-wise notes and practice for general revision.'],
                ['title' => 'NPTEL', 'type' => 'Free course', 'badge' => 'Course', 'url' => 'https://nptel.ac.in/', 'description' => 'Free engineering course material from top institutions.'],
                ['title' => 'YouTube learning', 'type' => 'Playlist search', 'badge' => 'Video', 'url' => 'https://www.youtube.com/', 'description' => 'Use search-based video revision for the exact topic you need.'],
            ],
        };
    }

    private function buildSubjectRecoveryCard(array $profile): array
    {
        $subjectName = (string) ($profile['subject_name'] ?? 'Subject');
        $subjectLower = strtolower($subjectName);
        $average = (float) ($profile['average'] ?? 0);
        $signals = $this->subjectWeaknessReasons($subjectLower, $profile);

        if (($profile['marks'] ?? 0) < 50) {
            $signals[] = 'Marks are below recovery level.';
        }

        if (($profile['attendance'] ?? 0) < 75) {
            $signals[] = 'Attendance is interrupting continuity.';
        }

        if (($profile['assignments'] ?? 0) < 70) {
            $signals[] = 'Assignments are not reinforcing the topic enough.';
        }

        if (($profile['quizzes'] ?? 0) < 70) {
            $signals[] = 'Quiz recall is still too slow.';
        }

        return [
            'type' => 'subject',
            'subject_name' => $subjectName,
            'subject_code' => $profile['subject_code'] ?? '--',
            'title' => $this->subjectHeadline($subjectLower, $average),
            'summary' => $this->subjectSummary($subjectName, $profile),
            'reasons' => array_values(array_unique($signals ?: ['The subject average is still below the recovery threshold.'])),
            'strategy' => $this->subjectTips($subjectLower),
            'daily_goal' => $this->subjectDailyGoal($subjectLower, $profile),
            'revision_technique' => $this->subjectPracticeStrategy($subjectLower),
            'expected_recovery_time' => $this->recoveryEstimate($average),
            'priority' => $average < 35 ? 'high' : 'medium',
            'resources' => $this->resourcePackFor($subjectName),
            'action_link' => route('student.resources'),
            'action_text' => 'Open subject resources',
            'status' => $this->statusBadgeForAverage($average),
        ];
    }

    private function buildSignalCard(
        string $type,
        string $title,
        string $summary,
        array $reasons,
        array $strategy,
        string $dailyGoal,
        string $revisionTechnique,
        string $recoveryEstimate,
        string $priority,
        string $actionLink,
        string $actionText,
        ?string $subjectName = null,
        array $resources = []
    ): array {
        return [
            'type' => $type,
            'title' => $title,
            'summary' => $summary,
            'reasons' => $reasons,
            'strategy' => $strategy,
            'daily_goal' => $dailyGoal,
            'revision_technique' => $revisionTechnique,
            'expected_recovery_time' => $recoveryEstimate,
            'priority' => $priority,
            'action_link' => $actionLink,
            'action_text' => $actionText,
            'subject_name' => $subjectName,
            'resources' => $resources,
        ];
    }

    private function subjectHeadline(string $subjectLower, float $average): string
    {
        return match (true) {
            str_contains($subjectLower, 'dbms') => 'Your DBMS concepts need a sharper revision rhythm.',
            str_contains($subjectLower, 'dsa'), str_contains($subjectLower, 'program') => 'Your coding practice is the main lever for improvement.',
            str_contains($subjectLower, 'os') => 'Your operating systems score will improve fastest through diagram-based revision.',
            str_contains($subjectLower, 'cn') => 'Your networking topics need more recall practice and diagram work.',
            default => sprintf('This subject is still averaging %s%%, so we should rebuild it methodically.', number_format($average, 1)),
        };
    }

    private function subjectSummary(string $subjectName, array $profile): string
    {
        $focus = strtolower($subjectName);

        return match (true) {
            str_contains($focus, 'dbms') => sprintf('Your DBMS concepts seem weak in %s.', $this->subjectFocusPhrase($profile, 'dbms')),
            str_contains($focus, 'dsa'), str_contains($focus, 'program') => sprintf('Your coding practice needs more repetition around %s.', $this->subjectFocusPhrase($profile, 'dsa')),
            str_contains($focus, 'os') => sprintf('Your OS revision is currently missing %s.', $this->subjectFocusPhrase($profile, 'os')),
            str_contains($focus, 'cn') => sprintf('Your CN preparation needs a clearer plan around %s.', $this->subjectFocusPhrase($profile, 'cn')),
            default => sprintf('This subject is weak because %s.', implode(' and ', $profile['why_weak'] ?? ['the key concepts are not yet stable'])),
        };
    }

    private function subjectDailyGoal(string $subjectLower, array $profile): string
    {
        return match (true) {
            str_contains($subjectLower, 'dbms') => 'Solve 5 SQL queries and revise one normalization example each day.',
            str_contains($subjectLower, 'dsa'), str_contains($subjectLower, 'program') => 'Solve 2 coding problems daily and rewrite one solution from memory.',
            str_contains($subjectLower, 'os') => 'Revise one OS concept and answer 3 short questions every day.',
            str_contains($subjectLower, 'cn') => 'Draw one protocol diagram and answer 5 recall questions daily.',
            default => sprintf('Spend about %d minutes on focused revision and one short quiz.', max(20, (int) (($profile['average'] < 40 ? 60 : 40)))),
        };
    }

    private function subjectFocusPhrase(array $profile, string $subjectKey): string
    {
        return match ($subjectKey) {
            'dbms' => 'normalization and SQL joins',
            'dsa' => 'problem solving and edge-case tracing',
            'os' => 'scheduling, paging, and deadlock concepts',
            'cn' => 'protocol layers and routing flow',
            default => implode(' and ', $profile['why_weak'] ?? ['the current concept gaps']),
        };
    }

    private function recoveryEstimate(float $score): string
    {
        return match (true) {
            $score < 35 => '3-4 weeks with daily practice.',
            $score < 50 => '2-3 weeks with consistency.',
            $score < 70 => '1-2 weeks of focused revision.',
            default => 'Keep the current routine to hold the gain.',
        };
    }

    private function statusBadgeForAverage(float $average): string
    {
        return match (true) {
            $average >= 80 => 'Good',
            $average >= 65 => 'Moderate',
            default => 'Weak',
        };
    }

    private function subjectWeaknessReasons(string $subjectLower, array $profile): array
    {
        return match (true) {
            str_contains($subjectLower, 'dbms') => ['SQL query practice is low', 'Normalization concepts are unclear'],
            str_contains($subjectLower, 'dsa'), str_contains($subjectLower, 'program') => ['Problem-solving speed is low', 'Edge-case tracing needs work'],
            str_contains($subjectLower, 'os') => ['Scheduling and memory management need revision', 'Diagram recall is still weak'],
            str_contains($subjectLower, 'cn') => ['Protocol layers need clearer revision', 'Network diagrams need more recall practice'],
            default => $profile['why_weak'] ?? ['The subject average is still below the recovery threshold.'],
        };
    }
}
