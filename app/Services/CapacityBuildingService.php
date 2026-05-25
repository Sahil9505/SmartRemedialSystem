<?php

namespace App\Services;

use App\Models\CapacityBuildingPlan;
use App\Models\User;
use Carbon\Carbon;

class CapacityBuildingService
{
    /**
     * Generate a simple personalized capacity building plan and persist it.
     */
    public function generateFor(User $student, string $focusArea = 'General', array $overrides = []): CapacityBuildingPlan
    {
        $title = $focusArea;

        // Basic heuristic defaults
        $defaults = [
            'goal' => "Improve {$title} by 15%",
            'strategy' => 'Focused short practice sessions with gamified reinforcement',
            'daily_activity' => '20 minutes focused practice',
            'target_score' => 75,
            'deadline' => Carbon::today()->addDays(30)->toDateString(),
            'progress' => 0,
            'status' => 'active',
        ];

        $data = array_merge($defaults, $overrides, ['student_id' => $student->id]);

        return CapacityBuildingPlan::create($data);
    }

    public function studentActivePlan(User $student): ?CapacityBuildingPlan
    {
        return CapacityBuildingPlan::where('student_id', $student->id)
            ->where('status', 'active')
            ->orderByDesc('created_at')
            ->first();
    }

    public function updateProgress(CapacityBuildingPlan $plan, int $progress): CapacityBuildingPlan
    {
        $plan->progress = max(0, min(100, $progress));
        if ($plan->progress >= 100) {
            $plan->status = 'completed';
        }
        $plan->save();

        return $plan;
    }
}
