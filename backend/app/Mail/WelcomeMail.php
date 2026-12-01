<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class WelcomeMail extends InveniqlabMailable implements ShouldQueue
{
    public function __construct(public User $user, public ?string $actionUrl = null)
    {
        $this->actionUrl = $this->actionUrl ?? rtrim((string) config('app.url'), '/') . '/dashboard';
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: $this->senderAddress(),
            subject: 'Welcome to Inveniqlab — Your Research Workspace is Ready',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.auth.welcome',
            text: 'emails.auth.welcome-text',
            with: array_merge(
                $this->sharedData(
                    'Account Onboarding',
                    'Your Inveniqlab researcher workspace is configured and ready.',
                    false
                ),
                [
                    'user' => $this->user,
                    'actionUrl' => $this->actionUrl,
                ]
            ),
        );
    }
}
