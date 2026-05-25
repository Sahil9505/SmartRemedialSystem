<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RemedialSupport extends Model
{
    protected $fillable = [
        'student_id',
        'subject_id',
        'created_by',
        'task_title',
        'task_details',
        'recommendation',
        'resource_title',
        'resource_path',
        'student_attachment_path',
        'weak_subject_snapshot',
        'quiz_title',
        'quiz_url',
        'progress_percent',
        'status',
        'student_notes',
        'due_date',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'weak_subject_snapshot' => 'array',
            'progress_percent' => 'integer',
            'due_date' => 'date',
            'completed_at' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
