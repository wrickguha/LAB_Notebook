@extends('emails.layouts.master')

@section('content')
  <h2 style="margin:0 0 14px 0;font-size:20px;font-weight:800;color:#0f172a;line-height:1.3;">
    Welcome to Inveniqlab, {{ $user->name }}
  </h2>

  <p style="margin:0 0 14px 0;">
    You are receiving this email because a new Inveniqlab researcher account was registered with
    <strong>{{ $user->email }}</strong>. Your workspace is configured and ready for use.
  </p>

  <x-email::info-card
    eyebrow="Account Summary"
    title="Your Research Workspace"
    :rows="[
      'Researcher' => $user->name,
      'Role' => $user->role ?: 'Principal Investigator',
      'Institution' => $user->institution ?: null,
      'Lab Division' => $user->lab ?: null,
    ]"
  />

  <p style="margin:0 0 10px 0;font-weight:700;color:#0f172a;">
    What you can do right away:
  </p>
  <ul style="margin:0 0 18px 0;padding-left:20px;color:#334155;">
    <li style="margin-bottom:6px;">Initialize research projects, assign milestones, and collaborate with your lab team.</li>
    <li style="margin-bottom:6px;">Author structured lab notebook entries and seal completed records with SHA-256 signatures.</li>
    <li style="margin-bottom:6px;">Save project-scoped calculations from the scientific calculator suite.</li>
    <li>Track schedules, deadlines, and shared laboratory resources in one workspace.</li>
  </ul>

  <x-email::button
    :url="$actionUrl"
    label="Open Your Dashboard"
    :secondaryUrl="rtrim($appUrl ?? config('app.url'), '/') . '/auth'"
    secondaryLabel="Sign in with another account"
  />

  <p style="margin:18px 0 0 0;font-size:13px;color:#64748b;">
    If you did not create this account, please contact us immediately at
    <a href="mailto:{{ $supportEmail }}" style="color:#0d9488;text-decoration:underline;">{{ $supportEmail }}</a>.
  </p>
@endsection
