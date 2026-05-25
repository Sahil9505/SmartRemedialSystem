<?php

namespace App\Services;

use App\Models\LearningProfile;
use App\Models\PerformanceRecord;
use App\Models\User;

class LearningStyleService
{
    public const VISUAL = 'Visual Learner';
    public const AUDITORY = 'Auditory Learner';
    public const READING_WRITING = 'Reading/Writing Learner';
    public const KINESTHETIC = 'Kinesthetic Learner';

    public function profileFor(User $student, bool $persist = true): array
    {
        $student->loadMissing([
            'performanceRecords.subject',
            'assignmentSubmissions',
            'attendanceRecords',
            'quizAttempts',
            'learningProfile',
        ]);

        $metrics = $this->collectMetrics($student);
        $styleKey = $this->detectStyle($metrics);
        $styleLabel = $this->styleLabel($styleKey);
        $confidence = $this->confidence($styleKey, $metrics);

        $payload = [
            'student_id' => $student->id,
            'learning_style' => $styleLabel,
            'attention_span' => $this->attentionSpan($metrics),
            'quiz_preference' => $this->quizPreference($styleKey, $metrics),
            'resource_preference' => $this->resourcePreference($styleKey),
            'recommended_method' => $this->recommendedMethod($styleKey),
        ];

        $profile = $persist
            ? LearningProfile::query()->updateOrCreate(['student_id' => $student->id], $payload)
            : new LearningProfile($payload);

        return [
            'profile' => $profile,
            'learning_style' => $styleLabel,
            'learning_style_key' => $styleKey,
            'confidence' => $confidence,
            'attention_span' => $payload['attention_span'],
            'quiz_preference' => $payload['quiz_preference'],
            'resource_preference' => $payload['resource_preference'],
            'recommended_method' => $payload['recommended_method'],
            'study_strategy' => $this->studyStrategy($styleKey),
            'signals' => $this->signalSummary($styleKey, $metrics),
            'metrics' => $metrics,
        ];
    }

    private function collectMetrics(User $student): array
    {
        $quizScores = $student->performanceRecords
            ->where('category', PerformanceRecord::CATEGORY_QUIZ)
            ->pluck('percentage');

        $quizAttemptScores = $student->quizAttempts->pluck('percentage');
        $assignmentScores = $student->performanceRecords
            ->where('category', PerformanceRecord::CATEGORY_ASSIGNMENT)
            ->pluck('percentage');

        $submissionScores = $student->assignmentSubmissions
            ->pluck('grade')
            ->filter(fn ($grade) => is_numeric($grade) && (float) $grade > 0 && (float) $grade <= 100)
            ->values();

        $markScores = $student->performanceRecords
            ->where('category', PerformanceRecord::CATEGORY_MARKS)
            ->pluck('percentage');

        $attendanceScores = $student->attendanceRecords
            ->pluck('attendance_percentage');

        $quizAverage = $this->average($quizScores->merge($quizAttemptScores));
        $assignmentAverage = $this->average($assignmentScores->merge($submissionScores));
        $marksAverage = $this->average($markScores);
        $attendanceAverage = $this->average($attendanceScores);

        return [
            'quiz_average' => $quizAverage,
            'assignment_average' => $assignmentAverage,
            'marks_average' => $marksAverage,
            'attendance_average' => $attendanceAverage,
            'quiz_attempt_count' => $student->quizAttempts->count(),
            'assignment_submission_count' => $student->assignmentSubmissions->count(),
            'submitted_file_count' => $student->assignmentSubmissions->whereNotNull('submission_file_path')->count(),
            'evidence_count' => collect([
                $quizScores->isNotEmpty(),
                $quizAttemptScores->isNotEmpty(),
                $assignmentScores->isNotEmpty(),
                $submissionScores->isNotEmpty(),
                $markScores->isNotEmpty(),
                $attendanceScores->isNotEmpty(),
            ])->filter()->count(),
        ];
    }

    private function detectStyle(array $metrics): string
    {
        $quiz = $metrics['quiz_average'];
        $assignments = $metrics['assignment_average'];
        $marks = $metrics['marks_average'];
        $attendance = $metrics['attendance_average'];

        if ($quiz === 0.0 && $assignments === 0.0 && $marks === 0.0 && $attendance === 0.0) {
            return 'reading';
        }

        if ($marks >= $quiz + 10 && $marks >= max($assignments - 5, 0)) {
            return 'visual';
        }

        if ($quiz >= $assignments + 8 && $quiz >= max($marks - 5, 0)) {
            return 'auditory';
        }

        if ($assignments >= $quiz + 8 && $assignments >= max($marks - 5, 0)) {
            return $attendance >= 65 ? 'kinesthetic' : 'reading';
        }

        if ($attendance >= 75 && $quiz >= $assignments) {
            return 'auditory';
        }

        if ($assignments >= $marks) {
            return 'kinesthetic';
        }

        return 'reading';
    }

    private function confidence(string $styleKey, array $metrics): int
    {
        $primaryGap = match ($styleKey) {
            'visual' => $metrics['marks_average'] - max($metrics['quiz_average'], $metrics['assignment_average']),
            'auditory' => $metrics['quiz_average'] - max($metrics['marks_average'], $metrics['assignment_average']),
            'kinesthetic' => $metrics['assignment_average'] - $metrics['quiz_average'] + max(0, 70 - $metrics['attendance_average']) * 0.25,
            default => $metrics['assignment_average'] - max($metrics['quiz_average'], $metrics['marks_average']),
        };

        $confidence = 55 + ($primaryGap * 0.9) + ($metrics['evidence_count'] * 4);

        return (int) round(min(98, max(52, $confidence)));
    }

    private function attentionSpan(array $metrics): int
    {
        $focus = ($metrics['attendance_average'] * 0.35)
            + ($metrics['quiz_average'] * 0.25)
            + ($metrics['assignment_average'] * 0.25)
            + (min(12, $metrics['quiz_attempt_count'] + $metrics['assignment_submission_count']) * 1.5);

        return (int) round(min(100, max(0, $focus)));
    }

    private function quizPreference(string $styleKey, array $metrics): string
    {
        $prefix = match ($styleKey) {
            'visual' => 'image-rich quizzes and worked examples',
            'auditory' => 'short oral recap quizzes and guided discussions',
            'kinesthetic' => 'practice-first quizzes with step-by-step hints',
            default => 'written-response quizzes and note-based prompts',
        };

        if ($metrics['quiz_average'] < 60) {
            return 'Guided '.$prefix.' with instant feedback';
        }

        return ucfirst($prefix);
    }

    private function resourcePreference(string $styleKey): string
    {
        return match ($styleKey) {
            'visual' => 'Video lessons, diagrams, and color-coded notes',
            'auditory' => 'Teacher explanations, discussions, and audio revision',
            'kinesthetic' => 'Practice sheets, demos, and project-based tasks',
            default => 'Text notes, summaries, and question banks',
        };
    }

    private function recommendedMethod(string $styleKey): string
    {
        return match ($styleKey) {
            'visual' => 'Use short videos, charts, and mind maps before practice questions.',
            'auditory' => 'Teach through discussion, read-aloud explanations, and quick oral recap.',
            'kinesthetic' => 'Demonstrate the concept with steps, then let the student practice immediately.',
            default => 'Use structured notes, summaries, and frequent written recall checks.',
        };
    }

    private function studyStrategy(string $styleKey): string
    {
        return match ($styleKey) {
            'visual' => 'Watch one short video, redraw the concept, and solve a sample question.',
            'auditory' => 'Explain the topic aloud, discuss it with someone, then do a quick quiz.',
            'kinesthetic' => 'Learn by doing: attempt examples first, then revise the theory behind each step.',
            default => 'Rewrite the notes in your own words and turn each page into short questions.',
        };
    }

    private function signalSummary(string $styleKey, array $metrics): array
    {
        $signals = [
            sprintf('Quiz average: %s%%', number_format($metrics['quiz_average'], 1)),
            sprintf('Assignment average: %s%%', number_format($metrics['assignment_average'], 1)),
            sprintf('Attendance average: %s%%', number_format($metrics['attendance_average'], 1)),
        ];

        $signals[] = match ($styleKey) {
            'visual' => 'Visual explanations and video-led revision are the strongest fit.',
            'auditory' => 'Verbal teaching and live discussion will likely hold attention best.',
            'kinesthetic' => 'Hands-on practice and guided repetition should improve retention.',
            default => 'Written summaries and note-based revision look most effective.',
        };

        return $signals;
    }

    private function styleLabel(string $styleKey): string
    {
        return match ($styleKey) {
            'visual' => self::VISUAL,
            'auditory' => self::AUDITORY,
            'kinesthetic' => self::KINESTHETIC,
            default => self::READING_WRITING,
        };
    }

    private function average(iterable $scores): float
    {
        $values = collect($scores)
            ->filter(fn ($score) => is_numeric($score))
            ->map(fn ($score) => (float) $score)
            ->values();

        if ($values->isEmpty()) {
            return 0.0;
        }

        return round((float) $values->avg(), 1);
    }
}