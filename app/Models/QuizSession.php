<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizSession extends Model
{
    protected $fillable = [
        'title', 'subject_id', 'teacher_id',
        'question_ids', 'time_limit_minutes',
        'is_active', 'starts_at', 'ends_at',
    ];

    protected $casts = [
        'question_ids' => 'array',
        'is_active'    => 'boolean',
        'starts_at'    => 'datetime',
        'ends_at'      => 'datetime',
    ];

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function questions()
    {
        return QuestionBank::whereIn('id', $this->question_ids ?? [])->get();
    }

    public function getTotalMarksAttribute(): int
    {
        return QuestionBank::whereIn('id', $this->question_ids ?? [])
            ->sum('marks');
    }
}
