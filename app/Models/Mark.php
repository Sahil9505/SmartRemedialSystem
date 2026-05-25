<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\PerformanceRecord;

class Mark extends Model
{
    protected $fillable = [
        'student_id',
        'subject_id',
        'exam_id',
        'marks_obtained',
        'max_marks',
        'percentage',
        'grade',
        'performance_category',
        'recorded_at',
        'notes',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'marks_obtained' => 'decimal:2',
            'max_marks' => 'decimal:2',
            'percentage' => 'decimal:2',
            'recorded_at' => 'date',
        ];
    }

    public function getScoreAttribute(): float
    {
        return (float) $this->marks_obtained;
    }

    public function setScoreAttribute($value): void
    {
        $this->attributes['marks_obtained'] = $value;
    }

    public function getMaxScoreAttribute(): float
    {
        return (float) $this->max_marks;
    }

    public function setMaxScoreAttribute($value): void
    {
        $this->attributes['max_marks'] = $value;
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * Calculate and update marks percentage and grade
     */
    public function updatePercentageAndGrade(): void
    {
        if ($this->max_marks > 0) {
            $percentage = ($this->marks_obtained / $this->max_marks) * 100;
            $this->percentage = round($percentage, 2);

            // Determine grade
            if ($percentage >= 90) {
                $this->grade = 'O';
                $this->performance_category = 'Excellent Performer';
            } elseif ($percentage >= 80) {
                $this->grade = 'A+';
                $this->performance_category = 'Good Performer';
            } elseif ($percentage >= 70) {
                $this->grade = 'A';
                $this->performance_category = 'Average';
            } elseif ($percentage >= 60) {
                $this->grade = 'B+';
                $this->performance_category = 'Average';
            } elseif ($percentage >= 50) {
                $this->grade = 'B';
                $this->performance_category = 'Needs Improvement';
            } elseif ($percentage >= 40) {
                $this->grade = 'C';
                $this->performance_category = 'Needs Improvement';
            } else {
                $this->grade = 'F';
                $this->performance_category = 'Slow Learner';
            }
        }
    }

    /**
     * Boot method to handle automatic percentage calculation
     */
    protected static function booted(): void
    {
        static::saving(function (self $model) {
            $model->updatePercentageAndGrade();
        });

        // After a mark is saved, ensure a corresponding PerformanceRecord exists
        static::saved(function (self $model) {
            PerformanceRecord::updateOrCreate(
                [
                    'student_id' => $model->student_id,
                    'subject_id' => $model->subject_id,
                    'category' => PerformanceRecord::CATEGORY_MARKS,
                    'recorded_at' => $model->recorded_at ?? now()->toDateString(),
                ],
                [
                    'score' => $model->marks_obtained,
                    'max_score' => $model->max_marks,
                    'notes' => $model->notes ?? null,
                    'created_by' => $model->recorded_by ?? null,
                ]
            );
        });
    }
}
