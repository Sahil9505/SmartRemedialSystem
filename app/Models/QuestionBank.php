<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuestionBank extends Model
{
    protected $table = 'question_bank';

    protected $fillable = [
        'subject_id', 'created_by', 'question_text',
        'option_a', 'option_b', 'option_c', 'option_d',
        'correct_option', 'marks', 'difficulty', 'explanation',
    ];

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getDifficultyColorAttribute(): string
    {
        return match($this->difficulty) {
            'easy'   => 'emerald',
            'medium' => 'amber',
            'hard'   => 'rose',
            default  => 'slate',
        };
    }
}
