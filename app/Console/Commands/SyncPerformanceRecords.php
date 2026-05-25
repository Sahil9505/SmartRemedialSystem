<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Mark;
use App\Models\AttendanceRecord;
use App\Models\PerformanceRecord;

class SyncPerformanceRecords extends Command
{
    protected $signature = 'performance:sync';

    protected $description = 'Sync existing marks and attendance into PerformanceRecord table for analytics.';

    public function handle(): int
    {
        $this->info('Syncing marks...');

        Mark::all()->each(function (Mark $m) {
            PerformanceRecord::updateOrCreate([
                'student_id' => $m->student_id,
                'subject_id' => $m->subject_id,
                'category' => PerformanceRecord::CATEGORY_MARKS,
                'recorded_at' => $m->recorded_at ?? now()->toDateString(),
            ], [
                'score' => $m->marks_obtained,
                'max_score' => $m->max_marks,
                'notes' => $m->notes ?? null,
                'created_by' => $m->recorded_by ?? null,
            ]);
        });

        $this->info('Syncing attendance...');

        AttendanceRecord::all()->each(function (AttendanceRecord $a) {
            PerformanceRecord::updateOrCreate([
                'student_id' => $a->student_id,
                'subject_id' => $a->subject_id,
                'category' => PerformanceRecord::CATEGORY_ATTENDANCE,
                'recorded_at' => $a->recorded_at ?? now()->toDateString(),
            ], [
                'score' => $a->attended_classes,
                'max_score' => $a->total_classes,
                'notes' => $a->notes ?? null,
                'created_by' => $a->recorded_by ?? null,
            ]);
        });

        $this->info('Done.');

        return 0;
    }
}
