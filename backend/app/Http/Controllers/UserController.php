<?php

namespace App\Http\Controllers;

use App\Mail\SecurityAlertMail;
use App\Models\User;
use App\Services\EmailDispatchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function updateCurrentUser(Request $request)
    {
        $user = Auth::user();

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $validated = $request->validate([
            'name'             => ['sometimes', 'string', 'max:255'],
            'role'             => ['sometimes', 'nullable', 'string', 'max:255'],
            'email'            => ['sometimes', 'email', 'unique:users,email,' . $user->id],
            'institution'      => ['sometimes', 'nullable', 'string', 'max:255'],
            'lab'              => ['sometimes', 'nullable', 'string', 'max:255'],
            'avatar'           => ['sometimes', 'nullable', 'string'],
            'theme_preference' => ['sometimes', 'in:light,dark'],
        ]);

        $previousEmail = $user->email;

        if (isset($validated['email'])) {
            $validated['email'] = strtolower(trim($validated['email']));
        }

        $user->fill($validated);
        $user->save();

        if (isset($validated['email']) && $validated['email'] !== strtolower((string) $previousEmail)) {
            EmailDispatchService::send(
                $previousEmail,
                new SecurityAlertMail(
                    $user,
                    'Account Email Address Updated',
                    'You are receiving this security notice because the primary email address on your Inveniqlab account was changed.',
                    'Email Change Details',
                    [
                        'Previous Email' => $previousEmail,
                        'Updated Email' => $user->email,
                        'Updated At' => now()->toDayDateTimeString(),
                        'IP Address' => $request->ip() ?: 'Unavailable',
                    ]
                ),
                "email_changed:{$user->id}:" . sha1($previousEmail . '->' . $user->email),
                300
            );
        }

        return response()->json([
            'id'               => $user->id,
            'name'             => $user->name,
            'role'             => $user->role ?? 'Principal Investigator',
            'email'            => $user->email,
            'institution'      => $user->institution ?? '',
            'lab'              => $user->lab ?? '',
            'avatar'           => $user->avatar ?? null,
            'theme_preference' => $user->theme_preference ?? 'light',
        ]);
    }
}
