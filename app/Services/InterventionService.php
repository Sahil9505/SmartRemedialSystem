<?php

namespace App\Services;

use App\Models\Intervention;
use App\Models\User;
use Carbon\Carbon;

class InterventionService
{
    /** Create a new intervention */
    public function createIntervention(array $data): Intervention
    {
        $payload = [
            'student_id' => $data['student_id'],
            'teacher_id' => $data['teacher_id'],
            'strategy' => $data['strategy'],
            'notes' => $data['notes'] ?? null,
            'date' => $data['date'] ?? Carbon::now()->toDateString(),
            'status' => $data['status'] ?? 'planned',
        ];

        return Intervention::create($payload);
    }

    /** Return history for a student */
    public function historyForStudent(User|int $student)
    {
        $id = $student instanceof User ? $student->id : $student;
        return Intervention::with('teacher')
            ->where('student_id', $id)
            ->orderByDesc('date')
            ->get();
    }

    /** Record improvement score for an intervention */
    public function recordImprovement(Intervention $intervention, float $score, string $status = 'completed') : Intervention
    {
        $intervention->improvement_score = $score;
        $intervention->status = $status;
        $intervention->save();

        return $intervention->refresh();
    }
}
