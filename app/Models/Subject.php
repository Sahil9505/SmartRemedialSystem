<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $fillable = [
        'name',
        'code',
        'semester',
        'credits',
        'teacher_id',
        'description',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function performanceRecords(): HasMany
    {
        return $this->hasMany(PerformanceRecord::class);
    }

    public function remedialPlans(): HasMany
    {
        return $this->hasMany(RemedialPlan::class);
    }

    public function remedialSupports(): HasMany
    {
        return $this->hasMany(RemedialSupport::class);
    }

    public function attendanceSummaries(): HasMany
    {
        return $this->hasMany(AttendanceSummary::class);
    }

    public function scopeOwnedBy($query, ?User $teacher)
    {
        if ($teacher?->isTeacher()) {
            return $query->where('teacher_id', $teacher->id);
        }

        return $query;
    }
}
