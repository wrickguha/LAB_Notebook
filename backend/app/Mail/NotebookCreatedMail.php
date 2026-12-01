<?php

namespace App\Mail;

use App\Models\NotebookEntry;
use App\Models\Project;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NotebookCreatedMail extends InveniqlabMailable implements ShouldQueue
{
    public function __construct(
        public User $recipient,
        public NotebookEntry $entry,
        public ?Project $project = null,
        public ?string $notebookUrl = null
    ) {
        $this->notebookUrl = $this->notebookUrl ?? rtrim((string) config('app.url'), '/') . '/dashboard';
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: $this->senderAddress(),
            subject: 'Inveniqlab — Lab Notebook Created: ' . $this->entry->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.notebooks.notebook-created',
            text: 'emails.notebooks.notebook-created-text',
            with: array_merge(
                $this->sharedData(
                    'Lab Notebook',
                    "New notebook entry \"{$this->entry->title}\" created.",
                    false
                ),
                [
                    'recipient' => $this->recipient,
                    'entry' => $this->entry,
                    'project' => $this->project,
                    'notebookUrl' => $this->notebookUrl,
                ]
            ),
        );
    }
}
