<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizAttempt extends Model
{
    protected $fillable = [
        'quiz_session_id', 'student_id', 'answers',
        'score', 'max_score', 'percentage',
        'auto_graded', 'submitted_at',
    ];

    protected $casts = [
        'answers'      => 'array',
        'auto_graded'  => 'boolean',
        'submitted_at' => 'datetime',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(QuizSession::class, 'quiz_session_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Auto-grade this attempt against the question bank.
     */
    public function autoGrade(): void
    {
        $session   = $this->session;
        $questions = QuestionBank::whereIn('id', $session->question_ids ?? [])->get()->keyBy('id');
        $answers   = $this->answers ?? [];

        $score    = 0;
        $maxScore = 0;

        foreach ($questions as $q) {
            $maxScore += $q->marks;
            $given     = strtoupper($answers[$q->id] ?? '');
            if ($given === $q->correct_option) {
                $score += $q->marks;
            }
        }

        $this->update([
            'score'       => $score,
            'max_score'   => $maxScore,
            'percentage'  => $maxScore > 0 ? round(($score / $maxScore) * 100, 2) : 0,
            'auto_graded' => true,
        ]);
    }
}
