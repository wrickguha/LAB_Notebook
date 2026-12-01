@extends('emails.layouts.master-text')

@section('content')
Lab Notebook Entry Digitally Signed

Hello {{ $recipient->name }},

You are receiving this notification because {{ $signer->name }} digitally signed and locked a lab notebook entry on Inveniqlab. Locked entries cannot be modified or deleted.

SIGNED RECORD
- Title: {{ $entry->title }}
- Signed By: {{ $signer->name }}
- Signed At: {{ $entry->signed_at?->toDayDateTimeString() ?? now()->toDayDateTimeString() }}
@if($project)- Project: {{ $project->name }}
@endif
@if(!empty($entry->signature_hash))- SHA-256 Fingerprint: {{ substr($entry->signature_hash, 0, 16) }}...
@endif

View signed entry: {{ $notebookUrl }}
@endsection
