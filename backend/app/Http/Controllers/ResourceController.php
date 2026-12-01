<?php

namespace App\Http\Controllers;

use App\Mail\ResourceSharedMail;
use App\Models\SharedResource;
use App\Models\User;
use App\Services\EmailDispatchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResourceController extends Controller
{
    public function index()
    {
        return response()->json(
            SharedResource::where('user_id', Auth::id())
                ->orderByDesc('updated_at')
                ->get()
                ->map(fn ($resource) => $this->serializeResource($resource))
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'type' => ['nullable', 'string'],
            'permission' => ['nullable', 'string'],
            'sharedWith' => ['nullable', 'array'],
        ]);

        $resource = SharedResource::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'type' => $validated['type'] ?? 'Folder',
            'owner' => Auth::user()->name,
            'shared_with' => $validated['sharedWith'] ?? [],
            'last_modified' => now()->toDateString(),
        ]);

        foreach ($resource->shared_with ?? [] as $entry) {
            $this->notifySharedEntry($resource, (string) $entry);
        }

        return response()->json($this->serializeResource($resource));
    }

    public function updatePermission(Request $request, SharedResource $resource)
    {
        if ($resource->user_id !== Auth::id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'targetUser' => ['required', 'string'],
            'newLevel' => ['required', 'string'],
        ]);

        $existing = $resource->shared_with ?? [];
        $updated = [];
        $matched = false;

        foreach ($existing as $entry) {
            $name = explode(' (', $entry)[0];
            if ($name === $validated['targetUser']) {
                $newEntry = $validated['targetUser'] . ' (' . $validated['newLevel'] . ')';
                $updated[] = $newEntry;
                $matched = true;
            } else {
                $updated[] = $entry;
            }
        }

        if (!$matched) {
            $updated[] = $validated['targetUser'] . ' (' . $validated['newLevel'] . ')';
        }

        $resource->shared_with = $updated;
        $resource->last_modified = now()->toDateString();
        $resource->save();

        $this->notifySharedEntry($resource, $validated['targetUser'] . ' (' . $validated['newLevel'] . ')');

        return response()->json($this->serializeResource($resource));
    }

    protected function notifySharedEntry(SharedResource $resource, string $entry): void
    {
        $parts = explode(' (', $entry, 2);
        $targetIdentifier = trim($parts[0]);
        $permissionLevel = isset($parts[1]) ? rtrim(trim($parts[1]), ')') : 'Viewer';

        if (!filter_var($targetIdentifier, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        $recipient = User::where('email', strtolower($targetIdentifier))->first();
        if (!$recipient || $recipient->id === Auth::id()) {
            return;
        }

        EmailDispatchService::send(
            $recipient->email,
            new ResourceSharedMail(
                $recipient->name,
                $resource->name,
                $resource->type ?: 'Resource',
                Auth::user()?->name ?? ($resource->owner ?: 'Researcher'),
                $permissionLevel ?: 'Viewer',
                $resource->last_modified ?: now()->toDateString(),
                rtrim((string) config('app.url'), '/') . '/dashboard'
            ),
            "resource_shared:{$resource->id}:{$recipient->id}:{$permissionLevel}",
            60
        );
    }

    protected function serializeResource(object $resource): array
    {
        return [
            'id' => (string) $resource->id,
            'name' => $resource->name,
            'type' => $resource->type,
            'owner' => $resource->owner,
            'sharedWith' => $resource->shared_with ?? [],
            'lastModified' => $resource->last_modified,
        ];
    }
}
