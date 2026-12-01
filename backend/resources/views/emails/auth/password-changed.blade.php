@extends('emails.layouts.master')

@section('content')
  <h2 style="margin:0 0 14px 0;font-size:20px;font-weight:800;color:#0f172a;line-height:1.3;">
    Your Password Was Updated
  </h2>

  <p style="margin:0 0 14px 0;">
    Hello {{ $user->name }},
  </p>

  <p style="margin:0 0 14px 0;">
    You are receiving this security confirmation because the password for your Inveniqlab account
    (<strong>{{ $user->email }}</strong>) was successfully changed.
  </p>

  <x-email::info-card
    eyebrow="Security Event"
    title="Password Change Confirmed"
    :rows="[
      'Account' => $user->email,
      'Completed At' => $changedAt,
      'IP Address' => $ipAddress ?: 'Unavailable',
    ]"
  />

  <x-email::button
    :url="$actionUrl"
    label="Sign In to Inveniqlab"
  />

  <x-email::alert-box
    type="security"
    title="Did not make this change?"
    :message="'If you did not update your password, please reset your credentials immediately and notify our team at ' . $supportEmail . '.'"
  />
@endsection
