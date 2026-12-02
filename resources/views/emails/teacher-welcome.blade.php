@extends('emails.layout')

@section('title', 'مرحبًا بك في فريق جمعية رانيا')
@section('preheader', 'مرحبًا ' . $user->name . '، تم إنشاء حسابك كمعلم في جمعية رانيا.')
@section('footerNote', 'وصلتك هذه الرسالة لأن الإدارة أنشأت لك حساب معلم على موقعنا.')

@section('content')
    <p style="margin:0 0 8px;font-size:14px;color:#047857;font-weight:bold;">أهلًا بك في فريق التدريب</p>
    <h1 style="margin:0 0 18px;font-size:25px;line-height:1.5;color:#0f172a;">مرحبًا {{ $user->name }}</h1>

    <p style="margin:0 0 16px;font-size:16px;line-height:1.9;color:#475569;">
        يسعدنا انضمامك إلى فريق <strong style="color:#065f46;">جمعية رانيا</strong> كمعلم.
        تم إنشاء حسابك، وأصبح بإمكانك إدارة دوراتك ودروسك ومتابعة طلابك من لوحة التحكم.
    </p>

    <p style="margin:0 0 24px;font-size:16px;line-height:1.9;color:#475569;">
        للدخول، استخدم بريدك الإلكتروني وكلمة المرور التي زوّدتك بها الإدارة.
    </p>

    <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 28px;">
        <tr>
            <td style="border-radius:10px;background-color:#047857;">
                <a href="{{ url('/admin') }}" style="display:inline-block;padding:14px 28px;color:#ffffff;font-size:15px;font-weight:bold;text-decoration:none;">
                    الدخول إلى لوحة التحكم
                </a>
            </td>
        </tr>
    </table>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 28px;background-color:#ecfdf5;border-radius:12px;border:1px solid #d1fae5;">
        <tr>
            <td style="padding:18px 20px;text-align:right;">
                <p style="margin:0 0 6px;font-size:13px;color:#047857;font-weight:bold;">بيانات حسابك</p>
                <p style="margin:0 0 4px;font-size:14px;line-height:1.8;color:#334155;">
                    البريد الإلكتروني:
                    <span dir="ltr" style="color:#0f172a;">{{ $user->email }}</span>
                </p>
                <p style="margin:0;font-size:14px;line-height:1.8;color:#334155;">
                    الصفة: <span style="color:#0f172a;">معلم</span>
                </p>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 8px;font-size:15px;line-height:1.9;color:#475569;">
        من لوحة التحكم يمكنك إنشاء الدورات وإضافة الدروس ومتابعة تسجيلات الطلاب.
    </p>
    <p style="margin:0 0 32px;font-size:15px;line-height:1.9;color:#475569;">
        إذا احتجت أي مساعدة، فريقنا موجود دائمًا.<br>
        <strong style="color:#065f46;">فريق جمعية رانيا</strong>
    </p>
@endsection
