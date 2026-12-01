@extends('emails.layouts.master-text')

@section('content')
Reset Your Password

Hello {{ $user->name }},

You are receiving this email because a password reset was requested for your Inveniqlab account ({{ $user->email }}).

ONE-TIME VERIFICATION CODE: {{ $resetCode }}
This verification code expires in 60 minutes.

Reset your password: {{ $resetUrl }}

If you did not request a password reset, you can safely ignore this email. Your password will remain unchanged.
@endsection
