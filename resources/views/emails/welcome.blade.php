@extends('emails.layout')

@section('title', 'مرحبًا بك في جمعية رانيا')
@section('preheader', 'مرحبًا ' . $user->name . '، سعداء بانضمامك إلى جمعية رانيا. حسابك أصبح جاهزًا.')
@section('footerNote', 'وصلتك هذه الرسالة لأنك أنشأت حسابًا جديدًا على موقعنا.')

@section('content')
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
@endsection
