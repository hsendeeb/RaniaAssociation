<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مرحبًا بك في جمعية رانيا</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f3;font-family:Tahoma,Arial,sans-serif;color:#0f172a;">
    <div style="display:none;max-height:0;overflow:hidden;mso-hide:all;">
        مرحبًا {{ $user->name }}، سعداء بانضمامك إلى جمعية رانيا. حسابك أصبح جاهزًا.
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
                            <p style="margin:0 0 8px;font-size:14px;color:#047857;font-weight:bold;">أهلًا بك في عائلة رانيا</p>
                            <h1 style="margin:0 0 18px;font-size:25px;line-height:1.5;color:#0f172a;">مرحبًا {{ $user->name }}</h1>

                            <p style="margin:0 0 16px;font-size:16px;line-height:1.9;color:#475569;">
                                سعداء بانضمامك إلى <strong style="color:#065f46;">جمعية رانيا</strong>. حسابك أصبح جاهزًا،
                                ويمكنك الآن استكشاف برامجنا التدريبية واختيار ما يناسب طموحك.
                            </p>

                            <p style="margin:0 0 24px;font-size:16px;line-height:1.9;color:#475569;">
                                خطوتك الأولى تبدأ باختيار دورة، ثم إرسال طلب التسجيل. سنرافقك خطوة بخطوة حتى تبدأ رحلة التعلّم.
                            </p>

                            <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 28px;">
                                <tr>
                                    <td style="border-radius:10px;background-color:#047857;">
                                        <a href="{{ route('courses.index') }}" style="display:inline-block;padding:14px 28px;color:#ffffff;font-size:15px;font-weight:bold;text-decoration:none;">
                                            استكشف الدورات
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 28px;background-color:#ecfdf5;border-radius:12px;border:1px solid #d1fae5;">
                                <tr>
                                    <td style="padding:18px 20px;text-align:right;">
                                        <p style="margin:0 0 6px;font-size:13px;color:#047857;font-weight:bold;">بيانات حسابك</p>
                                        <p style="margin:0;font-size:14px;line-height:1.8;color:#334155;">
                                            البريد الإلكتروني:
                                            <span dir="ltr" style="color:#0f172a;">{{ $user->email }}</span>
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 8px;font-size:15px;line-height:1.9;color:#475569;">إذا احتجت أي مساعدة، فريقنا موجود دائمًا.</p>
                            <p style="margin:0 0 32px;font-size:15px;line-height:1.9;color:#475569;">
                                بالتوفيق في رحلتك التعليمية،<br>
                                <strong style="color:#065f46;">فريق جمعية رانيا</strong>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:20px 32px;background-color:#f8fafc;border-top:1px solid #e2e8f0;text-align:center;">
                            <p style="margin:0;font-size:12px;line-height:1.8;color:#94a3b8;">© {{ date('Y') }} جمعية رانيا. جميع الحقوق محفوظة.</p>
                            <p style="margin:4px 0 0;font-size:12px;line-height:1.8;color:#94a3b8;">وصلتك هذه الرسالة لأنك أنشأت حسابًا جديدًا على موقعنا.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
