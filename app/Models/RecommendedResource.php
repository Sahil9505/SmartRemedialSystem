<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecommendedResource extends Model
{
    protected $fillable = [
        'student_id',
        'resource_name',
        'resource_type',
        'subject',
        'difficulty',
        'learning_style',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}