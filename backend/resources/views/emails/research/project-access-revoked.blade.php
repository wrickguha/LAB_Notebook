@extends('emails.layouts.master')

@section('content')
  <h2 style="margin:0 0 14px 0;font-size:20px;font-weight:800;color:#0f172a;line-height:1.3;">
    Research Project Access Removed
  </h2>

  <p style="margin:0 0 14px 0;">
    Hello {{ $recipient->name }},
  </p>

  <p style="margin:0 0 14px 0;">
    You are receiving this notice because your collaborator access to the research project below was removed
    by <strong>{{ $actor->name }}</strong>.
  </p>

  <x-email::info-card
    :eyebrow="$project->code"
    :title="$project->name"
    :rows="[
      'Updated By' => $actor->name,
      'Access Status' => 'Removed',
    ]"
  />

  <x-email::alert-box
    type="info"
    title="Need access restored?"
    message="If you believe your collaborator access was removed in error, please contact the project owner or administrator directly."
  />

  <x-email::button
    :url="$dashboardUrl"
    label="Go to Your Dashboard"
  />
@endsection
