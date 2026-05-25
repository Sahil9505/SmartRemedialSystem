<?php

namespace App\Services;

use App\Models\RecommendedResource;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ResourceRecommendationService
{
    public function __construct(
        private readonly LearningStyleService $learningStyleService,
        private readonly StudentInsightsService $studentInsightsService,
    ) {
    }

    public function recommendationsFor(User $student): Collection
    {
        $learningProfile = $this->learningStyleService->profileFor($student);
        $subjectProfiles = $this->studentInsightsService->weakSubjectDetails($student);

        if ($subjectProfiles->isEmpty()) {
            $subjectProfiles = $this->studentInsightsService->subjectProfiles($student)
                ->sortBy('average')
                ->take(3)
                ->values()
                ->map(fn (array $profile) => [
                    ...$profile,
                    'is_weak' => false,
                ]);
        }

        if ($subjectProfiles->isEmpty()) {
            $subjectProfiles = collect([
                [
                    'subject_name' => 'General Study',
                    'average' => 0,
                    'is_weak' => false,
                ],
            ]);
        }

        $recommendations = $subjectProfiles
            ->sortBy('average')
            ->take(3)
            ->values()
            ->map(function (array $profile) use ($learningProfile) {
                $subjectName = (string) ($profile['subject_name'] ?? 'General Study');
                $average = (float) ($profile['average'] ?? 0);
                $styleKey = (string) ($learningProfile['learning_style_key'] ?? 'reading');
                $styleLabel = (string) ($learningProfile['learning_style'] ?? LearningStyleService::READING_WRITING);

                return [
                    'resource_name' => $this->resourceName($subjectName, $styleKey),
                    'resource_type' => $this->resourceType($styleKey),
                    'subject' => $subjectName,
                    'difficulty' => $this->difficultyLabel($average),
                    'learning_style' => $styleLabel,
                    'reason' => $this->reasonFor($subjectName, $profile['is_weak'] ?? ($average < 50), $styleLabel),
                ];
            });

        DB::transaction(function () use ($student, $recommendations): void {
            $student->recommendedResources()->delete();

            $student->recommendedResources()->createMany(
                $recommendations->map(fn (array $item) => [
                    'resource_name' => $item['resource_name'],
                    'resource_type' => $item['resource_type'],
                    'subject' => $item['subject'],
                    'difficulty' => $item['difficulty'],
                    'learning_style' => $item['learning_style'],
                ])->all()
            );
        });

        return RecommendedResource::query()
            ->where('student_id', $student->id)
            ->orderBy('id')
            ->get()
            ->map(function (RecommendedResource $resource) use ($recommendations) {
                $matchedRecommendation = $recommendations->firstWhere('subject', $resource->subject);
                $reason = $matchedRecommendation['reason']
                    ?? sprintf('Recommended because %s weakness detected', $resource->subject);

                return [
                    'resource_name' => $resource->resource_name,
                    'resource_type' => $resource->resource_type,
                    'subject' => $resource->subject,
                    'difficulty' => $resource->difficulty,
                    'learning_style' => $resource->learning_style,
                    'reason' => $reason,
                ];
            })
            ->values();
    }

    private function resourceType(string $styleKey): string
    {
        return match ($styleKey) {
            'visual' => 'videos',
            'kinesthetic' => 'activities',
            default => 'PDFs',
        };
    }

    private function resourceName(string $subjectName, string $styleKey): string
    {
        return match ($styleKey) {
            'visual' => sprintf('%s video walkthrough', $subjectName),
            'kinesthetic' => sprintf('%s activity set', $subjectName),
            default => sprintf('%s PDF revision pack', $subjectName),
        };
    }

    private function difficultyLabel(float $average): string
    {
        return match (true) {
            $average < 35 => 'Foundational',
            $average < 50 => 'Targeted Practice',
            $average < 65 => 'Revision',
            default => 'Extension',
        };
    }

    private function reasonFor(string $subjectName, bool $isWeak, string $learningStyle): string
    {
        if ($isWeak && $subjectName !== 'General Study') {
            return sprintf('Recommended because %s weakness detected', $subjectName);
        }

        return sprintf('Recommended because your %s profile matches this resource format', $learningStyle);
    }
}