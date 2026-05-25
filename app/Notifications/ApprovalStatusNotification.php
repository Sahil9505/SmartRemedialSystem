<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ApprovalStatusNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public string $status,
        public ?string $message = null
    ) {
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        $statusText = match ($this->status) {
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'info_requested' => 'More Information Requested',
            default => 'Updated',
        };

        return [
            'type' => 'approval_status',
            'title' => 'Account Status: ' . $statusText,
            'message' => $this->message ?? 'Your application status has been updated to ' . $this->status . '.',
            'route_url' => $this->status === 'approved' ? route('login') : '#',
            'status' => $this->status,
        ];
    }
}
