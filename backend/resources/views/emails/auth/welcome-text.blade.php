@extends('emails.layouts.master-text')

@section('content')
Welcome to Inveniqlab, {{ $user->name }}!

You are receiving this email because a new Inveniqlab researcher account was registered with {{ $user->email }}. Your workspace is configured and ready for use.

ACCOUNT SUMMARY
- Researcher: {{ $user->name }}
- Role: {{ $user->role ?: 'Principal Investigator' }}
@if(!empty($user->institution))- Institution: {{ $user->institution }}
@endif
@if(!empty($user->lab))- Lab Division: {{ $user->lab }}
@endif

Open your dashboard: {{ $actionUrl }}

If you did not create this account, please contact us immediately at {{ $supportEmail }}.
@endsection
