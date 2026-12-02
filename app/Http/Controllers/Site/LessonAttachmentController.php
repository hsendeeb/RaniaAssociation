<?php

namespace App\Http\Controllers\Site;

use App\Enums\CourseStatus;
use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class LessonAttachmentController extends Controller
{
    public function __invoke(Request $request, Course $course, Lesson $lesson): Response
    {
        abort_unless($lesson->course_id === $course->id, 404);

        /** @var User $user */
        $user = $request->user();

        $instructorId = $user->instructor?->id;
        $isStaffAuthorized = (bool) $user->is_admin
            || ((bool) $user->is_teacher && $instructorId !== null && $instructorId === $course->instructor_id);

        if (! $isStaffAuthorized) {
            abort_unless($course->status === CourseStatus::Published && $lesson->is_published, 404);

            $enrollment = Student::query()
                ->whereBelongsTo($user)
                ->first()
                ?->enrollmentFor($course);

            abort_unless($enrollment?->status === EnrollmentStatus::Active, 403);
        }

        $attachment = $lesson->attachment;

        abort_if(blank($attachment), 404);

        if (str_starts_with($attachment, 'http://') || str_starts_with($attachment, 'https://')) {
            return redirect()->away($attachment);
        }

        $path = ltrim($attachment, '/');

        abort_if(str_contains($path, '..') || ! Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path, basename($path), [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
