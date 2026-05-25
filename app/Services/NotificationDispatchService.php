<?php

namespace App\Services;

use App\Models\RemedialSupport;
use App\Models\Subject;
use App\Models\User;
use App\Notifications\LowAttendanceAlertNotification;
use App\Notifications\PerformanceWarningNotification;
use App\Notifications\RemedialTaskReminderNotification;
use App\Notifications\ApprovalStatusNotification;
use App\Mail\OtpVerificationMail;
use App\Mail\ApprovalNotificationMail;
use Illuminate\Support\Facades\Mail;

class NotificationDispatchService
{
    public function alertLowAttendance(User $student, Subject $subject, float $attendanceScore, ?User $creator = null): void
    {
        $notification = new LowAttendanceAlertNotification(
            studentName: $student->name,
            subjectName: $subject->name,
            attendanceScore: round($attendanceScore, 1),
            routeUrl: route('remedial-supports.index')
        );

        $student->notify($notification);

        if ($creator && $creator->id !== $student->id) {
            $creator->notify($notification);
        }
    }

    public function warnLowPerformance(User $student, Subject $subject, float $score, ?User $creator = null): void
    {
        $notification = new PerformanceWarningNotification(
            studentName: $student->name,
            subjectName: $subject->name,
            score: round($score, 1),
            routeUrl: route('teacher.slow-learners')
        );

        $student->notify($notification);

        if ($creator && $creator->id !== $student->id) {
            $creator->notify($notification);
        }
    }

    public function remindRemedialTask(RemedialSupport $support): void
    {
        $support->loadMissing(['student', 'subject']);

        $notification = new RemedialTaskReminderNotification(
            studentName: $support->student?->name ?? 'Student',
            subjectName: $support->subject?->name ?? 'Subject',
            taskTitle: $support->task_title,
            progressPercent: (int) $support->progress_percent,
            routeUrl: route('remedial-supports.show', $support)
        );

        if ($support->student) {
            $support->student->notify($notification);
        }

        if ($support->creator && $support->creator->id !== $support->student_id) {
            $support->creator->notify($notification);
        }
    }

    /**
     * Dispatch OTP Verification email.
     */
    public function dispatchOtpVerification(string $email, string $otp): void
    {
        Mail::to($email)->queue(new OtpVerificationMail($otp));
    }

    /**
     * Dispatch Approval Decision email and database notification.
     */
    public function dispatchApprovalNotification(User $user, string $status, ?string $message = null): void
    {
        Mail::to($user->email)->queue(new ApprovalNotificationMail($user, $status, $message));

        // Create a database notification for the user to view in the notification center
        $user->notify(new ApprovalStatusNotification($status, $message));
    }
}
