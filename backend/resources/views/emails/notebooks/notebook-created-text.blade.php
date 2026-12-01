@extends('emails.layouts.master-text')

@section('content')
New Lab Notebook Entry Created

Hello {{ $recipient->name }},

You are receiving this confirmation because a new laboratory notebook entry was created in your Inveniqlab workspace.

NOTEBOOK ENTRY
- Title: {{ $entry->title }}
- Author: {{ $entry->author ?: $recipient->name }}
- Status: {{ $entry->status ?: 'Draft' }}
@if($project)- Project: {{ $project->name }}
@endif
- Entry Date: {{ $entry->date ?: now()->toDateString() }}

Open lab notebook: {{ $notebookUrl }}
@endsection
