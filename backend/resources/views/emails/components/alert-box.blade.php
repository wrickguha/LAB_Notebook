@props([
    'type' => 'info',
    'title' => null,
    'message' => null,
])

@php
  $styles = match ($type) {
      'success' => ['bg' => '#f0fdf4', 'border' => '#16a34a', 'title' => '#14532d', 'text' => '#166534'],
      'warning' => ['bg' => '#fffbeb', 'border' => '#d97706', 'title' => '#78350f', 'text' => '#92400e'],
      'security' => ['bg' => '#fef2f2', 'border' => '#dc2626', 'title' => '#7f1d1d', 'text' => '#991b1b'],
      default => ['bg' => '#f0fdfa', 'border' => '#0d9488', 'title' => '#115e59', 'text' => '#134e4a'],
  };
@endphp

<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin:18px 0;background-color:{{ $styles['bg'] }};border:1px solid #e2e8f0;border-left:4px solid {{ $styles['border'] }};border-radius:8px;">
  <tr>
    <td style="padding:14px 16px;">
      @if (!empty($title))
        <div style="font-size:13px;font-weight:700;color:{{ $styles['title'] }};margin-bottom:4px;">
          {{ $title }}
        </div>
      @endif
      @if (!empty($message))
        <div style="font-size:13px;line-height:1.55;color:{{ $styles['text'] }};">
          {{ $message }}
        </div>
      @else
        <div style="font-size:13px;line-height:1.55;color:{{ $styles['text'] }};">
          {{ $slot }}
        </div>
      @endif
    </td>
  </tr>
</table>
