@extends('emails.layouts.master')

@section('content')
  <h2 style="margin:0 0 14px 0;font-size:20px;font-weight:800;color:#0f172a;line-height:1.3;">
    New Lab Notebook Entry Created
  </h2>

  <p style="margin:0 0 14px 0;">
    Hello {{ $recipient->name }},
  </p>

  <p style="margin:0 0 14px 0;">
    You are receiving this confirmation because a new laboratory notebook entry was created in your Inveniqlab workspace.
  </p>

  <x-email::info-card
    eyebrow="Lab Notebook"
    :title="$entry->title"
    :rows="[
      'Author' => $entry->author ?: $recipient->name,
      'Status' => $entry->status ?: 'Draft',
      'Project' => $project?->name,
      'Entry Date' => $entry->date ?: now()->toDateString(),
    ]"
  />

  <x-email::button
    :url="$notebookUrl"
    label="Open Lab Notebook"
  />
@endsection
