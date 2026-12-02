@extends('emails.layout')

@section('title', 'تم قبول تسجيلك في ' . $course->title)
@section('preheader', 'مرحبًا ' . $student->name . '، تم قبول طلب تسجيلك في دورة ' . $course->title . '.')
@section('footerNote', 'وصلتك هذه الرسالة لأن الإدارة قبلت طلب تسجيلك في إحدى الدورات.')

@section('content')
    <p style="margin:0 0 8px;font-size:14px;color:#047857;font-weight:bold;">تم قبول طلب التسجيل</p>
    <h1 style="margin:0 0 18px;font-size:25px;line-height:1.5;color:#0f172a;">مرحبًا {{ $student->name }}</h1>

    <p style="margin:0 0 16px;font-size:16px;line-height:1.9;color:#475569;">
        يسعدنا إبلاغك بأنه تم قبول طلب تسجيلك في دورة
        <strong style="color:#065f46;">{{ $course->title }}</strong>.
        أصبح بإمكانك الآن الوصول إلى محتوى الدورة والبدء بالتعلّم.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 28px;background-color:#ecfdf5;border-radius:12px;border:1px solid #d1fae5;">
        <tr>
            <td style="padding:18px 20px;text-align:right;">
                <p style="margin:0 0 10px;font-size:13px;color:#047857;font-weight:bold;">تفاصيل الدورة</p>

                <p style="margin:0 0 6px;font-size:14px;line-height:1.8;color:#334155;">
                    اسم الدورة: <span style="color:#0f172a;">{{ $course->title }}</span>
                </p>

                @if ($course->instructor)
                    <p style="margin:0 0 6px;font-size:14px;line-height:1.8;color:#334155;">
                        المدرب: <span style="color:#0f172a;">{{ $course->instructor->name ?: $course->instructor->user?->name }}</span>
                    </p>
                @endif

                @if ($course->starts_at)
                    <p style="margin:0 0 6px;font-size:14px;line-height:1.8;color:#334155;">
                        تاريخ البدء: <span style="color:#0f172a;">{{ $course->starts_at->translatedFormat('j F Y') }}</span>
                    </p>
                @endif

                @if ($course->duration_hours)
                    <p style="margin:0;font-size:14px;line-height:1.8;color:#334155;">
                        المدة: <span style="color:#0f172a;">{{ $course->duration_hours }} ساعة</span>
                    </p>
                @endif
            </td>
        </tr>
    </table>

    <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 28px;">
        <tr>
            <td style="border-radius:10px;background-color:#047857;">
                <a href="{{ route('courses.show', $course->slug) }}" style="display:inline-block;padding:14px 28px;color:#ffffff;font-size:15px;font-weight:bold;text-decoration:none;">
                    ابدأ التعلّم
                </a>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 8px;font-size:15px;line-height:1.9;color:#475569;">
        إذا كان لديك أي سؤال حول الدورة، لا تتردد بالتواصل معنا.
    </p>
    <p style="margin:0 0 32px;font-size:15px;line-height:1.9;color:#475569;">
        بالتوفيق في رحلتك التعليمية،<br>
        <strong style="color:#065f46;">فريق جمعية رانيا</strong>
    </p>
@endsection
