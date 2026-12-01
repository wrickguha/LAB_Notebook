@extends('emails.layouts.master')

@section('content')
  <h2 style="margin:0 0 14px 0;font-size:20px;font-weight:800;color:#0f172a;line-height:1.3;">
    Lab Notebook Entry Digitally Signed
  </h2>

  <p style="margin:0 0 14px 0;">
    Hello {{ $recipient->name }},
  </p>

  <p style="margin:0 0 14px 0;">
    You are receiving this notification because <strong>{{ $signer->name }}</strong> digitally signed and locked a
    lab notebook entry on Inveniqlab. Locked entries cannot be modified or deleted.
  </p>

  <x-email::info-card
    eyebrow="Signed Record"
    :title="$entry->title"
    :rows="[
      'Signed By' => $signer->name,
      'Signed At' => $entry->signed_at?->toDayDateTimeString() ?? now()->toDayDateTimeString(),
      'Project' => $project?->name,
      'SHA-256 Fingerprint' => $entry->signature_hash ? substr($entry->signature_hash, 0, 16) . '...' : null,
    ]"
  />

  <x-email::alert-box
    type="success"
    title="Integrity Verification Active"
    message="The notebook entry content is locked and verified against its recorded SHA-256 fingerprint."
  />

  <x-email::button
    :url="$notebookUrl"
    label="View Signed Entry"
  />
@endsection
