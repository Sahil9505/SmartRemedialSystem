<?php

namespace App\Jobs;

use App\Mail\GuardianAlertMail;
use App\Models\User;
use App\Services\StudentInsightsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Dispatched whenever a student is flagged as a slow learner or assigned
 * a remedial support task. Runs on the default queue so the HTTP response
 * is not blocked by the mail send.
 *
 * Dispatch examples:
 *
 *   // After marking a student as slow learner:
 *   NotifyGuardianJob::dispatch($student, 'slow_learner');
 *
 *   // After creating a remedial support task:
 *   NotifyGuardianJob::dispatch($student, 'remedial_task', [
 *       'task_title'   => $support->task_title,
 *       'task_details' => $support->task_details,
 *       'due_date'     => $support->due_date?->format('d M Y'),
 *   ]);
 */
class NotifyGuardianJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** Retry up to 3 times with exponential back-off (60s, 120s, 240s). */
    public int $tries = 3;

    /** Maximum seconds before the job is considered failed. */
    public int $timeout = 60;

    public function __construct(
        private readonly User   $student,
        private readonly string $alertType,   // 'slow_learner' | 'remedial_task'
        private readonly array  $extra = [],  // optional extra data per alert type
    ) {}

    public function handle(StudentInsightsService $insights): void
    {
        // Load guardian info from the students profile table.
        $this->student->loadMissing('studentProfile');
        $profile = $this->student->studentProfile;

        if (! $profile || blank($profile->guardian_email)) {
            Log::info('GuardianAlert skipped — no guardian email configured', [
                'student_id' => $this->student->id,
                'alert_type' => $this->alertType,
            ]);
            return;
        }

        $guardianEmail = $profile->guardian_email;
        if (! filter_var($guardianEmail, FILTER_VALIDATE_EMAIL)) {
            Log::info('GuardianAlert skipped — guardian_email is not a valid email address', [
                'student_id' => $this->student->id,
                'email'      => $guardianEmail,
            ]);
            return;
        }

        // Build the performance summary for the email body.
        $dashboard   = $insights->buildDashboard($this->student);
        $weakSubjects = collect($dashboard['subjectProfiles'])
            ->filter(fn (array $p) => ($p['has_data'] ?? true) && $p['average'] < 60)
            ->map(fn (array $p) => [
                'subject' => $p['subject_name'],
                'average' => $p['average'],
            ])
            ->values()
            ->toArray();

        $mailable = new GuardianAlertMail(
            guardianName:  $profile->guardian_name ?? 'Guardian',
            studentName:   $this->student->name,
            alertType:     $this->alertType,
            overallScore:  $dashboard['overallPerformance'],
            riskLevel:     $dashboard['riskLevel'],
            weakSubjects:  $weakSubjects,
            taskTitle:     $this->extra['task_title'] ?? null,
            taskDetails:   $this->extra['task_details'] ?? null,
            dueDate:       $this->extra['due_date'] ?? null,
            schoolName:    config('app.name', 'School'),
        );

        Mail::to($guardianEmail)->send($mailable);

        Log::info('GuardianAlert sent', [
            'student_id'    => $this->student->id,
            'guardian_email'=> $guardianEmail,
            'alert_type'    => $this->alertType,
        ]);
    }

    /**
     * Calculate exponential back-off delays between retries.
     *
     * @return array<int, int>  seconds to wait before each retry
     */
    public function backoff(): array
    {
        return [60, 120, 240];
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('NotifyGuardianJob permanently failed', [
            'student_id' => $this->student->id,
            'alert_type' => $this->alertType,
            'error'      => $exception->getMessage(),
        ]);
    }
}
