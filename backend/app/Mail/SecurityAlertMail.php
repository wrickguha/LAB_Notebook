<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class SecurityAlertMail extends InveniqlabMailable
{
    public function __construct(
        public User $user,
        public string $headline,
        public string $summary,
        public string $eventTitle,
        public array $details = [],
        public ?string $actionUrl = null
    ) {
        $this->actionUrl = $this->actionUrl ?? rtrim((string) config('app.url'), '/') . '/dashboard';
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: $this->senderAddress(),
            subject: 'Inveniqlab Security Alert — ' . $this->headline,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.auth.security-alert',
            text: 'emails.auth.security-alert-text',
            with: array_merge(
                $this->sharedData(
                    'Account Security',
                    $this->summary,
                    false
                ),
                [
                    'user' => $this->user,
                    'headline' => $this->headline,
                    'summary' => $this->summary,
                    'eventTitle' => $this->eventTitle,
                    'details' => $this->details,
                    'actionUrl' => $this->actionUrl,
                ]
            ),
        );
    }
}
