@extends('emails.layouts.master')

@section('content')
  <h2 style="margin:0 0 14px 0;font-size:20px;font-weight:800;color:#0f172a;line-height:1.3;">
    Research Project Access Granted
  </h2>

  <p style="margin:0 0 14px 0;">
    Hello {{ $recipient->name }},
  </p>

  <p style="margin:0 0 14px 0;">
    You are receiving this notification because <strong>{{ $inviter->name }}</strong> added you as a collaborator
    with <strong>{{ $levelName }}</strong> permissions on the following Inveniqlab research project:
  </p>

  <x-email::info-card
    :eyebrow="$project->code"
    :title="$project->name"
    :description="$project->description ? \Illuminate\Support\Str::limit($project->description, 180) : null"
    :rows="[
      'Assigned Role' => $levelName,
      'Granted By' => $inviter->name,
      'Project Status' => $project->status ?: 'Active',
    ]"
  />

  <x-email::button
    :url="$projectUrl"
    label="Open Research Project"
  />
@endsection
