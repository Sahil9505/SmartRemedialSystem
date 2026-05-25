<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentReward extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'student_id',
        'points',
        'badge',
        'streak',
    ];

    protected function casts(): array
    {
        return [
            'points' => 'integer',
            'streak' => 'integer',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}