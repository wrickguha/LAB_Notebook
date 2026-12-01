@extends('emails.layouts.master-text')

@section('content')
Research Project Access Granted

Hello {{ $recipient->name }},

You are receiving this notification because {{ $inviter->name }} added you as a collaborator with {{ $levelName }} permissions on the following Inveniqlab research project:

PROJECT DETAILS
- Name: {{ $project->name }}
- Code: {{ $project->code }}
- Assigned Role: {{ $levelName }}
- Granted By: {{ $inviter->name }}
- Status: {{ $project->status ?: 'Active' }}

Open research project: {{ $projectUrl }}
@endsection
