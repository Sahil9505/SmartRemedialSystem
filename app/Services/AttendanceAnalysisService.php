<?php

namespace App\Services;

use App\Models\AIRecommendation;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSummary;
use App\Models\StudentPerformanceSummary;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AttendanceAnalysisService
{
    public function calculateOverallAttendance(int $studentId): float
    {
        $subjectAttendance = $this->subjectAttendanceCollection($studentId);

        if ($subjectAttendance->isEmpty()) {
            return 0.0;
        }

        return round((float) $subjectAttendance->avg('attendance_percentage'), 2);
    }

    public function calculateSchoolOverallAttendance(): float
    {
        $studentIds = AttendanceRecord::query()->distinct()->pluck('student_id');

        if ($studentIds->isEmpty()) {
            return 0.0;
        }

        $studentAverages = $studentIds->map(fn (int $studentId) => $this->calculateOverallAttendance($studentId))
            ->filter(fn (float $percentage) => $percentage > 0);

        if ($studentAverages->isEmpty()) {
            return 0.0;
        }

        return round((float) $studentAverages->avg(), 2);
    }

    public function getSubjectWiseAttendance(int $studentId): Collection
    {
        return $this->subjectAttendanceCollection($studentId);
    }

    public function buildStudentAttendanceAnalytics(int $studentId): array
    {
        $subjectAttendance = $this->getSubjectWiseAttendance($studentId);
        $overallAttendance = $this->calculateOverallAttendance($studentId);
        $status = $this->attendanceStatus($overallAttendance);
        $lowAttendanceSubjects = $subjectAttendance->filter(fn (array $subject) => $subject['attendance_percentage'] < 75)->values();
        $monthlyTrends = $this->getAttendanceTrends($studentId);

        return [
            'overallAttendance' => $overallAttendance,
            'attendanceStatus' => $status,
            'statusColor' => $this->statusColor($overallAttendance),
            'statusIndicator' => $this->statusIndicator($overallAttendance),
            'summaryText' => $this->attendanceSummaryText($overallAttendance, $lowAttendanceSubjects),
            'progress' => min(100, max(0, (int) round($overallAttendance))),
            'subjectAttendance' => $subjectAttendance->all(),
            'monthlyLabels' => array_keys($monthlyTrends->all()),
            'monthlyValues' => array_values($monthlyTrends->all()),
            'weakSubjectLabels' => $lowAttendanceSubjects->pluck('subject_name')->values()->all(),
            'weakSubjectValues' => $lowAttendanceSubjects->pluck('attendance_percentage')->values()->all(),
            'lowAttendanceCount' => $lowAttendanceSubjects->count(),
            'presentClasses' => (int) $subjectAttendance->sum('attended_classes'),
            'absentClasses' => (int) max(0, $subjectAttendance->sum('total_classes') - $subjectAttendance->sum('attended_classes')),
            'aiSuggestions' => $this->buildAiSuggestions($overallAttendance, $lowAttendanceSubjects),
        ];
    }

    public function buildSchoolAttendanceSummary(): array
    {
        $overallAttendance = $this->calculateSchoolOverallAttendance();

        return [
            'overallAttendance' => $overallAttendance,
            'attendanceStatus' => $this->attendanceStatus($overallAttendance),
            'statusColor' => $this->statusColor($overallAttendance),
            'statusIndicator' => $this->statusIndicator($overallAttendance),
            'summaryText' => $this->schoolSummaryText($overallAttendance),
            'progress' => min(100, max(0, (int) round($overallAttendance))),
        ];
    }

    public function getLowAttendanceSubjects(int $studentId): Collection
    {
        return $this->getSubjectWiseAttendance($studentId)
            ->filter(fn (array $subject) => $subject['attendance_percentage'] < 75)
            ->values();
    }

    public function refreshSubjectSummary(int $studentId, int $subjectId): AttendanceSummary
    {
        $records = AttendanceRecord::query()
            ->where('student_id', $studentId)
            ->where('subject_id', $subjectId)
            ->get();

        $attendedClasses = (int) $records->sum('attended_classes');
        $totalClasses = (int) $records->sum('total_classes');
        $percentage = $totalClasses > 0 ? round(($attendedClasses / $totalClasses) * 100, 2) : 0.0;

        return AttendanceSummary::updateOrCreate(
            [
                'student_id' => $studentId,
                'subject_id' => $subjectId,
            ],
            [
                'classes_attended' => $attendedClasses,
                'total_classes' => $totalClasses,
                'attendance_percentage' => $percentage,
            ]
        );
    }

    public function detectIrregularAttendance(int $studentId): bool
    {
        $subjectAttendance = $this->getSubjectWiseAttendance($studentId);

        if ($subjectAttendance->count() < 2) {
            return false;
        }

        $percentages = $subjectAttendance->pluck('attendance_percentage')->all();
        $mean = array_sum($percentages) / count($percentages);
        $variance = array_sum(array_map(static fn (float $value) => pow($value - $mean, 2), $percentages)) / count($percentages);

        return sqrt($variance) > 20;
    }

    public function generateAttendanceRecommendations(int $studentId): void
    {
        $subjectAttendance = $this->getSubjectWiseAttendance($studentId);
        $lowAttendanceSubjects = $subjectAttendance->filter(fn (array $subject) => $subject['attendance_percentage'] < 75)->values();
        $overallAttendance = $this->calculateOverallAttendance($studentId);
        $isIrregular = $this->detectIrregularAttendance($studentId);

        AIRecommendation::where('student_id', $studentId)
            ->where('recommendation_type', 'attendance')
            ->where('status', 'active')
            ->delete();

        if ($overallAttendance < 50) {
            AIRecommendation::create([
                'student_id' => $studentId,
                'recommendation_type' => 'attendance',
                'title' => 'Attendance recovery sprint',
                'description' => 'Your overall attendance is ' . number_format($overallAttendance, 1) . '%. The immediate goal is to rebuild continuity by showing up for the next few classes without breaks.',
                'action_steps' => [
                    'Attend the next 5 consecutive lectures without missing any session.',
                    'Do a 15-minute revision after every class on the same day.',
                    'Ask the teacher for missed-topic notes before the next lecture.',
                    'Set attendance reminders on your phone for every class day.',
                ],
                'priority_score' => 95,
                'status' => 'active',
                'generated_at' => now()->toDateString(),
            ]);
        } elseif ($overallAttendance < 75) {
            AIRecommendation::create([
                'student_id' => $studentId,
                'recommendation_type' => 'attendance',
                'title' => 'Attendance needs a steadier routine',
                'description' => 'Your overall attendance is ' . number_format($overallAttendance, 1) . '%. You are close to the healthy range, but a consistent streak is needed to protect your internal marks and learning continuity.',
                'action_steps' => [
                    'Target 4-5 uninterrupted lectures every week.',
                    'Use the same day for a quick recap of missed topics.',
                    'Track attendance after every lecture so the pattern stays visible.',
                    'Ask for make-up material whenever a class is missed.',
                ],
                'priority_score' => 75,
                'status' => 'active',
                'generated_at' => now()->toDateString(),
            ]);
        }

        foreach ($lowAttendanceSubjects as $subject) {
            AIRecommendation::create([
                'student_id' => $studentId,
                'recommendation_type' => 'weak_subject_attendance',
                'title' => $subject['subject_name'] . ' attendance recovery',
                'description' => 'Your attendance in ' . $subject['subject_name'] . ' is ' . number_format((float) $subject['attendance_percentage'], 1) . '%. Missing this class is creating a learning gap, so the focus should be on the next attended sessions and the missed recap.',
                'action_steps' => [
                    'Attend all upcoming ' . $subject['subject_name'] . ' classes.',
                    'Revise the missed topic on the same day as the next lecture.',
                    'Ask for class notes or slides before the next session.',
                    'Solve a short practice set to close the learning gap.',
                ],
                'priority_score' => 70,
                'status' => 'active',
                'related_subject_id' => $subject['subject_id'],
                'generated_at' => now()->toDateString(),
            ]);
        }

        if ($isIrregular) {
            AIRecommendation::create([
                'student_id' => $studentId,
                'recommendation_type' => 'attendance_pattern',
                'title' => 'Irregular attendance pattern detected',
                'description' => 'Your attendance varies significantly across subjects. The inconsistency makes revision uneven, so the priority is to stabilize the weekly routine and stop the subject-to-subject drop-offs.',
                'action_steps' => [
                    'Maintain consistent attendance across all subjects.',
                    'Identify why some subjects have lower attendance.',
                    'Create a consistent daily schedule.',
                    'Use calendar reminders to track classes.',
                ],
                'priority_score' => 65,
                'status' => 'active',
                'generated_at' => now()->toDateString(),
            ]);
        }
    }

    public function updatePerformanceSummary(int $studentId): void
    {
        $overallAttendance = $this->calculateOverallAttendance($studentId);
        $lowAttendanceSubjects = $this->getLowAttendanceSubjects($studentId);

        $summary = StudentPerformanceSummary::firstOrCreate(
            ['student_id' => $studentId],
            ['last_updated_at' => now()->toDateString()]
        );

        $summary->update([
            'overall_attendance_percentage' => $overallAttendance,
            'weak_subjects_count' => $lowAttendanceSubjects->count(),
            'attendance_status' => $this->attendanceStatus($overallAttendance),
            'last_updated_at' => now()->toDateString(),
        ]);
    }

    public function getAttendanceTrends(int $studentId): Collection
    {
        $records = AttendanceRecord::query()
            ->where('student_id', $studentId)
            ->orderBy('recorded_at')
            ->get();

        $months = collect(range(5, 0))->map(fn (int $offset) => Carbon::now()->subMonths($offset)->startOfMonth());

        return $months->mapWithKeys(function (Carbon $month) use ($records) {
            $monthRecords = $records->filter(fn ($record) => $record->recorded_at?->format('Y-m') === $month->format('Y-m'));

            return [$month->format('M') => round((float) ($monthRecords->avg('attendance_percentage') ?? 0), 1)];
        });
    }

    public function classifyByAttendance(): array
    {
        $studentIds = AttendanceRecord::query()->distinct()->pluck('student_id');
        $studentAverages = $studentIds->mapWithKeys(fn (int $studentId) => [$studentId => $this->calculateOverallAttendance($studentId)]);

        return [
            'excellent' => $studentAverages->filter(fn (float $percentage) => $percentage > 90)->count(),
            'good' => $studentAverages->filter(fn (float $percentage) => $percentage >= 75 && $percentage <= 90)->count(),
            'needs_improvement' => $studentAverages->filter(fn (float $percentage) => $percentage >= 50 && $percentage < 75)->count(),
            'critical' => $studentAverages->filter(fn (float $percentage) => $percentage < 50)->count(),
        ];
    }

    private function subjectAttendanceCollection(int $studentId): Collection
    {
        $summaries = AttendanceSummary::query()
            ->with('subject')
            ->where('student_id', $studentId)
            ->get();

        $summaryRows = $summaries->map(function (AttendanceSummary $summary) {
                $percentage = round((float) $summary->attendance_percentage, 1);

                return [
                    'subject_id' => $summary->subject_id,
                    'subject_name' => $summary->subject?->name ?? 'Unassigned subject',
                    'subject_code' => $summary->subject?->code ?? '--',
                    'total_classes' => (int) $summary->total_classes,
                    'attended_classes' => (int) $summary->classes_attended,
                    'attendance_percentage' => $percentage,
                    'attendance_status' => $this->attendanceStatus($percentage),
                    'status_color' => $this->statusColor($percentage),
                    'risk_label' => $this->riskLabel($percentage),
                ];
            });

        $records = AttendanceRecord::query()
            ->with('subject')
            ->where('student_id', $studentId)
            ->when($summaries->isNotEmpty(), fn ($query) => $query->whereNotIn('subject_id', $summaries->pluck('subject_id')))
            ->orderBy('recorded_at')
            ->get();

        if ($records->isEmpty() && $summaryRows->isEmpty()) {
            return collect();
        }

        $recordRows = $records->groupBy('subject_id')->map(function (Collection $subjectRecords) {
            $firstRecord = $subjectRecords->first();
            $totalClasses = (int) $subjectRecords->sum('total_classes');
            $attendedClasses = (int) $subjectRecords->sum('attended_classes');
            $percentage = $totalClasses > 0 ? round(($attendedClasses / $totalClasses) * 100, 1) : 0.0;

            return [
                'subject_id' => $firstRecord?->subject_id,
                'subject_name' => $firstRecord?->subject?->name ?? 'Unassigned subject',
                'subject_code' => $firstRecord?->subject?->code ?? '--',
                'total_classes' => $totalClasses,
                'attended_classes' => $attendedClasses,
                'attendance_percentage' => $percentage,
                'attendance_status' => $this->attendanceStatus($percentage),
                'status_color' => $this->statusColor($percentage),
                'risk_label' => $this->riskLabel($percentage),
            ];
        });

        return $summaryRows->concat($recordRows)->sortByDesc('attendance_percentage')->values();
    }

    private function riskLabel(float $percentage): string
    {
        return match (true) {
            $percentage < 60 => 'Critical Attendance Risk',
            $percentage < 75 => 'Low Attendance Warning',
            default => 'Healthy',
        };
    }

    private function attendanceStatus(float $percentage): string
    {
        return match (true) {
            $percentage > 90 => 'Excellent',
            $percentage >= 75 => 'Good',
            $percentage >= 50 => 'Needs Improvement',
            default => 'Critical',
        };
    }

    private function statusColor(float $percentage): string
    {
        return match (true) {
            $percentage > 90 => 'text-emerald-300 border-emerald-400/20 bg-emerald-400/10',
            $percentage >= 75 => 'text-sky-300 border-sky-400/20 bg-sky-400/10',
            $percentage >= 50 => 'text-amber-300 border-amber-400/20 bg-amber-400/10',
            default => 'text-rose-300 border-rose-400/20 bg-rose-400/10',
        };
    }

    private function statusIndicator(float $percentage): string
    {
        return match (true) {
            $percentage > 90 => 'bg-emerald-400 shadow-[0_0_18px_rgba(74,222,128,0.7)]',
            $percentage >= 75 => 'bg-sky-400 shadow-[0_0_18px_rgba(56,189,248,0.7)]',
            $percentage >= 50 => 'bg-amber-400 shadow-[0_0_18px_rgba(251,191,36,0.7)]',
            default => 'bg-rose-400 shadow-[0_0_18px_rgba(251,113,133,0.7)]',
        };
    }

    private function attendanceSummaryText(float $percentage, Collection $lowAttendanceSubjects): string
    {
        if ($percentage === 0.0) {
            return 'Attendance data will appear once attendance is recorded for each subject.';
        }

        if ($percentage < 50) {
            return 'Critical attendance. Schedule remedial classes, notify parents, and build a daily revision routine now.';
        }

        if ($percentage < 75) {
            return 'Attendance needs improvement. Add extra practice, revision time, and stronger weekly attendance checks.';
        }

        if ($lowAttendanceSubjects->isNotEmpty()) {
            return 'Overall attendance is healthy, but some subjects still need attention. Focus on the weakest subjects first.';
        }

        return 'Great attendance. Keep the current routine and continue monitoring subject-wise patterns each week.';
    }

    private function schoolSummaryText(float $percentage): string
    {
        if ($percentage === 0.0) {
            return 'No attendance data has been recorded yet.';
        }

        return $this->attendanceSummaryText($percentage, collect());
    }

    private function buildAiSuggestions(float $overallAttendance, Collection $lowAttendanceSubjects): array
    {
        $suggestions = [];

        if ($overallAttendance < 50) {
            $suggestions[] = 'Suggest remedial classes immediately.';
            $suggestions[] = 'Suggest extra practice to recover missed learning.';
            $suggestions[] = 'Suggest parent notification to create accountability.';
            $suggestions[] = 'Suggest a revision schedule with daily checkpoints.';
            $suggestions[] = 'Suggest capacity-building activities to rebuild confidence and consistency.';
        } elseif ($overallAttendance < 75) {
            $suggestions[] = 'Suggest remedial classes for the weakest subjects.';
            $suggestions[] = 'Suggest extra practice and a weekly revision schedule.';
            $suggestions[] = 'Suggest parent notification if the decline continues.';
        } else {
            $suggestions[] = 'Attendance is stable. Maintain the current study rhythm and keep weekly checks active.';
        }

        if ($lowAttendanceSubjects->isNotEmpty()) {
            $weakestSubject = $lowAttendanceSubjects->first();
            $suggestions[] = 'Weakest subject: ' . $weakestSubject['subject_name'] . ' at ' . $weakestSubject['attendance_percentage'] . '%.';
        }

        return array_values(array_unique($suggestions));
    }
}
