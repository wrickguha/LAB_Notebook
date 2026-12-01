<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PasswordResetMail extends InveniqlabMailable
{
    public function __construct(
        public User $user,
        public string $resetCode,
        public string $resetUrl
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: $this->senderAddress(),
            subject: 'Inveniqlab — Password Reset Verification Code',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.auth.password-reset',
            text: 'emails.auth.password-reset-text',
            with: array_merge(
                $this->sharedData(
                    'Security Verification',
                    'Use your one-time verification code to reset your Inveniqlab password.',
                    false
                ),
                [
                    'user' => $this->user,
                    'resetCode' => $this->resetCode,
                    'resetUrl' => $this->resetUrl,
                ]
            ),
        );
    }
}
