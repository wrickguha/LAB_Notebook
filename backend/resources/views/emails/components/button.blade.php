@props([
    'url',
    'label',
    'secondaryUrl' => null,
    'secondaryLabel' => null,
])

<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin:24px 0 18px 0;">
  <tr>
    <td align="center">
      <!--[if mso]>
      <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="{{ $url }}" style="height:44px;v-text-anchor:middle;width:240px;" arcsize="18%" strokecolor="#0d9488" fillcolor="#0d9488">
        <w:anchorlock/>
        <center style="color:#ffffff;font-family:sans-serif;font-size:14px;font-weight:bold;">{{ $label }}</center>
      </v:roundrect>
      <![endif]-->
      <!--[if !mso]><!-->
      <a href="{{ $url }}" class="mobile-full-btn" style="display:inline-block;background-color:#0d9488;border:1px solid #0d9488;border-radius:8px;color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:14px;font-weight:700;line-height:44px;padding:0 26px;text-align:center;text-decoration:none;">
        {{ $label }}
      </a>
      <!--<![endif]-->
    </td>
  </tr>
  @if (!empty($secondaryUrl) && !empty($secondaryLabel))
    <tr>
      <td align="center" style="padding-top:12px;font-size:13px;color:#64748b;">
        <a href="{{ $secondaryUrl }}" style="color:#0d9488;font-weight:600;text-decoration:underline;">{{ $secondaryLabel }}</a>
      </td>
    </tr>
  @endif
  <tr>
    <td align="center" style="padding-top:12px;font-size:12px;line-height:1.5;color:#64748b;word-break:break-all;">
      If the button does not work, copy and paste this link into your browser:<br />
      <a href="{{ $url }}" style="color:#0f766e;text-decoration:underline;">{{ $url }}</a>
    </td>
  </tr>
</table>
