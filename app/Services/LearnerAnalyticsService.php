<?php

namespace App\Services;

use App\Models\PerformanceRecord;
use App\Models\RemedialPlan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class LearnerAnalyticsService
{
    public function buildDashboard(User $viewer): array
    {
        $records = PerformanceRecord::query()
            ->with(['subject', 'student'])
            ->when($viewer->isStudent(), fn ($query) => $query->where('student_id', $viewer->id))
            ->orderBy('recorded_at')
            ->get();

        $subjectSummaries = $this->summarizeSubjects($records);
        $categoryAverages = $this->summarizeCategories($records);
        $monthlyProgress = $this->summarizeMonthlyProgress($records);
        $attendanceProgress = $this->summarizeMonthlyCategoryProgress($records, PerformanceRecord::CATEGORY_ATTENDANCE);

        return [
            'overview' => [
                'studentCount' => $viewer->isStudent() ? 1 : User::query()->where('role', User::ROLE_STUDENT)->count(),
                'subjectCount' => $subjectSummaries->count(),
                'averageScore' => $this->averageScore($records),
                'attendanceRate' => $categoryAverages->get(PerformanceRecord::CATEGORY_ATTENDANCE, 0),
                'openPlans' => $this->openPlansCount($viewer),
                'weakSubjectCount' => $subjectSummaries->filter(fn (array $summary) => $summary['average_score'] < 65)->count(),
                'recordCount' => $records->count(),
            ],
            'weakSubjects' => $subjectSummaries->sortBy('average_score')->take(4)->values()->all(),
            'recommendations' => $this->buildRecommendations($subjectSummaries, $categoryAverages, $viewer, $records->count()),
            'monthlyLabels' => array_keys($monthlyProgress),
            'monthlyValues' => array_values($monthlyProgress),
            'attendanceMonthlyLabels' => array_keys($attendanceProgress),
            'attendanceMonthlyValues' => array_values($attendanceProgress),
            'categoryLabels' => array_map(fn (array $item) => $item['label'], $this->categoryDefinitions()),
            'categoryValues' => array_map(
                fn (array $item) => round($categoryAverages->get($item['key'], 0), 1),
                $this->categoryDefinitions()
            ),
            'weakSubjectLabels' => $subjectSummaries->sortBy('average_score')->take(4)->pluck('subject_name')->values()->all(),
            'weakSubjectValues' => $subjectSummaries->sortBy('average_score')->take(4)->pluck('average_score')->values()->all(),
            'recentPlans' => $this->recentPlans($viewer),
        ];
    }

    private function summarizeSubjects(Collection $records): Collection
    {
        return $records->groupBy('subject_id')->map(function (Collection $subjectRecords) {
            $latestRecord = $subjectRecords->sortByDesc('recorded_at')->first();

            return [
                'subject_name' => $latestRecord?->subject?->name ?? 'Unassigned subject',
                'subject_code' => $latestRecord?->subject?->code ?? '--',
                'average_score' => round($subjectRecords->avg(fn (PerformanceRecord $record) => $record->percentage), 1),
                'record_count' => $subjectRecords->count(),
                'latest_recorded_at' => $latestRecord?->recorded_at?->format('M d, Y') ?? 'No activity',
            ];
        })->values();
    }

    private function summarizeCategories(Collection $records): Collection
    {
        return collect($this->categoryDefinitions())->mapWithKeys(function (array $item) use ($records) {
            $average = $records->where('category', $item['key'])->avg(fn (PerformanceRecord $record) => $record->percentage);

            return [$item['key'] => round((float) ($average ?? 0), 1)];
        });
    }

    private function summarizeMonthlyProgress(Collection $records): array
    {
        $progress = [];

        foreach (range(5, 0) as $offset) {
            $month = Carbon::now()->subMonths($offset)->startOfMonth();
            $monthRecords = $records->filter(fn (PerformanceRecord $record) => $record->recorded_at?->format('Y-m') === $month->format('Y-m'));

            $progress[$month->format('M')] = round((float) ($monthRecords->avg(fn (PerformanceRecord $record) => $record->percentage) ?? 0), 1);
        }

        return $progress;
    }

    private function summarizeMonthlyCategoryProgress(Collection $records, string $category): array
    {
        $progress = [];

        foreach (range(5, 0) as $offset) {
            $month = Carbon::now()->subMonths($offset)->startOfMonth();
            $monthRecords = $records->filter(fn (PerformanceRecord $record) => $record->category === $category && $record->recorded_at?->format('Y-m') === $month->format('Y-m'));

            $progress[$month->format('M')] = round((float) ($monthRecords->avg(fn (PerformanceRecord $record) => $record->percentage) ?? 0), 1);
        }

        return $progress;
    }

    private function buildRecommendations(Collection $subjectSummaries, Collection $categoryAverages, User $viewer, int $recordCount): array
    {
        if ($recordCount === 0) {
            return [
                'No performance data is available yet. Add marks, attendance, assignment, and quiz records to activate the analytics dashboard.',
            ];
        }

        $recommendations = [];

        foreach ($subjectSummaries->sortBy('average_score')->take(3) as $summary) {
            if ($summary['average_score'] >= 65) {
                continue;
            }

            $recommendations[] = sprintf(
                'Strengthen %s with short daily revision, teacher feedback loops, and one focused practice task.',
                $summary['subject_name']
            );
        }

        if (($categoryAverages->get(PerformanceRecord::CATEGORY_ATTENDANCE) ?? 0) < 75) {
            $recommendations[] = 'Raise attendance through weekly check-ins, a consistent timetable, and attendance alerts for missed sessions.';
        }

        if (($categoryAverages->get(PerformanceRecord::CATEGORY_ASSIGNMENT) ?? 0) < 70) {
            $recommendations[] = 'Improve assignment performance by breaking tasks into smaller milestones with rubric-based feedback.';
        }

        if (($categoryAverages->get(PerformanceRecord::CATEGORY_QUIZ) ?? 0) < 70) {
            $recommendations[] = 'Use low-stakes quizzes and self-check sheets to build retrieval practice and confidence.';
        }

        if ($viewer->isStudent()) {
            array_unshift($recommendations, 'Focus on the weakest subjects first, then retake progress checks to confirm improvement.');
        }

        return array_values(array_unique($recommendations));
    }

    private function recentPlans(User $viewer): array
    {
        return RemedialPlan::query()
            ->with(['subject', 'student'])
            ->when($viewer->isStudent(), fn ($query) => $query->where('student_id', $viewer->id))
            ->latest('updated_at')
            ->take(4)
            ->get()
            ->map(function (RemedialPlan $plan) {
                return [
                    'student_name' => $plan->student?->name ?? 'Unknown learner',
                    'subject_name' => $plan->subject?->name ?? 'General study skills',
                    'status' => $plan->status,
                    'recommendation' => $plan->recommendation,
                    'progress_notes' => $plan->progress_notes,
                    'started_at' => $plan->started_at?->format('M d, Y') ?? 'Not started',
                ];
            })
            ->all();
    }

    private function openPlansCount(User $viewer): int
    {
        return RemedialPlan::query()
            ->when($viewer->isStudent(), fn ($query) => $query->where('student_id', $viewer->id))
            ->where('status', '!=', 'completed')
            ->count();
    }

    private function averageScore(Collection $records): float
    {
        return round((float) ($records->avg(fn (PerformanceRecord $record) => $record->percentage) ?? 0), 1);
    }

    private function categoryDefinitions(): array
    {
        return [
            ['key' => PerformanceRecord::CATEGORY_MARKS, 'label' => 'Marks'],
            ['key' => PerformanceRecord::CATEGORY_ATTENDANCE, 'label' => 'Attendance'],
            ['key' => PerformanceRecord::CATEGORY_ASSIGNMENT, 'label' => 'Assignments'],
            ['key' => PerformanceRecord::CATEGORY_QUIZ, 'label' => 'Quizzes'],
        ];
    }
}