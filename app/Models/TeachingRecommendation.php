<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeachingRecommendation extends Model
{
    protected $fillable = [
        'student_id',
        'subject',
        'method',
        'resource',
        'confidence_score',
    ];

    protected $casts = [
        'confidence_score' => 'integer',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
