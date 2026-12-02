<?php

namespace Tests\Feature;

use App\Enums\EnrollmentStatus;
use App\Filament\Pages\MyStudents;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Student;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MyStudentsPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    /**
     * @return array{0: User, 1: Instructor}
     */
    protected function teacherWithInstructor(): array
    {
        $teacher = User::factory()->create(['is_teacher' => true]);

        return [$teacher, Instructor::factory()->create(['user_id' => $teacher->id])];
    }

    public function test_the_page_is_labelled_my_students(): void
    {
        $this->assertSame('طلابي', MyStudents::getNavigationLabel());
    }

    public function test_teachers_only_see_students_enrolled_in_their_own_courses(): void
    {
        [$teacher, $instructor] = $this->teacherWithInstructor();

        $ownCourse = Course::factory()->create(['instructor_id' => $instructor->id]);
        $ownStudent = Student::factory()->create(['name' => 'Own Student']);
        Enrollment::factory()->create([
            'student_id' => $ownStudent->id,
            'course_id' => $ownCourse->id,
            'status' => EnrollmentStatus::Active,
        ]);

        $otherInstructor = Instructor::factory()->create();
        $otherCourse = Course::factory()->create(['instructor_id' => $otherInstructor->id]);
        $otherStudent = Student::factory()->create(['name' => 'Other Student']);
        Enrollment::factory()->create([
            'student_id' => $otherStudent->id,
            'course_id' => $otherCourse->id,
            'status' => EnrollmentStatus::Active,
        ]);

        $unenrolledStudent = Student::factory()->create(['name' => 'Unenrolled Student']);

        Livewire::actingAs($teacher)
            ->test(MyStudents::class)
            ->assertCanSeeTableRecords([$ownStudent])
            ->assertCanNotSeeTableRecords([$otherStudent, $unenrolledStudent]);
    }

    public function test_a_student_enrolled_in_several_of_the_teachers_courses_is_listed_once_with_the_courses_joined(): void
    {
        [$teacher, $instructor] = $this->teacherWithInstructor();

        $firstCourse = Course::factory()->create([
            'instructor_id' => $instructor->id,
            'title' => 'Algebra',
        ]);
        $secondCourse = Course::factory()->create([
            'instructor_id' => $instructor->id,
            'title' => 'Geometry',
        ]);

        $student = Student::factory()->create();

        foreach ([$firstCourse, $secondCourse] as $course) {
            Enrollment::factory()->create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'status' => EnrollmentStatus::Active,
            ]);
        }

        Livewire::actingAs($teacher)
            ->test(MyStudents::class)
            ->assertCountTableRecords(1)
            ->assertTableColumnStateSet('enrolled_courses', 'Algebra، Geometry', $student);
    }

    public function test_cancelled_enrollments_are_hidden(): void
    {
        [$teacher, $instructor] = $this->teacherWithInstructor();

        $course = Course::factory()->create(['instructor_id' => $instructor->id]);
        $student = Student::factory()->create();
        Enrollment::factory()->create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'status' => EnrollmentStatus::Cancelled,
        ]);

        Livewire::actingAs($teacher)
            ->test(MyStudents::class)
            ->assertCanNotSeeTableRecords([$student]);
    }

    public function test_teachers_can_open_the_my_students_page(): void
    {
        [$teacher] = $this->teacherWithInstructor();

        $this->actingAs($teacher)
            ->get(MyStudents::getUrl())
            ->assertOk();
    }

    public function test_admins_without_the_teacher_role_cannot_open_the_my_students_page(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(MyStudents::getUrl())
            ->assertForbidden();
    }
}
