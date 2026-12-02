<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'جمعية رانيا')</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f3;font-family:Tahoma,Arial,sans-serif;color:#0f172a;">
    <div style="display:none;max-height:0;overflow:hidden;mso-hide:all;">
        @yield('preheader')
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f1f5f3;padding:32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background-color:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(4,120,87,0.08);">
                    <tr>
                        <td style="background-color:#064e3b;padding:28px 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="right" style="vertical-align:middle;">
                                        <span style="display:block;color:#ffffff;font-size:20px;font-weight:bold;line-height:1.5;">جمعية رانيا</span>
                                        <span style="display:block;color:#a7f3d0;font-size:13px;line-height:1.7;">نتعلّم، نُبدع، ونبني المستقبل</span>
                                    </td>
                                    <td align="left" style="vertical-align:middle;width:64px;">
                                        <img src="{{ asset('images/logo.jpeg') }}" alt="جمعية رانيا" width="56" height="56" style="display:block;border-radius:12px;background-color:#ffffff;">
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:38px 32px 10px;text-align:right;">
                            @yield('content')
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:20px 32px;background-color:#f8fafc;border-top:1px solid #e2e8f0;text-align:center;">
                            <p style="margin:0;font-size:12px;line-height:1.8;color:#94a3b8;">© {{ date('Y') }} جمعية رانيا. جميع الحقوق محفوظة.</p>
                            <p style="margin:4px 0 0;font-size:12px;line-height:1.8;color:#94a3b8;">@yield('footerNote', 'هذه رسالة تلقائية من جمعية رانيا.')</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
