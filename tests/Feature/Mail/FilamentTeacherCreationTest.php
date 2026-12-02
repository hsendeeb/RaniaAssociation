<?php

namespace Tests\Feature\Mail;

use App\Filament\Resources\Instructors\Pages\CreateInstructor;
use App\Mail\TeacherWelcomeMail;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class FilamentTeacherCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_creating_a_teacher_from_the_instructor_form_queues_the_welcome_mail(): void
    {
        Mail::fake();

        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $admin = User::factory()->create(['is_admin' => true]);

        Livewire::actingAs($admin)
            ->test(CreateInstructor::class)
            ->callAction(
                TestAction::make('createOption')->schemaComponent('user_id'),
                data: [
                    'name' => 'معلم جديد',
                    'email' => 'new-teacher@example.com',
                    'password' => 'password123',
                ],
            );

        $this->assertDatabaseHas('users', [
            'email' => 'new-teacher@example.com',
            'is_teacher' => true,
        ]);

        Mail::assertQueued(
            TeacherWelcomeMail::class,
            fn (TeacherWelcomeMail $mail) => $mail->hasTo('new-teacher@example.com'),
        );
    }
}
