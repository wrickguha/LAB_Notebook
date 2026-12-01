<?php

namespace App\Listeners;

use App\Events\NotebookEntrySigned;
use App\Mail\NotebookSignedMail;
use App\Services\EmailDispatchService;

class SendNotebookSignedNotification
{
    public function handle(NotebookEntrySigned $event): void
    {
        $notebookUrl = rtrim((string) config('app.url'), '/') . '/dashboard';
        $recipients = collect([$event->signer]);

        if ($event->project) {
            $event->project->loadMissing(['user', 'accessList.user']);
            if ($event->project->user) {
                $recipients->push($event->project->user);
            }
            foreach ($event->project->accessList as $access) {
                if ($access->user) {
                    $recipients->push($access->user);
                }
            }
        }

        EmailDispatchService::sendMany(
            $recipients,
            fn ($recipient) => new NotebookSignedMail(
                $recipient,
                $event->signer,
                $event->entry,
                $event->project,
                $notebookUrl
            ),
            fn ($recipient) => "notebook_signed:{$event->entry->id}:{$recipient->id}",
            300
        );
    }
}
