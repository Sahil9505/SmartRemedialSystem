<?php

namespace App\Services;

use App\Models\StudentReward;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StudentRewardService
{
    public function __construct(
        private readonly StudentInsightsService $studentInsightsService,
        private readonly CapacityBuildingService $capacityBuildingService,
    ) {
    }

    public function syncFor(User $student): array
    {
        $dashboard = $this->studentInsightsService->buildDashboard($student);
        $streak = $this->calculateStreak($student);
        $capacityPlan = $this->capacityBuildingService->studentActivePlan($student);

        $points = (int) round(
            ($dashboard['overallPerformance'] * 2)
            + ($dashboard['attendancePercentage'] * 1.1)
            + ($dashboard['progressScore'] * 1.25)
            + min($streak * 14, 140)
            + (($capacityPlan?->progress ?? 0) * 0.75)
            - ($dashboard['weakSubjectsCount'] * 12)
        );

        $points = max(0, $points);
        $badge = $this->badgeFor($points, $streak);
        $milestones = $this->milestones();
        $nextMilestone = $this->nextMilestone($points, $milestones);

        StudentReward::query()->updateOrCreate(
            ['student_id' => $student->id],
            [
                'points' => $points,
                'badge' => $badge,
                'streak' => $streak,
            ]
        );

        return [
            'points' => $points,
            'badge' => $badge,
            'streak' => $streak,
            'milestones' => $milestones,
            'nextMilestone' => $nextMilestone,
            'progressToNextMilestone' => $this->progressToNextMilestone($points, $milestones),
        ];
    }

    private function calculateStreak(User $student): int
    {
        $dates = $student->activityLogs()
            ->orderByDesc('created_at')
            ->get()
            ->map(fn ($log) => $log->created_at->toDateString())
            ->unique()
            ->values()
            ->map(fn (string $date) => Carbon::parse($date));

        if ($dates->isEmpty()) {
            return 0;
        }

        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $firstDate = $dates->first();

        if (! $firstDate->equalTo($today) && ! $firstDate->equalTo($yesterday)) {
            return 0;
        }

        $streak = 1;
        $currentDate = $firstDate;

        foreach ($dates->slice(1) as $date) {
            $diff = abs((int) $currentDate->diffInDays($date));

            if ($diff === 1) {
                $streak++;
                $currentDate = $date;
                continue;
            }

            if ($diff > 1) {
                break;
            }
        }

        return $streak;
    }

    private function badgeFor(int $points, int $streak): string
    {
        return match (true) {
            $points >= 700 || $streak >= 14 => 'Gold Learner Badge',
            $points >= 350 || $streak >= 7 => 'Silver Learner Badge',
            default => 'Bronze Learner Badge',
        };
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function milestones(): array
    {
        return [
            ['name' => 'Bronze Learner Badge', 'threshold' => 100, 'description' => 'Get started with steady practice and daily activity.'],
            ['name' => 'Silver Learner Badge', 'threshold' => 350, 'description' => 'Build consistent streaks and stronger capacity gains.'],
            ['name' => 'Gold Learner Badge', 'threshold' => 700, 'description' => 'Sustain high engagement and strong recovery momentum.'],
        ];
    }

    private function nextMilestone(int $points, array $milestones): ?array
    {
        foreach ($milestones as $milestone) {
            if ($points < $milestone['threshold']) {
                return $milestone;
            }
        }

        return null;
    }

    private function progressToNextMilestone(int $points, array $milestones): int
    {
        $nextMilestone = $this->nextMilestone($points, $milestones);

        if ($nextMilestone === null) {
            return 100;
        }

        $threshold = (int) $nextMilestone['threshold'];

        return (int) max(0, min(100, round(($points / max(1, $threshold)) * 100)));
    }
}