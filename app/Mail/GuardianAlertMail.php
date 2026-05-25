<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email sent to a student's guardian when the student is flagged as a slow learner
 * or assigned a new remedial support task.
 *
 * Usage:
 *   Mail::to($guardianEmail)->queue(new GuardianAlertMail(...));
 */
class GuardianAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string  $guardianName,
        public readonly string  $studentName,
        public readonly string  $alertType,        // 'slow_learner' | 'remedial_task'
        public readonly float   $overallScore,
        public readonly string  $riskLevel,        // 'Critical' | 'Watchlist' | 'Stable'
        public readonly array   $weakSubjects,     // [['subject' => '...', 'average' => 45.0], ...]
        public readonly ?string $taskTitle  = null, // set for remedial_task alerts
        public readonly ?string $taskDetails = null,
        public readonly ?string $dueDate    = null,
        public readonly string  $schoolName = 'Your School',
    ) {}

    public function envelope(): Envelope
    {
        $subject = match ($this->alertType) {
            'slow_learner'  => "Academic alert for {$this->studentName} — action recommended",
            'remedial_task' => "Remedial support assigned to {$this->studentName}",
            default         => "Academic update for {$this->studentName}",
        };

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.guardian-alert',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
