<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentPerformanceSummary extends Model
{
    protected $fillable = [
        'student_id',
        'overall_attendance_percentage',
        'overall_marks_percentage',
        'gpa',
        'attendance_status',
        'performance_category',
        'weak_subjects_count',
        'strong_subjects_count',
        'performance_trend',
        'is_slow_learner',
        'requires_remedial',
        'last_updated_at',
    ];

    protected function casts(): array
    {
        return [
            'overall_attendance_percentage' => 'decimal:2',
            'overall_marks_percentage' => 'decimal:2',
            'gpa' => 'decimal:2',
            'performance_trend' => 'decimal:2',
            'is_slow_learner' => 'boolean',
            'requires_remedial' => 'boolean',
            'last_updated_at' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Scope to get slow learners
     */
    public function scopeSlowLearners($query)
    {
        return $query->where('is_slow_learner', true);
    }

    /**
     * Scope to get students requiring remedial
     */
    public function scopeNeedsRemedial($query)
    {
        return $query->where('requires_remedial', true);
    }

    /**
     * Scope to get excellent performers
     */
    public function scopeExcellentPerformers($query)
    {
        return $query->where('performance_category', 'Excellent Performer');
    }
}
