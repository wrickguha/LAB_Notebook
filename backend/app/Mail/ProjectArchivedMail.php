<?php

namespace App\Mail;

use App\Models\Project;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ProjectArchivedMail extends InveniqlabMailable implements ShouldQueue
{
    public function __construct(
        public User $recipient,
        public User $actor,
        public Project $project,
        public ?string $projectUrl = null
    ) {
        $this->projectUrl = $this->projectUrl ?? rtrim((string) config('app.url'), '/') . '/dashboard';
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: $this->senderAddress(),
            subject: 'Inveniqlab — Project Archived: ' . $this->project->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.research.project-archived',
            text: 'emails.research.project-archived-text',
            with: array_merge(
                $this->sharedData(
                    'Research Projects',
                    "{$this->project->name} was marked as Archived.",
                    true
                ),
                [
                    'recipient' => $this->recipient,
                    'actor' => $this->actor,
                    'project' => $this->project,
                    'projectUrl' => $this->projectUrl,
                ]
            ),
        );
    }
}
