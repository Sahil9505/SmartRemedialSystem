<?php

namespace App\Services;

use App\Models\TeachingRecommendation;
use App\Models\User;
use Illuminate\Support\Str;

class InnovativeTeachingService
{
    /**
     * Generate teaching method recommendations for a student given signals.
     * Returns created TeachingRecommendation models.
     */
    public function generateFor(User $student, string $subject, string $learningStyle, string $performanceTrend = 'stable') : array
    {
        $subjectKey = Str::lower($subject);

        $candidates = $this->candidatesForSubject($subjectKey);

        $created = [];
        foreach ($candidates as $method => $resource) {
            $confidence = $this->estimateConfidence($method, $learningStyle, $performanceTrend);

            $created[] = TeachingRecommendation::create([
                'student_id' => $student->id,
                'subject' => ucfirst($subjectKey),
                'method' => $method,
                'resource' => $resource,
                'confidence_score' => $confidence,
            ]);
        }

        return $created;
    }

    public function getForStudent(User $student)
    {
        return TeachingRecommendation::where('student_id', $student->id)->orderByDesc('confidence_score')->get();
    }

    protected function candidatesForSubject(string $subject): array
    {
        return match ($subject) {
            'math' => [
                'Gamification' => 'Gamified practice module',
                'Flashcards' => 'Algebra flashcards set',
                'Interactive simulations' => 'Interactive algebra simulations',
            ],
            'science' => [
                'Experiments' => 'Guided experiment kits',
                'Interactive videos' => 'Lab walkthrough videos',
                'Peer learning' => 'Small group lab tasks',
            ],
            'english' => [
                'Story learning' => 'Narrative comprehension packs',
                'Podcast learning' => 'Curated podcasts',
                'Vocabulary games' => 'Gamified vocab drills',
            ],
            default => [
                'Interactive activities' => 'Mixed interactive resources',
                'Guided practice' => 'Step-by-step practice modules',
                'Peer review' => 'Peer learning prompts',
            ],
        };
    }

    protected function estimateConfidence(string $method, string $learningStyle, string $trend): int
    {
        $base = 75;
        $methodKey = Str::lower($method);
        $styleKey = Str::lower($learningStyle);

        // Adjust by trend
        if (Str::contains(Str::lower($trend), 'declin')) {
            $base -= 15;
        } elseif (Str::contains(Str::lower($trend), 'improv')) {
            $base += 5;
        }

        // Favor certain learning styles for some methods
        $styleBoost = 0;
        if ($styleKey === 'visual' || $styleKey === 'visual learner') {
            if (Str::contains($methodKey, 'interactive') || Str::contains($methodKey, 'flash')) $styleBoost += 10;
        }
        if ($styleKey === 'auditory' || $styleKey === 'auditory learner') {
            if (Str::contains($methodKey, 'podcast') || Str::contains($methodKey, 'peer')) $styleBoost += 10;
        }
        if ($styleKey === 'reading/writing' || Str::contains($styleKey, 'reading')) {
            if (Str::contains($methodKey, 'flash') || Str::contains($methodKey, 'vocab') || Str::contains($methodKey, 'story')) $styleBoost += 10;
        }
        if ($styleKey === 'kinesthetic' || Str::contains($styleKey, 'kinesthetic')) {
            if (Str::contains($methodKey, 'gamification') || Str::contains($methodKey, 'experimen')) $styleBoost += 10;
        }

        $score = max(30, min(100, $base + $styleBoost));
        return (int) $score;
    }
}
