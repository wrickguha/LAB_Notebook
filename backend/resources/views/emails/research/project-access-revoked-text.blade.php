@extends('emails.layouts.master-text')

@section('content')
Research Project Access Removed

Hello {{ $recipient->name }},

You are receiving this notice because your collaborator access to the research project below was removed by {{ $actor->name }}.

PROJECT DETAILS
- Name: {{ $project->name }}
- Code: {{ $project->code }}
- Updated By: {{ $actor->name }}
- Access Status: Removed

If you believe your access was removed in error, please contact the project owner directly.

Go to your dashboard: {{ $dashboardUrl }}
@endsection
