<?php

namespace App\Services;

use App\Jobs\NotifyGuardianJob;
use App\Models\PerformanceRecord;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Identifies slow learners and dispatches guardian notifications.
 *
 * Changes from original:
 *  - dispatchGuardianAlerts() added: called after dashboard build to queue
 *    emails for every newly-flagged slow learner (Fix #4).
 *  - Weights and thresholds are unchanged — extend via config() if needed.
 */
class SlowLearnerService
{
    public const MARKS_WEIGHT       = 0.5;
    public const ATTENDANCE_WEIGHT  = 0.3;
    public const ASSIGNMENTS_WEIGHT = 0.2;

    /** Score below this value → 'Slow Learner' */
    public const SLOW_LEARNER_THRESHOLD = 50;

    public function buildDashboard(bool $notifyGuardians = false): array
    {
        $students = User::query()
            ->where('role', User::ROLE_STUDENT)
            ->with(['performanceRecords.subject'])
            ->orderBy('name')
            ->get();

        $summaries = $students
            ->map(fn (User $student) => $this->summarizeStudent($student))
            ->sortBy('score')
            ->values();

        $dashboard = [
            'students'         => $summaries->all(),
            'slowLearners'     => $summaries->filter(fn (array $s) => $s['status'] === 'Slow Learner')->values()->all(),
            'averageScore'     => round((float) ($summaries->avg('score') ?? 0), 1),
            'slowLearnerCount' => $summaries->where('status', 'Slow Learner')->count(),
            'averageCount'     => $summaries->where('status', 'Average')->count(),
            'goodCount'        => $summaries->where('status', 'Good')->count(),
        ];

        // Fix #4: Queue guardian emails for slow learners after building the dashboard.
        if ($notifyGuardians) {
            $this->dispatchGuardianAlerts($students, $summaries);
        }

        return $dashboard;
    }

    /**
     * Queue guardian notification emails for all slow learner students.
     * Uses ShouldQueue so the HTTP response is not blocked.
     */
    public function dispatchGuardianAlerts(Collection $students, Collection $summaries): void
    {
        $slowLearners = $summaries->where('status', 'Slow Learner');

        foreach ($slowLearners as $summary) {
            $student = $students->firstWhere('id', $summary['student_id']);
            if ($student) {
                NotifyGuardianJob::dispatch($student, 'slow_learner');
            }
        }
    }

    public function summarizeStudent(User $student): array
    {
        $records = $student->performanceRecords->groupBy('category');

        $marks       = $this->categoryAverage($records, PerformanceRecord::CATEGORY_MARKS);
        $attendance  = $this->categoryAverage($records, PerformanceRecord::CATEGORY_ATTENDANCE);
        $assignments = $this->categoryAverage($records, PerformanceRecord::CATEGORY_ASSIGNMENT);

        $score       = $this->calculatePerformanceScore($marks, $attendance, $assignments);
        $weakSubjects = $this->weakSubjects($student->performanceRecords);

        return [
            'student_id'        => $student->id,
            'student_name'      => $student->name,
            'student_email'     => $student->email,
            'marks'             => $marks,
            'attendance'        => $attendance,
            'assignments'       => $assignments,
            'score'             => $score,
            'status'            => $this->statusForScore($score),
            'badge_class'       => $this->badgeClassForStatus($this->statusForScore($score)),
            'weak_subjects'     => $weakSubjects,
            'weak_subject_text' => count($weakSubjects) > 0
                ? implode(', ', array_column($weakSubjects, 'subject_name'))
                : 'No weak subjects detected',
            'record_count'      => $student->performanceRecords->count(),
        ];
    }

    public function calculatePerformanceScore(float $marks, float $attendance, float $assignments): float
    {
        return round(
            ($marks * self::MARKS_WEIGHT)
            + ($attendance * self::ATTENDANCE_WEIGHT)
            + ($assignments * self::ASSIGNMENTS_WEIGHT),
            1
        );
    }

    public function statusForScore(float $score): string
    {
        if ($score < self::SLOW_LEARNER_THRESHOLD) {
            return 'Slow Learner';
        }
        if ($score <= 70) {
            return 'Average';
        }
        return 'Good';
    }

    public function badgeClassForStatus(string $status): string
    {
        return match ($status) {
            'Slow Learner' => 'bg-red-500/10 text-red-300 ring-1 ring-red-400/30',
            'Average'      => 'bg-amber-500/10 text-amber-300 ring-1 ring-amber-400/30',
            'Good'         => 'bg-emerald-500/10 text-emerald-300 ring-1 ring-emerald-400/30',
            default        => 'bg-slate-500/10 text-slate-300 ring-1 ring-slate-400/30',
        };
    }

    private function categoryAverage(Collection $groupedRecords, string $category): float
    {
        $records = $groupedRecords->get($category, collect());
        if ($records->isEmpty()) {
            return 0.0;
        }
        return round((float) $records->avg(fn (PerformanceRecord $r) => $r->percentage), 1);
    }

    private function weakSubjects(Collection $records): array
    {
        $subjects = $records->groupBy('subject_id')->map(function (Collection $subjectRecords) {
            $latestRecord = $subjectRecords->sortByDesc('recorded_at')->first();
            $grouped      = $subjectRecords->groupBy('category');
            $marks        = $this->categoryAverage($grouped, PerformanceRecord::CATEGORY_MARKS);
            $attendance   = $this->categoryAverage($grouped, PerformanceRecord::CATEGORY_ATTENDANCE);
            $assignments  = $this->categoryAverage($grouped, PerformanceRecord::CATEGORY_ASSIGNMENT);
            $score        = $this->calculatePerformanceScore($marks, $attendance, $assignments);

            return [
                'subject_name' => $latestRecord?->subject?->name ?? 'Unassigned subject',
                'subject_code' => $latestRecord?->subject?->code ?? '--',
                'score'        => $score,
            ];
        });

        return $subjects->sortBy('score')->take(3)->values()->all();
    }
}
