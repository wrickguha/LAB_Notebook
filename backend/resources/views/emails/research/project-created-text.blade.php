@extends('emails.layouts.master-text')

@section('content')
Research Project Initialized

Hello {{ $owner->name }},

You are receiving this confirmation because a new research project has been created in your Inveniqlab workspace.

PROJECT DETAILS
- Name: {{ $project->name }}
- Code: {{ $project->code }}
- Status: {{ $project->status ?: 'Active' }}
@if(!empty($project->research_area))- Research Area: {{ $project->research_area }}
@endif
@if($project->start_date)- Start Date: {{ $project->start_date->format('M d, Y') }}
@endif
@if($project->end_date)- Expected Completion: {{ $project->end_date->format('M d, Y') }}
@endif
@if(!empty($project->description))- Summary: {{ \Illuminate\Support\Str::limit($project->description, 180) }}
@endif

Open research project: {{ $projectUrl }}
@endsection
