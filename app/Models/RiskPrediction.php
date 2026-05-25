<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskPrediction extends Model
{
    protected $fillable = [
        'student_id',
        'risk_score',
        'risk_level',
        'prediction_reason',
        'confidence',
    ];

    protected $casts = [
        'risk_score' => 'float',
        'confidence' => 'integer',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
