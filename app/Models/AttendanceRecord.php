<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\PerformanceRecord;

class AttendanceRecord extends Model
{
    protected $table = 'attendance_records';

    protected $fillable = [
        'attendance_session_id',
        'student_id',
        'subject_id',
        'total_classes',
        'attended_classes',
        'attendance_percentage',
        'attendance_status',
        'daily_status',
        'recorded_at',
        'notes',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'attendance_percentage' => 'decimal:2',
            'recorded_at' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(AttendanceSession::class, 'attendance_session_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * Calculate and update attendance percentage
     */
    public function updateAttendancePercentage(): void
    {
        if ($this->total_classes > 0) {
            $percentage = ($this->attended_classes / $this->total_classes) * 100;
            $this->attendance_percentage = round($percentage, 2);
            
            // Update status based on percentage
            if ($percentage > 90) {
                $this->attendance_status = 'Excellent';
            } elseif ($percentage >= 75) {
                $this->attendance_status = 'Good';
            } elseif ($percentage >= 50) {
                $this->attendance_status = 'Needs Improvement';
            } else {
                $this->attendance_status = 'Critical';
            }
        }
    }

    /**
     * Boot method to handle automatic percentage calculation
     */
    protected static function booted(): void
    {
        static::saving(function (self $model) {
            $model->updateAttendancePercentage();
        });

        // Keep a PerformanceRecord in sync for attendance category
        static::saved(function (self $model) {
            PerformanceRecord::updateOrCreate(
                [
                    'student_id' => $model->student_id,
                    'subject_id' => $model->subject_id,
                    'category' => PerformanceRecord::CATEGORY_ATTENDANCE,
                    'recorded_at' => $model->recorded_at ?? now()->toDateString(),
                ],
                [
                    'score' => $model->attended_classes,
                    'max_score' => $model->total_classes,
                    'notes' => $model->notes ?? null,
                    'created_by' => $model->recorded_by ?? null,
                ]
            );
        });
    }
}
