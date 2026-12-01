@extends('emails.layouts.master')

@section('content')
  <h2 style="margin:0 0 14px 0;font-size:20px;font-weight:800;color:#0f172a;line-height:1.3;">
    {{ $headline }}
  </h2>

  <p style="margin:0 0 14px 0;">
    Hello {{ $user->name }},
  </p>

  <p style="margin:0 0 14px 0;">
    {{ $summary }}
  </p>

  <x-email::info-card
    eyebrow="Account Security Notice"
    :title="$eventTitle"
    :rows="$details"
  />

  <x-email::button
    :url="$actionUrl"
    label="Review Account Settings"
  />

  <x-email::alert-box
    type="security"
    title="Security Recommendation"
    :message="'If you do not recognize this account update, please change your password right away and contact ' . $supportEmail . '.'"
  />
@endsection
