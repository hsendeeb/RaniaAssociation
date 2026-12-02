<?php

namespace Tests\Feature;

use App\Enums\StudentStatus;
use App\Filament\Resources\Courses\Pages\CreateCourse;
use App\Filament\Resources\Courses\Pages\EditCourse;
use App\Filament\Resources\Courses\RelationManagers\LessonsRelationManager;
use App\Filament\Resources\Lessons\Pages\CreateLesson;
use App\Filament\Resources\Students\Pages\CreateStudent;
use App\Models\Course;
use App\Models\Instructor;
use App\Models\Lesson;
use App\Models\Student;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_guests_are_redirected_to_the_panel_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_authenticated_non_admins_are_forbidden(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admins_can_view_the_dashboard(): void
    {
        $this->actingAs($this->admin())->get('/admin')->assertOk();
    }

    public function test_logging_out_of_the_admin_panel_redirects_to_the_home_page(): void
    {
        $response = $this->actingAs($this->admin())
            ->post(route('filament.admin.auth.logout'));

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    public function test_admins_can_open_every_resource_list_and_create_page(): void
    {
        $admin = $this->admin();

        $resources = Filament::getPanel('admin')->getResources();

        $this->assertNotEmpty($resources, 'No Filament resources were discovered.');

        foreach ($resources as $resource) {
            $this->actingAs($admin)
                ->get($resource::getUrl('index'))
                ->assertOk();

            $this->actingAs($admin)
                ->get($resource::getUrl('create'))
                ->assertOk();
        }
    }

    public function test_admins_cannot_create_students_with_a_duplicate_phone(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Student::factory()->create(['phone' => '71994952']);

        Livewire::actingAs($this->admin())
            ->test(CreateStudent::class)
            ->fillForm([
                'name' => 'طالب جديد',
                'status' => StudentStatus::Active->value,
                'phone_country' => 'LB',
                'phone' => '71 994 952',
            ])
            ->call('create')
            ->assertHasFormErrors(['phone']);

        $this->assertDatabaseCount('students', 1);
    }

    public function test_admins_can_create_students_with_a_foreign_phone_number(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::actingAs($this->admin())
            ->test(CreateStudent::class)
            ->fillForm([
                'name' => 'Jane',
                'status' => StudentStatus::Active->value,
                'phone_country' => 'FR',
                'phone' => '06 12 34 56 78',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('students', [
            'name' => 'Jane',
            'phone' => '+33612345678',
            'phone_country' => 'FR',
        ]);
    }

    public function test_course_slug_is_generated_from_the_title(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::actingAs($this->admin())
            ->test(CreateCourse::class)
            ->fillForm(['title' => 'دورة أساسيات الويب'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('courses', [
            'title' => 'دورة أساسيات الويب',
            // Str::slug يحرّف العربية إلى أحرف لاتينية ويفصل بالشرطات.
            'slug' => 'dor-asasyat-aloyb',
        ]);
    }

    public function test_editing_a_course_title_keeps_the_existing_slug(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $course = Course::factory()->create([
            'title' => 'Old title',
            'slug' => 'stable-slug',
        ]);

        Livewire::actingAs($this->admin())
            ->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->fillForm(['title' => 'New title'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'title' => 'New title',
            'slug' => 'stable-slug',
        ]);
    }

    public function test_teacher_course_form_does_not_ask_for_student_capacity(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $teacher = User::factory()->create(['is_teacher' => true]);
        Instructor::factory()->create(['user_id' => $teacher->id]);

        Livewire::actingAs($teacher)
            ->test(CreateCourse::class)
            ->assertFormFieldDoesNotExist('capacity');
    }

    public function test_teacher_can_create_a_course_assigned_to_themselves(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $teacher = User::factory()->create(['is_teacher' => true]);
        $instructor = Instructor::factory()->create(['user_id' => $teacher->id]);

        Livewire::actingAs($teacher)
            ->test(CreateCourse::class)
            ->fillForm(['title' => 'دورة المدرّب'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('courses', [
            'title' => 'دورة المدرّب',
            'instructor_id' => $instructor->id,
        ]);
    }

    public function test_teacher_cannot_edit_another_teachers_course(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $owner = User::factory()->create(['is_teacher' => true]);
        $ownerInstructor = Instructor::factory()->create(['user_id' => $owner->id]);
        $otherTeacher = User::factory()->create(['is_teacher' => true]);
        Instructor::factory()->create(['user_id' => $otherTeacher->id]);

        $course = Course::factory()->create(['instructor_id' => $ownerInstructor->id]);

        Livewire::actingAs($otherTeacher)
            ->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->assertNotFound();
    }

    public function test_teacher_can_view_and_add_lessons_from_the_course_page(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $teacher = User::factory()->create(['is_teacher' => true]);
        $instructor = Instructor::factory()->create(['user_id' => $teacher->id]);
        $course = Course::factory()->create(['instructor_id' => $instructor->id]);
        $existingLesson = Lesson::factory()->create([
            'course_id' => $course->id,
            'title' => 'درس موجود',
        ]);

        Livewire::actingAs($teacher)
            ->test(LessonsRelationManager::class, [
                'ownerRecord' => $course,
                'pageClass' => EditCourse::class,
            ])
            ->assertCanSeeTableRecords([$existingLesson])
            ->assertFormFieldDoesNotExist('course_id')
            ->callTableAction(CreateAction::class, data: [
                'title' => 'درس جديد',
                'position' => 2,
                'is_published' => true,
            ])
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('lessons', [
            'course_id' => $course->id,
            'title' => 'درس جديد',
        ]);
    }

    public function test_teacher_can_create_a_lesson_for_their_own_course(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $teacher = User::factory()->create(['is_teacher' => true]);
        $instructor = Instructor::factory()->create(['user_id' => $teacher->id]);
        $course = Course::factory()->create(['instructor_id' => $instructor->id]);

        Livewire::actingAs($teacher)
            ->test(CreateLesson::class)
            ->fillForm([
                'course_id' => $course->id,
                'title' => 'درس المتغيرات',
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('lessons', [
            'course_id' => $course->id,
            'title' => 'درس المتغيرات',
        ]);
    }
}
