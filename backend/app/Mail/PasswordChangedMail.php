<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PasswordChangedMail extends InveniqlabMailable
{
    public function __construct(
        public User $user,
        public string $changedAt,
        public ?string $ipAddress = null,
        public ?string $actionUrl = null
    ) {
        $this->actionUrl = $this->actionUrl ?? rtrim((string) config('app.url'), '/') . '/auth';
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: $this->senderAddress(),
            subject: 'Inveniqlab Security Notice — Password Updated',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.auth.password-changed',
            text: 'emails.auth.password-changed-text',
            with: array_merge(
                $this->sharedData(
                    'Account Security',
                    'Your Inveniqlab account password was recently updated.',
                    false
                ),
                [
                    'user' => $this->user,
                    'changedAt' => $this->changedAt,
                    'ipAddress' => $this->ipAddress,
                    'actionUrl' => $this->actionUrl,
                ]
            ),
        );
    }
}
