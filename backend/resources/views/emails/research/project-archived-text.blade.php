@extends('emails.layouts.master-text')

@section('content')
Research Project Archived

Hello {{ $recipient->name }},

You are receiving this notification because {{ $actor->name }} updated the status of the following shared research project to Archived.

PROJECT DETAILS
- Name: {{ $project->name }}
- Code: {{ $project->code }}
- Status: Archived
- Archived By: {{ $actor->name }}
- Progress: {{ $project->progress }}%

Review archived project: {{ $projectUrl }}
@endsection
