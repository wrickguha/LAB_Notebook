@extends('emails.layouts.master')

@section('content')
  <h2 style="margin:0 0 14px 0;font-size:20px;font-weight:800;color:#0f172a;line-height:1.3;">
    Reset Your Password
  </h2>

  <p style="margin:0 0 14px 0;">
    Hello {{ $user->name }},
  </p>

  <p style="margin:0 0 14px 0;">
    You are receiving this email because a password reset was requested for your Inveniqlab account
    (<strong>{{ $user->email }}</strong>).
  </p>

  <x-email::code-box
    :code="$resetCode"
    label="One-Time Verification Code"
    expiresText="This verification code expires in 60 minutes."
  />

  <x-email::button
    :url="$resetUrl"
    label="Reset Password"
  />

  <x-email::alert-box
    type="warning"
    title="Did not request this reset?"
    message="If you did not request a password reset, you can safely ignore this email. Your password will remain unchanged and no unauthorized access has been granted."
  />
@endsection
