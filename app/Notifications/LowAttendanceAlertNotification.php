<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LowAttendanceAlertNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $studentName,
        public string $subjectName,
        public float $attendanceScore,
        public string $routeUrl,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'low-attendance-alert',
            'title' => 'Low attendance alert',
            'message' => sprintf('%s has low attendance in %s (%s%%).', $this->studentName, $this->subjectName, number_format($this->attendanceScore, 1)),
            'route_url' => $this->routeUrl,
            'student_name' => $this->studentName,
            'subject_name' => $this->subjectName,
            'score' => $this->attendanceScore,
        ];
    }
}
