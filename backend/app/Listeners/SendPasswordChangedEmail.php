<?php

namespace App\Listeners;

use App\Events\PasswordResetCompleted;
use App\Mail\PasswordChangedMail;
use App\Services\EmailDispatchService;

class SendPasswordChangedEmail
{
    public function handle(PasswordResetCompleted $event): void
    {
        EmailDispatchService::send(
            $event->user->email,
            new PasswordChangedMail(
                $event->user,
                now()->toDayDateTimeString(),
                $event->ipAddress,
                rtrim((string) config('app.url'), '/') . '/auth'
            ),
            "password_changed:{$event->user->id}:" . now()->format('YmdHi'),
            60
        );
    }
}
