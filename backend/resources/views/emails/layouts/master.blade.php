<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="x-apple-disable-message-reformatting" />
  <meta name="color-scheme" content="light only" />
  <meta name="supported-color-schemes" content="light only" />
  <title>{{ $subject ?? 'Inveniqlab Notification' }}</title>
  <style type="text/css">
    body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
    table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
    img { -ms-interpolation-mode: bicubic; border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
    table { border-collapse: collapse !important; }
    body { height: 100% !important; margin: 0 !important; padding: 0 !important; width: 100% !important; background-color: #f8fafc; }
    a[x-apple-data-detectors] { color: inherit !important; text-decoration: none !important; font-size: inherit !important; font-family: inherit !important; font-weight: inherit !important; line-height: inherit !important; }
    @media only screen and (max-width: 620px) {
      .email-wrapper { padding: 16px 10px !important; }
      .email-container { width: 100% !important; border-radius: 12px !important; }
      .email-header { padding: 24px 20px !important; }
      .email-body { padding: 24px 20px !important; }
      .email-footer { padding: 20px !important; }
      .mobile-full-btn { width: 100% !important; display: block !important; text-align: center !important; box-sizing: border-box !important; }
    }
  </style>
</head>
<body style="margin:0;padding:0;background-color:#f8fafc;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1e293b;">
  @if (!empty($preheader))
    <div style="display:none;font-size:1px;line-height:1px;max-height:0px;max-width:0px;opacity:0;overflow:hidden;mso-hide:all;">
      {{ $preheader }}
    </div>
  @endif

  <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="background-color:#f8fafc;">
    <tr>
      <td align="center" class="email-wrapper" style="padding:36px 16px;">
        <!--[if mso]>
        <table role="presentation" align="center" border="0" cellspacing="0" cellpadding="0" width="600">
        <tr>
        <td align="center" valign="top" width="600">
        <![endif]-->
        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="email-container" style="max-width:600px;margin:0 auto;background-color:#ffffff;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden;">
          <!-- Header -->
          <tr>
            <td class="email-header" style="background-color:#0b1727;background-image:linear-gradient(135deg,#0b1727 0%,#115e59 100%);padding:26px 34px;border-bottom:3px solid #0d9488;">
              <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                <tr>
                  <td valign="middle" style="text-align:left;">
                    <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                      <tr>
                        <td valign="middle" style="padding-right:10px;">
                          @if (!empty($logoUrl))
                            <img src="{{ $logoUrl }}" alt="Inveniqlab" width="32" height="32" style="display:block;width:32px;height:32px;border-radius:8px;" />
                          @else
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                              <tr>
                                <td align="center" valign="middle" width="32" height="32" style="width:32px;height:32px;background-color:#0d9488;border-radius:8px;color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:17px;font-weight:800;line-height:32px;text-align:center;">
                                  I
                                </td>
                              </tr>
                            </table>
                          @endif
                        </td>
                        <td valign="middle">
                          <span style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:20px;font-weight:800;letter-spacing:-0.4px;color:#ffffff;line-height:1.2;">Inveniq<span style="color:#2dd4bf;">lab</span></span>
                          @if (!empty($categoryLabel))
                            <div style="font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace;font-size:10px;font-weight:700;letter-spacing:1.1px;text-transform:uppercase;color:#94a3b8;margin-top:3px;">
                              {{ $categoryLabel }}
                            </div>
                          @endif
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Main Body -->
          <tr>
            <td class="email-body" style="padding:32px 34px;background-color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:15px;line-height:1.65;color:#334155;">
              @yield('content')
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td class="email-footer" style="background-color:#f8fafc;border-top:1px solid #e2e8f0;padding:24px 34px;text-align:center;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:12px;line-height:1.6;color:#64748b;">
              <p style="margin:0 0 4px 0;font-size:13px;font-weight:700;color:#0f172a;">
                Inveniqlab
              </p>
              <p style="margin:0 0 10px 0;font-size:12px;color:#0f766e;font-weight:600;">
                Discover. Research. Share. Innovate.
              </p>
              <p style="margin:0 0 6px 0;font-size:12px;color:#64748b;">
                Website:
                <a href="{{ $appUrl ?? config('app.url') }}" style="color:#0d9488;text-decoration:underline;">{{ $appUrl ?? config('app.url') }}</a>
                &nbsp;|&nbsp;
                Contact:
                <a href="mailto:{{ $supportEmail ?? config('mail.from.address', 'resources@inveniqlab.com') }}" style="color:#0d9488;text-decoration:underline;">{{ $supportEmail ?? config('mail.from.address', 'resources@inveniqlab.com') }}</a>
              </p>
              @if (!empty($isOptionalNotification))
                <p style="margin:10px 0 0 0;font-size:11px;color:#94a3b8;">
                  You are receiving this optional project activity notification as a collaborator on Inveniqlab.
                  Manage workspace preferences in <a href="{{ rtrim($appUrl ?? config('app.url'), '/') }}/dashboard" style="color:#64748b;text-decoration:underline;">Settings</a>.
                </p>
              @else
                <p style="margin:10px 0 0 0;font-size:11px;color:#94a3b8;">
                  This is an essential account or workspace service notification from Inveniqlab.
                </p>
              @endif
              <p style="margin:8px 0 0 0;font-size:11px;color:#94a3b8;">
                &copy; {{ date('Y') }} Inveniqlab. All rights reserved.
              </p>
            </td>
          </tr>
        </table>
        <!--[if mso]>
        </td>
        </tr>
        </table>
        <![endif]-->
      </td>
    </tr>
  </table>
</body>
</html>
