<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RemedialTaskReminderNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $studentName,
        public string $subjectName,
        public string $taskTitle,
        public int $progressPercent,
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
            'type' => 'remedial-task-reminder',
            'title' => 'Remedial task reminder',
            'message' => sprintf('%s has an assigned task for %s: %s.', $this->studentName, $this->subjectName, $this->taskTitle),
            'route_url' => $this->routeUrl,
            'student_name' => $this->studentName,
            'subject_name' => $this->subjectName,
            'task_title' => $this->taskTitle,
            'progress_percent' => $this->progressPercent,
        ];
    }
}
