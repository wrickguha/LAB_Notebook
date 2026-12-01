<?php

namespace App\Mail;

use App\Models\Project;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ProjectAccessRevokedMail extends InveniqlabMailable implements ShouldQueue
{
    public function __construct(
        public User $recipient,
        public User $actor,
        public Project $project,
        public ?string $dashboardUrl = null
    ) {
        $this->dashboardUrl = $this->dashboardUrl ?? rtrim((string) config('app.url'), '/') . '/dashboard';
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: $this->senderAddress(),
            subject: 'Inveniqlab — Project Access Removed: ' . $this->project->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.research.project-access-revoked',
            text: 'emails.research.project-access-revoked-text',
            with: array_merge(
                $this->sharedData(
                    'Research Collaboration',
                    "Your access to {$this->project->name} was removed.",
                    false
                ),
                [
                    'recipient' => $this->recipient,
                    'actor' => $this->actor,
                    'project' => $this->project,
                    'dashboardUrl' => $this->dashboardUrl,
                ]
            ),
        );
    }
}
