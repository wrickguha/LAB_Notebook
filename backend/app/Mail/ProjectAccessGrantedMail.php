<?php

namespace App\Mail;

use App\Models\Project;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ProjectAccessGrantedMail extends InveniqlabMailable implements ShouldQueue
{
    public function __construct(
        public User $recipient,
        public User $inviter,
        public Project $project,
        public string $levelName,
        public ?string $projectUrl = null
    ) {
        $this->projectUrl = $this->projectUrl ?? rtrim((string) config('app.url'), '/') . '/dashboard';
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: $this->senderAddress(),
            subject: 'Inveniqlab — Project Access Granted: ' . $this->project->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.research.project-access-granted',
            text: 'emails.research.project-access-granted-text',
            with: array_merge(
                $this->sharedData(
                    'Research Collaboration',
                    "{$this->inviter->name} granted you {$this->levelName} access to {$this->project->name}.",
                    false
                ),
                [
                    'recipient' => $this->recipient,
                    'inviter' => $this->inviter,
                    'project' => $this->project,
                    'levelName' => $this->levelName,
                    'projectUrl' => $this->projectUrl,
                ]
            ),
        );
    }
}
