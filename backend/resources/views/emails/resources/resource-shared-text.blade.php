@extends('emails.layouts.master-text')

@section('content')
Laboratory Resource Shared With You

Hello {{ $user_name }},

You are receiving this notification because {{ $owner_name }} shared a laboratory resource with you on Inveniqlab.

RESOURCE DETAILS
- Title: {{ $resource_title }}
- Category: {{ $resource_category }}
- Owner: {{ $owner_name }}
- Access Permission: {{ $permission_level }}
- Shared Date: {{ $shared_date }}

Open Resource Sharing Hub: {{ $resource_url }}
@endsection
