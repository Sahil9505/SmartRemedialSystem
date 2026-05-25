<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningProfile extends Model
{
    protected $fillable = [
        'student_id',
        'learning_style',
        'attention_span',
        'quiz_preference',
        'resource_preference',
        'recommended_method',
    ];

    protected function casts(): array
    {
        return [
            'attention_span' => 'integer',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}