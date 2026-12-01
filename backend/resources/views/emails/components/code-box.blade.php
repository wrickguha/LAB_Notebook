@props([
    'code',
    'label' => 'Verification Code',
    'expiresText' => 'This code expires in 60 minutes.',
])

<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin:20px 0;background-color:#f1f5f9;border:1px dashed #cbd5e1;border-radius:10px;">
  <tr>
    <td align="center" style="padding:18px 20px;">
      <div style="font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace;font-size:11px;font-weight:700;letter-spacing:0.8px;text-transform:uppercase;color:#475569;margin-bottom:8px;">
        {{ $label }}
      </div>
      <div style="font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace;font-size:28px;font-weight:800;letter-spacing:6px;color:#0d9488;line-height:1.2;">
        {{ $code }}
      </div>
      @if (!empty($expiresText))
        <div style="font-size:12px;color:#64748b;margin-top:8px;">
          {{ $expiresText }}
        </div>
      @endif
    </td>
  </tr>
</table>
