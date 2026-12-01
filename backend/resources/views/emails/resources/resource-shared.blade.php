@extends('emails.layouts.master')

@section('content')
  <h2 style="margin:0 0 14px 0;font-size:20px;font-weight:800;color:#0f172a;line-height:1.3;">
    Laboratory Resource Shared With You
  </h2>

  <p style="margin:0 0 14px 0;">
    Hello {{ $user_name }},
  </p>

  <p style="margin:0 0 14px 0;">
    You are receiving this notification because <strong>{{ $owner_name }}</strong> shared a laboratory resource
    with you on Inveniqlab.
  </p>

  <x-email::info-card
    :eyebrow="$resource_category"
    :title="$resource_title"
    :rows="[
      'Owner' => $owner_name,
      'Access Permission' => $permission_level,
      'Shared Date' => $shared_date,
    ]"
  />

  <x-email::button
    :url="$resource_url"
    label="Open Resource Sharing Hub"
  />
@endsection
