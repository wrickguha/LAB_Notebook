<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailDispatchService
{
    /**
     * Dispatch an email safely after commit with optional duplicate suppression.
     */
    public static function send(
        ?string $recipientEmail,
        Mailable $mailable,
        ?string $dedupKey = null,
        int $dedupSeconds = 60
    ): bool {
        $normalizedEmail = is_string($recipientEmail) ? strtolower(trim($recipientEmail)) : '';

        if ($normalizedEmail === '' || !filter_var($normalizedEmail, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        if ($dedupKey !== null && $dedupKey !== '') {
            $cacheKey = 'email_dedup:' . sha1($dedupKey . '|' . $normalizedEmail);
            if (!Cache::add($cacheKey, true, max(1, $dedupSeconds))) {
                return false;
            }
        }

        if ($mailable instanceof ShouldQueue && method_exists($mailable, 'afterCommit')) {
            $mailable->afterCommit();
        }

        DB::afterCommit(function () use ($normalizedEmail, $mailable) {
            try {
                Mail::to($normalizedEmail)->send($mailable);
            } catch (\Throwable $e) {
                Log::warning('Email dispatch failed gracefully', [
                    'mailable' => $mailable::class,
                    'recipient' => $normalizedEmail,
                    'error' => $e->getMessage(),
                ]);
            }
        });

        return true;
    }

    /**
     * Dispatch emails to a collection of unique users.
     *
     * @param iterable<User> $users
     */
    public static function sendMany(
        iterable $users,
        callable $mailableFactory,
        ?callable $dedupKeyFactory = null,
        int $dedupSeconds = 60
    ): void {
        $seenEmails = [];

        foreach ($users as $user) {
            if (!$user instanceof User) {
                continue;
            }

            $email = strtolower(trim((string) $user->email));
            if ($email === '' || isset($seenEmails[$email])) {
                continue;
            }

            $seenEmails[$email] = true;
            $dedupKey = $dedupKeyFactory ? $dedupKeyFactory($user) : null;

            self::send($email, $mailableFactory($user), $dedupKey, $dedupSeconds);
        }
    }
}
