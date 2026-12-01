@extends('emails.layouts.master-text')

@section('content')
Research Project Updated

Hello {{ $recipient->name }},

You are receiving this notification because {{ $actor->name }} posted an update to a research project you collaborate on.

PROJECT DETAILS
- Name: {{ $project->name }}
- Code: {{ $project->code }}
- Updated By: {{ $actor->name }}
- Current Status: {{ $project->status ?: 'Active' }}
- Progress: {{ $project->progress }}%
@if(!empty($summary))- Summary: {{ $summary }}
@endif

View project updates: {{ $projectUrl }}
@endsection
