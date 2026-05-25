<?php

namespace App\Services;

use App\Models\DiagnosticAnalysis;
use App\Models\QuestionBank;
use App\Models\QuizAttempt;
use App\Models\Subject;
use App\Models\User;

class DiagnosticQuizService
{
    /**
     * Analyze a QuizAttempt and produce per-topic diagnostic analyses.
     * Returns collection of DiagnosticAnalysis models created.
     */
    public function analyzeAttempt(QuizAttempt $attempt)
    {
        $session = $attempt->session;
        $questionIds = $session->question_ids ?? [];
        $questions = QuestionBank::whereIn('id', $questionIds)->get()->keyBy('id');
        $answers = $attempt->answers ?? [];

        // Group by topic (try to extract from question_text or explanation)
        $topics = [];

        foreach ($questions as $q) {
            $topic = $this->extractTopicFromQuestion($q) ?: $q->subject?->name ?? 'General';
            if (!isset($topics[$topic])) {
                $topics[$topic] = ['correct' => 0, 'max' => 0, 'subject_id' => $q->subject_id ?? null, 'subject' => $q->subject?->name ?? null];
            }
            $topics[$topic]['max'] += $q->marks;
            $given = strtoupper($answers[$q->id] ?? '');
            if ($given === $q->correct_option) {
                $topics[$topic]['correct'] += $q->marks;
            }
        }

        $results = [];
        foreach ($topics as $topic => $data) {
            $score = $data['max'] > 0 ? round(($data['correct'] / $data['max']) * 100, 2) : 0;
            $strength = $this->strengthLevel($score);
            $reason = $this->weaknessReason($score);
            $intervention = $this->suggestedIntervention($topic, $score);

            $analysis = DiagnosticAnalysis::create([
                'student_id' => $attempt->student_id,
                'subject_id' => $data['subject_id'] ?? null,
                'subject' => $data['subject'] ?? null,
                'topic' => $topic,
                'score' => $score,
                'strength_level' => $strength,
                'weakness_reason' => $reason,
                'suggested_intervention' => $intervention,
            ]);

            $results[] = $analysis;
        }

        return collect($results);
    }

    /**
     * Analyze from topic->score input (0..100) directly.
     */
    public function analyzeFromTopicScores($student, $subject, array $topicScores)
    {
        $results = [];
        foreach ($topicScores as $topic => $score) {
            $s = max(0, min(100, (float) $score));
            $strength = $this->strengthLevel($s);
            $reason = $this->weaknessReason($s);
            $intervention = $this->suggestedIntervention($topic, $s);

            $results[] = DiagnosticAnalysis::create([
                'student_id' => $student->id ?? $student,
                'subject' => $subject,
                'topic' => $topic,
                'score' => $s,
                'strength_level' => $strength,
                'weakness_reason' => $reason,
                'suggested_intervention' => $intervention,
            ]);
        }
        return collect($results);
    }

    protected function strengthLevel(float $score): string
    {
        if ($score >= 80) return 'Strong';
        if ($score >= 60) return 'Moderate';
        return 'Weak';
    }

    protected function weaknessReason(float $score): string
    {
        if ($score >= 60) return 'Performance acceptable';
        if ($score >= 40) return 'Partial understanding; revisit core steps';
        return 'Significant gaps in fundamentals';
    }

    protected function suggestedIntervention(string $topic, float $score): string
    {
        if ($score >= 80) return 'Continue practice and advance topics';
        if ($score >= 60) return 'Targeted practice problems and short revision videos';
        if ($score >= 40) return 'Worked examples, guided practice and short quizzes';
        return 'One-on-one remedial sessions, scaffolded tasks and repeated retrieval practice';
    }

    protected function extractTopicFromQuestion(QuestionBank $q): ?string
    {
        // Attempt to extract 'Topic: X' from question_text or explanation
        foreach (['question_text', 'explanation'] as $field) {
            $text = $q->{$field} ?? '';
            if (preg_match('/Topic[:\-]\s*([A-Za-z0-9\s&]+)/i', $text, $m)) {
                return trim($m[1]);
            }
        }
        // fallback: look for capitalized words typically representing topics (e.g., 'Algebra')
        if (preg_match('/\b(Algebra|Geometry|Trigonometry|Calculus|Mechanics|Optics|Grammar|Vocabulary)\b/i', $q->question_text ?? '', $m)) {
            return $m[1];
        }
        return null;
    }

    /**
     * Return latest weak topics for students (used by teacher dashboard)
     */
    public function latestWeakTopics($limit = 8)
    {
        return DiagnosticAnalysis::with('student')
            ->whereIn('strength_level', ['Weak'])
            ->orderByDesc('score')
            ->take($limit)
            ->get();
    }
}
