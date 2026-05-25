<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PerformanceRecord extends Model
{
    public const CATEGORY_MARKS = 'marks';

    public const CATEGORY_ATTENDANCE = 'attendance';

    public const CATEGORY_ASSIGNMENT = 'assignment';

    public const CATEGORY_QUIZ = 'quiz';

    protected $fillable = [
        'student_id',
        'subject_id',
        'category',
        'score',
        'max_score',
        'recorded_at',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'decimal:2',
            'max_score' => 'decimal:2',
            'recorded_at' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class, 'assignment_record_id');
    }

    public function getPercentageAttribute(): float
    {
        if (! $this->max_score || (float) $this->max_score <= 0) {
            return 0.0;
        }

        return round(min(100, max(0, ((float) $this->score / (float) $this->max_score) * 100)), 1);
    }
}
