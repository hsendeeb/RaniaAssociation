<?php

namespace Tests\Feature;

use App\Enums\EnrollmentStatus;
use App\Filament\Resources\Lessons\Pages\CreateLesson;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Lesson;
use App\Models\Student;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Livewire\Livewire;
use Tests\TestCase;

class LessonSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_lesson_content_strips_xss_payloads_on_save_and_preserves_safe_html(): void
    {
        $course = Course::factory()->published()->create();

        $lesson = Lesson::factory()->create([
            'course_id' => $course->id,
            'content' => '<p>مرحبا</p><script>alert(1)</script><img src="https://example.com/a.png" onerror="alert(2)"><a href="javascript:alert(3)">bad</a><a href="https://example.com">ok</a><svg onload="alert(4)"></svg>',
        ]);

        $this->assertStringNotContainsString('<script', $lesson->content);
        $this->assertStringNotContainsString('onerror', $lesson->content);
        $this->assertStringNotContainsString('javascript:', $lesson->content);
        $this->assertStringNotContainsString('<svg', $lesson->content);
        $this->assertStringContainsString('<p>مرحبا</p>', $lesson->content);
        $this->assertStringContainsString('href="https://example.com"', $lesson->content);
        $this->assertStringContainsString('rel="noopener noreferrer"', $lesson->content);
    }

    public function test_lesson_resource_sanitizes_legacy_unsafe_html_and_video_urls_on_read(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->create([
            'course_id' => $course->id,
            'content' => '<p>Safe</p>',
            'video_url' => 'https://example.com/video.mp4',
        ]);

        // Simulate legacy unsanitized data stored directly in the database.
        DB::table('lessons')
            ->where('id', $lesson->id)
            ->update([
                'content' => '<p>Legacy</p><img src="x" onerror="alert(1)">',
                'video_url' => 'javascript://comment%0aalert(1)',
            ]);

        $this->actingAs($admin)
            ->get(route('courses.show', $course->slug))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('course.lessons.0.video_url', null)
                ->where('course.lessons.0.content', fn (string $html): bool => ! str_contains($html, 'onerror') && str_contains($html, '<p>Legacy</p>'))
            );
    }

    public function test_teacher_cannot_upload_html_or_svg_lesson_attachments_or_unsafe_video_urls(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        Storage::fake('local');
        Storage::fake('public');

        $teacher = User::factory()->create(['is_teacher' => true]);
        $instructor = Instructor::factory()->create(['user_id' => $teacher->id]);
        $course = Course::factory()->create(['instructor_id' => $instructor->id]);

        $htmlFile = UploadedFile::fake()->createWithContent('xss.html', '<script>alert(1)</script>');

        Livewire::actingAs($teacher)
            ->test(CreateLesson::class)
            ->fillForm([
                'course_id' => $course->id,
                'title' => 'درس غير آمن',
                'video_url' => 'ftp://example.com/video.mp4',
                'attachment' => $htmlFile,
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['video_url', 'attachment']);

        $this->assertDatabaseCount('lessons', 0);
    }

    public function test_teacher_can_upload_allowed_attachment_to_private_disk_with_https_video_url(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        Storage::fake('local');
        Storage::fake('public');

        $teacher = User::factory()->create(['is_teacher' => true]);
        $instructor = Instructor::factory()->create(['user_id' => $teacher->id]);
        $course = Course::factory()->create(['instructor_id' => $instructor->id]);

        $pdfFile = UploadedFile::fake()->create('worksheet.pdf', 100, 'application/pdf');

        Livewire::actingAs($teacher)
            ->test(CreateLesson::class)
            ->fillForm([
                'course_id' => $course->id,
                'title' => 'درس آمن',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'attachment' => $pdfFile,
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $lesson = Lesson::firstOrFail();

        $this->assertNotNull($lesson->attachment);
        Storage::disk('local')->assertExists($lesson->attachment);
        Storage::disk('public')->assertMissing($lesson->attachment);
    }

    public function test_lesson_attachment_download_requires_authorization(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('lessons/notes.pdf', 'pdf-bytes');

        $ownerTeacher = User::factory()->create(['is_teacher' => true]);
        $ownerInstructor = Instructor::factory()->create(['user_id' => $ownerTeacher->id]);
        $otherTeacher = User::factory()->create(['is_teacher' => true]);
        Instructor::factory()->create(['user_id' => $otherTeacher->id]);

        $course = Course::factory()->published()->create(['instructor_id' => $ownerInstructor->id]);
        $lesson = Lesson::factory()->create([
            'course_id' => $course->id,
            'attachment' => 'lessons/notes.pdf',
            'is_published' => true,
        ]);

        $pendingUser = User::factory()->create();
        $pendingStudent = Student::factory()->create(['user_id' => $pendingUser->id]);
        Enrollment::factory()->create([
            'student_id' => $pendingStudent->id,
            'course_id' => $course->id,
            'status' => EnrollmentStatus::Pending,
        ]);

        $activeUser = User::factory()->create();
        $activeStudent = Student::factory()->create(['user_id' => $activeUser->id]);
        Enrollment::factory()->create([
            'student_id' => $activeStudent->id,
            'course_id' => $course->id,
            'status' => EnrollmentStatus::Active,
        ]);

        $admin = User::factory()->create(['is_admin' => true]);

        $url = route('lessons.attachment', ['course' => $course->slug, 'lesson' => $lesson->id]);

        $this->get($url)->assertRedirect(route('login'));
        $this->actingAs($pendingUser)->get($url)->assertForbidden();
        $this->actingAs($otherTeacher)->get($url)->assertForbidden();

        $response = $this->actingAs($activeUser)->get($url);
        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString('attachment', (string) $response->headers->get('Content-Disposition'));

        $this->actingAs($ownerTeacher)->get($url)->assertOk();
        $this->actingAs($admin)->get($url)->assertOk();
    }
}
