<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiagnosticAnalysis extends Model
{
    protected $fillable = [
        'student_id', 'subject_id', 'subject', 'topic', 'score', 'strength_level', 'weakness_reason', 'suggested_intervention'
    ];

    protected $casts = [
        'score' => 'float',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
