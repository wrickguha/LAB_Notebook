<?php

namespace App\Listeners;

use App\Events\ProjectShared;
use App\Mail\ProjectAccessGrantedMail;
use App\Services\EmailDispatchService;
use App\Services\NotificationService;

class SendProjectSharedNotification
{
    public function handle(ProjectShared $event): void
    {
        NotificationService::send(
            $event->recipient->id,
            'Project Access Granted',
            "{$event->inviter->name} granted you {$event->levelName} permissions on project \"{$event->project->name}\".",
            'project',
            $event->project->id,
            'project'
        );

        $projectUrl = rtrim((string) config('app.url'), '/') . '/dashboard';

        EmailDispatchService::send(
            $event->recipient->email,
            new ProjectAccessGrantedMail(
                $event->recipient,
                $event->inviter,
                $event->project,
                $event->levelName,
                $projectUrl
            ),
            "project_shared:{$event->project->id}:{$event->recipient->id}:{$event->accessLevel}",
            60
        );
    }
}
