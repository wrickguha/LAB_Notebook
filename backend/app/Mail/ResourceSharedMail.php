<?php

namespace App\Mail;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ResourceSharedMail extends InveniqlabMailable implements ShouldQueue
{
    public function __construct(
        public string $userName,
        public string $resourceTitle,
        public string $resourceCategory,
        public string $ownerName,
        public string $permissionLevel,
        public string $sharedDate,
        public ?string $resourceUrl = null
    ) {
        $this->resourceUrl = $this->resourceUrl ?? rtrim((string) config('app.url'), '/') . '/dashboard';
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: $this->senderAddress(),
            subject: 'Inveniqlab — Resource Shared With You: ' . $this->resourceTitle,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.resources.resource-shared',
            text: 'emails.resources.resource-shared-text',
            with: array_merge(
                $this->sharedData(
                    'Resource Sharing',
                    "{$this->ownerName} shared {$this->resourceTitle} with you.",
                    true
                ),
                [
                    'user_name' => $this->userName,
                    'resource_title' => $this->resourceTitle,
                    'resource_category' => $this->resourceCategory,
                    'owner_name' => $this->ownerName,
                    'permission_level' => $this->permissionLevel,
                    'shared_date' => $this->sharedDate,
                    'resource_url' => $this->resourceUrl,
                ]
            ),
        );
    }
}
