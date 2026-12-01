@extends('emails.layouts.master-text')

@section('content')
{{ $headline }}

Hello {{ $user->name }},

{{ $summary }}

{{ strtoupper($eventTitle) }}
@foreach($details as $label => $value)
@if($value !== null && $value !== '')
- {{ $label }}: {{ $value }}
@endif
@endforeach

Review account settings: {{ $actionUrl }}

If you do not recognize this account update, please change your password immediately and contact {{ $supportEmail }}.
@endsection
