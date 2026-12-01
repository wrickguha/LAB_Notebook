@props([
    'eyebrow' => null,
    'title' => null,
    'description' => null,
    'rows' => [],
])

<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin:20px 0;background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;">
  <tr>
    <td style="padding:18px 20px;">
      @if (!empty($eyebrow))
        <div style="font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace;font-size:11px;font-weight:700;letter-spacing:0.8px;text-transform:uppercase;color:#0d9488;margin-bottom:4px;">
          {{ $eyebrow }}
        </div>
      @endif

      @if (!empty($title))
        <div style="font-size:16px;font-weight:700;color:#0f172a;line-height:1.35;margin-bottom:6px;">
          {{ $title }}
        </div>
      @endif

      @if (!empty($description))
        <div style="font-size:13px;line-height:1.55;color:#475569;margin-bottom:{{ count($rows) > 0 ? '12px' : '0' }};">
          {{ $description }}
        </div>
      @endif

      @if (count($rows) > 0)
        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-top:1px solid #e2e8f0;margin-top:4px;">
          @foreach ($rows as $label => $value)
            @if ($value !== null && $value !== '')
              <tr>
                <td valign="top" style="padding:8px 12px 8px 0;font-size:12px;font-weight:600;color:#64748b;width:36%;border-bottom:1px solid #f1f5f9;">
                  {{ $label }}
                </td>
                <td valign="top" style="padding:8px 0;font-size:13px;font-weight:600;color:#0f172a;border-bottom:1px solid #f1f5f9;word-break:break-word;">
                  {{ $value }}
                </td>
              </tr>
            @endif
          @endforeach
        </table>
      @endif
    </td>
  </tr>
</table>
