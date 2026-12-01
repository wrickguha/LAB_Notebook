<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

abstract class InveniqlabMailable extends Mailable
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    /**
     * Resolve the global sender identity configured in mail.php / .env.
     */
    protected function senderAddress(): Address
    {
        return new Address(
            (string) config('mail.from.address', 'resources@inveniqlab.com'),
            (string) config('mail.from.name', 'Inveniqlab'),
        );
    }

    /**
     * Shared template variables injected into every HTML and plain-text email.
     */
    protected function sharedData(
        string $categoryLabel,
        string $preheader,
        bool $isOptionalNotification = false
    ): array {
        return [
            'appUrl' => (string) config('app.url'),
            'supportEmail' => (string) config('mail.from.address', 'resources@inveniqlab.com'),
            'logoUrl' => config('app.logo_url'),
            'categoryLabel' => $categoryLabel,
            'preheader' => $preheader,
            'isOptionalNotification' => $isOptionalNotification,
        ];
    }
}
