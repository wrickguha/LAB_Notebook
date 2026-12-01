<?php

namespace App\Listeners;

use App\Events\ProjectAccessRevoked;
use App\Mail\ProjectAccessRevokedMail;
use App\Services\EmailDispatchService;
use App\Services\NotificationService;

class SendProjectAccessRevokedNotification
{
    public function handle(ProjectAccessRevoked $event): void
    {
        NotificationService::send(
            $event->recipient->id,
            'Project Access Revoked',
            "Your access to project \"{$event->project->name}\" was removed.",
            'project'
        );

        EmailDispatchService::send(
            $event->recipient->email,
            new ProjectAccessRevokedMail(
                $event->recipient,
                $event->actor,
                $event->project,
                rtrim((string) config('app.url'), '/') . '/dashboard'
            ),
            "project_revoked:{$event->project->id}:{$event->recipient->id}",
            60
        );
    }
}
