<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PerformanceWarningNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $studentName,
        public string $subjectName,
        public float $score,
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
            'type' => 'performance-warning',
            'title' => 'Performance warning',
            'message' => sprintf('%s scored %s%% in %s.', $this->studentName, number_format($this->score, 1), $this->subjectName),
            'route_url' => $this->routeUrl,
            'student_name' => $this->studentName,
            'subject_name' => $this->subjectName,
            'score' => $this->score,
        ];
    }
}
