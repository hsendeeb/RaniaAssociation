<?php

namespace Tests\Feature\Mail;

use App\Enums\EnrollmentStatus;
use App\Mail\EnrollmentApprovedMail;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EnrollmentApprovedMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_approving_an_enrollment_queues_a_notification_for_the_student(): void
    {
        Mail::fake();

        $student = Student::factory()->create(['email' => 'student@example.com']);
        $enrollment = Enrollment::factory()->for($student)->create([
            'status' => EnrollmentStatus::Pending,
        ]);

        $enrollment->update([
            'status' => EnrollmentStatus::Active,
            'enrolled_at' => now(),
        ]);

        Mail::assertQueued(
            EnrollmentApprovedMail::class,
            fn (EnrollmentApprovedMail $mail) => $mail->hasTo('student@example.com'),
        );
    }

    public function test_the_notification_goes_to_the_linked_account_email(): void
    {
        Mail::fake();

        $user = User::factory()->create(['email' => 'account@example.com']);
        $student = Student::factory()->for($user)->create(['email' => 'contact@example.com']);
        $enrollment = Enrollment::factory()->for($student)->create([
            'status' => EnrollmentStatus::Pending,
        ]);

        $enrollment->update(['status' => EnrollmentStatus::Active]);

        Mail::assertQueued(
            EnrollmentApprovedMail::class,
            fn (EnrollmentApprovedMail $mail) => $mail->hasTo('account@example.com'),
        );
    }

    public function test_cancelling_an_enrollment_does_not_queue_a_notification(): void
    {
        Mail::fake();

        $enrollment = Enrollment::factory()->create([
            'status' => EnrollmentStatus::Pending,
        ]);

        $enrollment->update(['status' => EnrollmentStatus::Cancelled]);

        Mail::assertNotQueued(EnrollmentApprovedMail::class);
    }

    public function test_updating_an_already_active_enrollment_does_not_queue_another_notification(): void
    {
        Mail::fake();

        $enrollment = Enrollment::factory()->create([
            'status' => EnrollmentStatus::Pending,
        ]);

        $enrollment->update(['status' => EnrollmentStatus::Active]);
        $enrollment->update(['progress' => 50]);

        Mail::assertQueued(EnrollmentApprovedMail::class, 1);
    }

    public function test_the_notification_renders_the_course_details(): void
    {
        $course = Course::factory()->create([
            'title' => 'دورة البرمجة للمبتدئين',
            'slug' => 'intro-to-programming',
            'duration_hours' => 12,
            'starts_at' => '2027-01-15',
        ]);

        $student = Student::factory()->create(['name' => 'طالب تجريبي']);

        $enrollment = Enrollment::factory()->for($student)->for($course)->create();

        $html = (new EnrollmentApprovedMail($enrollment))->render();

        $this->assertStringContainsString('طالب تجريبي', $html);
        $this->assertStringContainsString('دورة البرمجة للمبتدئين', $html);
        $this->assertStringContainsString('12 ساعة', $html);
        $this->assertStringContainsString(route('courses.show', $course->slug), $html);
    }
}
