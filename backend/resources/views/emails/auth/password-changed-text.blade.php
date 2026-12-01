@extends('emails.layouts.master-text')

@section('content')
Your Password Was Updated

Hello {{ $user->name }},

You are receiving this security confirmation because the password for your Inveniqlab account ({{ $user->email }}) was successfully changed.

SECURITY EVENT
- Account: {{ $user->email }}
- Completed At: {{ $changedAt }}
- IP Address: {{ $ipAddress ?: 'Unavailable' }}

Sign in to Inveniqlab: {{ $actionUrl }}

If you did not make this change, please reset your credentials immediately and contact {{ $supportEmail }}.
@endsection
