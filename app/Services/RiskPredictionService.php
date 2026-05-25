<?php

namespace App\Services;

use App\Models\RiskPrediction;
use App\Models\User;
use Illuminate\Support\Str;

class RiskPredictionService
{
    /**
     * Weights used for risk calculation (sum to 1.0)
     * attendance 20%, marks 35%, assignments 15%, quiz 15%, improvement trend 10%, engagement 5%
     */
    protected array $weights = [
        'attendance' => 0.20,
        'marks' => 0.35,
        'assignments' => 0.15,
        'quiz' => 0.15,
        'trend' => 0.10,
        'engagement' => 0.05,
    ];

    /**
     * Predict risk for a student given metrics.
     * Metrics should be 0..100 where higher is better.
     * Returns the RiskPrediction model instance.
     */
    public function predictFor(User $student, array $metrics): RiskPrediction
    {
        // normalize inputs
        $attendance = $this->clamp($metrics['attendance'] ?? 0);
        $marks = $this->clamp($metrics['marks'] ?? 0);
        $assignments = $this->clamp($metrics['assignments'] ?? 0);
        $quiz = $this->clamp($metrics['quiz'] ?? 0);
        $trend = $this->clamp($metrics['trend'] ?? 0);
        $engagement = $this->clamp($metrics['engagement'] ?? 0);

        // risk contributions: higher metric -> lower risk, so invert (100 - metric)
        $components = [
            'attendance' => (100 - $attendance) * $this->weights['attendance'],
            'marks' => (100 - $marks) * $this->weights['marks'],
            'assignments' => (100 - $assignments) * $this->weights['assignments'],
            'quiz' => (100 - $quiz) * $this->weights['quiz'],
            'trend' => (100 - $trend) * $this->weights['trend'],
            'engagement' => (100 - $engagement) * $this->weights['engagement'],
        ];

        $riskScore = array_sum($components);
        // ensure 0..100
        $riskScore = max(0, min(100, round($riskScore, 2)));

        $riskLevel = $this->levelForScore($riskScore);

        // Build human-readable reason: top 2 contributors
        arsort($components);
        $top = array_slice($components, 0, 2, true);
        $reasons = [];
        foreach ($top as $key => $val) {
            $label = Str::title(str_replace('_', ' ', $key));
            $reasons[] = "$label contributing " . round($val, 1) . "%";
        }
        $reasonText = implode('; ', $reasons);

        // Confidence: higher when score is extreme (very low or very high)
        $confidence = (int) min(100, max(30, 60 + abs($riskScore - 50) * 0.8));

        $prediction = RiskPrediction::updateOrCreate(
            ['student_id' => $student->id],
            [
                'risk_score' => $riskScore,
                'risk_level' => $riskLevel,
                'prediction_reason' => $reasonText,
                'confidence' => $confidence,
            ]
        );

        return $prediction;
    }

    protected function clamp($v): float
    {
        return max(0, min(100, (float) $v));
    }

    protected function levelForScore(float $score): string
    {
        if ($score <= 25) return 'LOW';
        if ($score <= 50) return 'MEDIUM';
        if ($score <= 75) return 'HIGH';
        return 'CRITICAL';
    }

    /**
     * Return students at risk ordered by descending risk score.
     * By default, returns predictions with risk_score > 25 (exclude LOW)
     */
    public function studentsAtRisk(int $limit = 10)
    {
        return RiskPrediction::with('student')
            ->where('risk_score', '>', 25)
            ->orderByDesc('risk_score')
            ->take($limit)
            ->get();
    }
}
