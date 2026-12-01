<?php

namespace App\Events;

use App\Models\NotebookEntry;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotebookEntrySigned
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public NotebookEntry $entry,
        public User $signer,
        public ?Project $project = null
    ) {}
}
