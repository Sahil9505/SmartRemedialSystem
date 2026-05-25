<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CapacityBuildingPlan extends Model
{
    protected $fillable = [
        'student_id',
        'goal',
        'strategy',
        'daily_activity',
        'target_score',
        'deadline',
        'progress',
        'status',
    ];

    protected $casts = [
        'deadline' => 'date',
        'progress' => 'integer',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
