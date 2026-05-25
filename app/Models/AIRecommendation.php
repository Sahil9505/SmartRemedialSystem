<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AIRecommendation extends Model
{
    protected $table = 'ai_recommendations';

    protected $fillable = [
        'student_id',
        'recommendation_type',
        'title',
        'description',
        'action_steps',
        'priority_score',
        'status',
        'related_subject_id',
        'generated_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'priority_score' => 'decimal:2',
            'action_steps' => 'array',
            'generated_at' => 'date',
            'resolved_at' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function relatedSubject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'related_subject_id');
    }

    /**
     * Scope to get active recommendations
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to get high priority recommendations
     */
    public function scopeHighPriority($query)
    {
        return $query->where('priority_score', '>=', 70);
    }

    /**
     * Mark recommendation as resolved
     */
    public function markAsResolved(): void
    {
        $this->update([
            'status' => 'resolved',
            'resolved_at' => now()->toDateString(),
        ]);
    }
}
