<?php

namespace Tests\Feature\Mail;

use App\Mail\TeacherWelcomeMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class TeacherWelcomeMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_new_teacher_account_receives_a_welcome_mail(): void
    {
        Mail::fake();

        $teacher = User::factory()->create(['is_teacher' => true]);

        Mail::assertQueued(
            TeacherWelcomeMail::class,
            fn (TeacherWelcomeMail $mail) => $mail->hasTo($teacher->email),
        );
    }

    public function test_regular_students_do_not_receive_the_teacher_welcome_mail(): void
    {
        Mail::fake();

        User::factory()->create();

        Mail::assertNotQueued(TeacherWelcomeMail::class);
    }

    public function test_admins_do_not_receive_the_teacher_welcome_mail(): void
    {
        Mail::fake();

        User::factory()->create(['is_teacher' => true, 'is_admin' => true]);

        Mail::assertNotQueued(TeacherWelcomeMail::class);
    }

    public function test_the_teacher_welcome_mail_renders_the_account_details(): void
    {
        $teacher = User::factory()->make([
            'name' => 'أستاذ تجريبي',
            'email' => 'teacher@example.com',
            'is_teacher' => true,
        ]);

        $html = (new TeacherWelcomeMail($teacher))->render();

        $this->assertStringContainsString('أستاذ تجريبي', $html);
        $this->assertStringContainsString('teacher@example.com', $html);
        $this->assertStringContainsString('لوحة التحكم', $html);
    }
}
