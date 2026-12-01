<?php

namespace App\Mail;

use App\Models\Project;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ProjectCreatedMail extends InveniqlabMailable implements ShouldQueue
{
    public function __construct(
        public User $owner,
        public Project $project,
        public ?string $projectUrl = null
    ) {
        $this->projectUrl = $this->projectUrl ?? rtrim((string) config('app.url'), '/') . '/dashboard';
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: $this->senderAddress(),
            subject: "Inveniqlab — Research Project Created: {$this->project->name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.research.project-created',
            text: 'emails.research.project-created-text',
            with: array_merge(
                $this->sharedData(
                    'Research Projects',
                    "Project {$this->project->code} has been initialized in your workspace.",
                    false
                ),
                [
                    'owner' => $this->owner,
                    'project' => $this->project,
                    'projectUrl' => $this->projectUrl,
                ]
            ),
        );
    }
}
