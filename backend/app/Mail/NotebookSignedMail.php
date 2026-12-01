<?php

namespace App\Mail;

use App\Models\NotebookEntry;
use App\Models\Project;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NotebookSignedMail extends InveniqlabMailable implements ShouldQueue
{
    public function __construct(
        public User $recipient,
        public User $signer,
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
            subject: 'Inveniqlab — Notebook Entry Signed: ' . $this->entry->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.notebooks.notebook-signed',
            text: 'emails.notebooks.notebook-signed-text',
            with: array_merge(
                $this->sharedData(
                    'Lab Notebook',
                    "\"{$this->entry->title}\" was digitally signed and locked by {$this->signer->name}.",
                    false
                ),
                [
                    'recipient' => $this->recipient,
                    'signer' => $this->signer,
                    'entry' => $this->entry,
                    'project' => $this->project,
                    'notebookUrl' => $this->notebookUrl,
                ]
            ),
        );
    }
}
