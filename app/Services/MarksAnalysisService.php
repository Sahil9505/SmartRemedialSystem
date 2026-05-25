<?php

namespace App\Services;

use App\Models\Mark;
use App\Models\AIRecommendation;
use App\Models\StudentPerformanceSummary;
use App\Models\AttendanceRecord;
use Illuminate\Support\Collection;

class MarksAnalysisService
{
    /**
     * Calculate overall marks percentage for a student
     */
    public function calculateOverallMarksPercentage(int $studentId): float
    {
        $marks = Mark::where('student_id', $studentId)->get();

        if ($marks->isEmpty()) {
            return 0;
        }

        $totalPercentage = $marks->sum('percentage');
        $count = $marks->count();

        return round($totalPercentage / $count, 2);
    }

    /**
     * Calculate GPA (Grade Point Average)
     */
    public function calculateGPA(int $studentId): float
    {
        $marks = Mark::where('student_id', $studentId)->get();

        if ($marks->isEmpty()) {
            return 0;
        }

        $gradePoints = [
            'O' => 4.0,
            'A+' => 3.5,
            'A' => 3.0,
            'B+' => 2.5,
            'B' => 2.0,
            'C' => 1.0,
            'F' => 0.0,
        ];

        $totalPoints = 0;
        $count = 0;

        foreach ($marks as $mark) {
            if ($mark->grade && isset($gradePoints[$mark->grade])) {
                $totalPoints += $gradePoints[$mark->grade];
                $count++;
            }
        }

        if ($count === 0) {
            return 0;
        }

        return round($totalPoints / $count, 2);
    }

    /**
     * Get subject-wise marks for a student
     */
    public function getSubjectWiseMarks(int $studentId): Collection
    {
        return Mark::where('student_id', $studentId)
            ->with('subject')
            ->groupBy('subject_id')
            ->selectRaw('subject_id, AVG(marks_obtained) as avg_marks, AVG(percentage) as avg_percentage, MAX(grade) as grade')
            ->with('subject')
            ->get()
            ->map(function ($record) {
                $subject = $record->subject;
                return [
                    'subject_id' => $record->subject_id,
                    'subject_name' => $subject->name ?? 'N/A',
                    'avg_marks' => round($record->avg_marks, 2),
                    'avg_percentage' => round($record->avg_percentage, 2),
                    'grade' => $record->grade,
                ];
            });
    }

    /**
     * Get weak subjects (< 40% or grade F/D)
     */
    public function getWeakSubjects(int $studentId): Collection
    {
        return Mark::where('student_id', $studentId)
            ->where('percentage', '<', 40)
            ->with('subject')
            ->distinct('subject_id')
            ->get();
    }

    /**
     * Identify slow learners based on criteria
     */
    public function isSlowLearner(int $studentId): bool
    {
        $overallMarks = $this->calculateOverallMarksPercentage($studentId);
        $attendance = new AttendanceAnalysisService();
        $overallAttendance = $attendance->calculateOverallAttendance($studentId);

        // Slow learner criteria: marks < 40% AND attendance < 75%
        if ($overallMarks < 40 && $overallAttendance < 75) {
            return true;
        }

        // Also check performance trend
        $performanceTrend = $this->getPerformanceTrend($studentId);
        if ($performanceTrend < -10 && $overallMarks < 60) {
            return true;
        }

        return false;
    }

    /**
     * Get performance trend (percentage change from last period)
     */
    public function getPerformanceTrend(int $studentId): float
    {
        $marks = Mark::where('student_id', $studentId)
            ->orderBy('recorded_at')
            ->get();

        if ($marks->count() < 2) {
            return 0;
        }

        $firstHalf = $marks->take(intval($marks->count() / 2))->avg('percentage');
        $secondHalf = $marks->slice(intval($marks->count() / 2))->avg('percentage');

        if ($firstHalf == 0) {
            return 0;
        }

        return round((($secondHalf - $firstHalf) / $firstHalf) * 100, 2);
    }

    /**
     * Generate AI recommendations for marks and improvement
     */
    public function generateMarksRecommendations(int $studentId): void
    {
        $overallMarks = $this->calculateOverallMarksPercentage($studentId);
        $weakSubjects = $this->getWeakSubjects($studentId);
        $performanceTrend = $this->getPerformanceTrend($studentId);
        $isSlowLearner = $this->isSlowLearner($studentId);

        // Remove existing marks recommendations
        AIRecommendation::where('student_id', $studentId)
            ->whereIn('recommendation_type', ['marks', 'weak_subject', 'improvement', 'slow_learner'])
            ->where('status', 'active')
            ->delete();

        // Critical marks (< 40%)
        if ($overallMarks < 40) {
            AIRecommendation::create([
                'student_id' => $studentId,
                'recommendation_type' => 'marks',
                'title' => 'Marks recovery sprint',
                'description' => 'Your overall marks are at ' . number_format($overallMarks, 1) . '%. The quickest recovery path is daily concept revision, short self-tests, and a tighter teacher feedback loop.',
                'action_steps' => [
                    'Study in two focused blocks for at least 90 minutes daily.',
                    'Solve 5 concept questions after every revision block.',
                    'Meet each subject teacher once this week to clarify the top gaps.',
                    'Revisit the weakest subjects first before moving to stronger topics.',
                    'Use one weekly timed quiz to measure recovery.',
                ],
                'priority_score' => 95,
                'status' => 'active',
                'generated_at' => now()->toDateString(),
            ]);
        }
        // Low marks (40-60%)
        elseif ($overallMarks < 60) {
            AIRecommendation::create([
                'student_id' => $studentId,
                'recommendation_type' => 'marks',
                'title' => 'Marks performance needs sharper revision',
                'description' => 'Your overall marks are ' . number_format($overallMarks, 1) . '%. You are close to the recovery zone, so a steady daily routine can turn this around in the next few weeks.',
                'action_steps' => [
                    'Reserve 60-90 minutes for concept revision every day.',
                    'Practice one previous-year paper section each week.',
                    'Track wrong answers and revisit them the next day.',
                    'Ask for help as soon as a concept feels unclear.',
                ],
                'priority_score' => 80,
                'status' => 'active',
                'generated_at' => now()->toDateString(),
            ]);
        }

        // Weak subject recommendations
        if ($weakSubjects->isNotEmpty()) {
            foreach ($weakSubjects as $record) {
                $this->generateSubjectSpecificRecommendations($studentId, $record);
            }
        }

        // Declining performance trend
        if ($performanceTrend < -10) {
            AIRecommendation::create([
                'student_id' => $studentId,
                'recommendation_type' => 'improvement',
                'title' => 'Declining performance trend',
                'description' => 'Your marks are declining by approximately ' . abs($performanceTrend) . '% each period. The current revision method is not sticking, so the plan needs tighter feedback and more recall practice.',
                'action_steps' => [
                    'Identify the exact topics that dropped first.',
                    'Switch to short revision bursts with immediate self-testing.',
                    'Reduce distractions and study in the same place every day.',
                    'Use one feedback session with a teacher this week.',
                ],
                'priority_score' => 85,
                'status' => 'active',
                'generated_at' => now()->toDateString(),
            ]);
        }

        // Slow learner recommendation
        if ($isSlowLearner) {
            AIRecommendation::create([
                'student_id' => $studentId,
                'recommendation_type' => 'slow_learner',
                'title' => 'Additional learning support needed',
                'description' => 'Your marks and attendance pattern suggest that you need a slower, more guided recovery plan with small daily wins and frequent check-ins.',
                'action_steps' => [
                    'Attend guided remedial sessions every week.',
                    'Use 1-on-1 tutoring for the hardest concepts.',
                    'Practice with step-by-step guides before moving to timed work.',
                    'Track one small win at the end of each study block.',
                ],
                'priority_score' => 90,
                'status' => 'active',
                'generated_at' => now()->toDateString(),
            ]);
        }
    }

    /**
     * Generate subject-specific recommendations
     */
    private function generateSubjectSpecificRecommendations(int $studentId, Mark $record): void
    {
        $subject = $record->subject;
        $percentage = $record->percentage;

        // Subject-specific learning strategies
        $strategies = [
            'mathematics' => [
                'Focus on concept fundamentals',
                'Practice problem-solving daily',
                'Watch video tutorials on weak topics',
                'Solve previous year papers',
                'Join math study group',
            ],
            'english' => [
                'Read comprehension passages daily',
                'Practice grammar exercises',
                'Write essays and get feedback',
                'Watch English movies/documentaries',
                'Maintain vocabulary notebook',
            ],
            'science' => [
                'Conduct hands-on experiments',
                'Watch science documentaries',
                'Create concept maps',
                'Practice numericals separately',
                'Use visual diagrams and models',
            ],
            'social studies' => [
                'Read textbooks carefully',
                'Create timeline of events',
                'Draw maps and diagrams',
                'Watch historical documentaries',
                'Discuss topics with peers',
            ],
        ];

        $subjectName = strtolower($subject->name ?? '');
        $specificStrategies = $strategies[$subjectName] ?? [
            'Focus on fundamentals',
            'Practice regularly',
            'Seek help from teacher',
            'Review class notes daily',
        ];

        AIRecommendation::create([
            'student_id' => $studentId,
            'recommendation_type' => 'weak_subject',
            'title' => $subject->name . ' recovery plan',
            'description' => $this->subjectRecoveryNarrative($subject->name ?? 'this subject', $percentage),
            'action_steps' => array_merge($specificStrategies, [
                'Re-test the same topic after 48 hours to confirm recovery.',
            ]),
            'priority_score' => 75,
            'status' => 'active',
            'related_subject_id' => $record->subject_id,
            'generated_at' => now()->toDateString(),
        ]);
    }

    /**
     * Update student performance summary based on marks
     */
    public function updatePerformanceSummary(int $studentId): void
    {
        $overallMarks = $this->calculateOverallMarksPercentage($studentId);
        $gpa = $this->calculateGPA($studentId);
        $weakSubjects = $this->getWeakSubjects($studentId);
        $isSlowLearner = $this->isSlowLearner($studentId);

        $summary = StudentPerformanceSummary::firstOrCreate(
            ['student_id' => $studentId],
            ['last_updated_at' => now()->toDateString()]
        );

        // Determine performance category
        $performanceCategory = $overallMarks >= 90 ? 'Excellent Performer' :
                             ($overallMarks >= 80 ? 'Good Performer' :
                             ($overallMarks >= 60 ? 'Average' :
                             ($overallMarks >= 40 ? 'Needs Improvement' : 'Slow Learner')));

        $summary->update([
            'overall_marks_percentage' => $overallMarks,
            'gpa' => $gpa,
            'performance_category' => $performanceCategory,
            'weak_subjects_count' => $weakSubjects->count(),
            'is_slow_learner' => $isSlowLearner,
            'requires_remedial' => $overallMarks < 60 || $isSlowLearner,
            'last_updated_at' => now()->toDateString(),
        ]);
    }

    private function subjectRecoveryNarrative(string $subjectName, float $percentage): string
    {
        $subject = strtolower($subjectName);

        return match (true) {
            str_contains($subject, 'dbms') => 'Your ' . $subjectName . ' score is ' . number_format($percentage, 1) . '%. The gap looks tied to SQL practice and normalization, so recovery should focus on short daily drills and guided revision.',
            str_contains($subject, 'dsa'), str_contains($subject, 'program') => 'Your ' . $subjectName . ' score is ' . number_format($percentage, 1) . '%. The fastest gain will come from slower tracing, daily coding drills, and repeated pattern recognition.',
            str_contains($subject, 'os') => 'Your ' . $subjectName . ' score is ' . number_format($percentage, 1) . '%. The best recovery path is diagram-based revision of scheduling, paging, and deadlocks.',
            str_contains($subject, 'cn') => 'Your ' . $subjectName . ' score is ' . number_format($percentage, 1) . '%. The next step is to revise protocol layers, routing flow, and diagrams in short cycles.',
            default => 'Your ' . $subjectName . ' score is ' . number_format($percentage, 1) . '%. A structured daily revision plan and repeated practice will steadily raise it.',
        };
    }

    /**
     * Classify students by performance
     */
    public function classifyByPerformance(): array
    {
        $students = StudentPerformanceSummary::all();

        return [
            'excellent' => $students->where('performance_category', 'Excellent Performer')->count(),
            'good' => $students->where('performance_category', 'Good Performer')->count(),
            'average' => $students->where('performance_category', 'Average')->count(),
            'needs_improvement' => $students->where('performance_category', 'Needs Improvement')->count(),
            'slow_learners' => $students->where('is_slow_learner', true)->count(),
        ];
    }

    /**
     * Get top performing students
     */
    public function getTopPerformers(int $limit = 10): Collection
    {
        return StudentPerformanceSummary::orderByDesc('overall_marks_percentage')
            ->limit($limit)
            ->with('student.user')
            ->get();
    }

    /**
     * Get students needing support
     */
    public function getStudentsNeedingSupport(int $limit = 10): Collection
    {
        return StudentPerformanceSummary::where('requires_remedial', true)
            ->orderBy('overall_marks_percentage')
            ->limit($limit)
            ->with('student.user')
            ->get();
    }
}
