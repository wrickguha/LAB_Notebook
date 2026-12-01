@extends('emails.layouts.master')

@section('content')
  <h2 style="margin:0 0 14px 0;font-size:20px;font-weight:800;color:#0f172a;line-height:1.3;">
    Research Project Initialized
  </h2>

  <p style="margin:0 0 14px 0;">
    Hello {{ $owner->name }},
  </p>

  <p style="margin:0 0 14px 0;">
    You are receiving this confirmation because a new research project has been created in your Inveniqlab workspace.
  </p>

  <x-email::info-card
    :eyebrow="$project->code"
    :title="$project->name"
    :description="$project->description ? \Illuminate\Support\Str::limit($project->description, 180) : null"
    :rows="[
      'Status' => $project->status ?: 'Active',
      'Research Area' => $project->research_area ?: null,
      'Start Date' => $project->start_date?->format('M d, Y'),
      'Expected Completion' => $project->end_date?->format('M d, Y'),
    ]"
  />

  <x-email::button
    :url="$projectUrl"
    label="Open Research Project"
  />
@endsection
