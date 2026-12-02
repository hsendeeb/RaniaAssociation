<?php

namespace Tests\Feature\Mail;

use App\Enums\EnrollmentStatus;
use App\Filament\Resources\Enrollments\Pages\ListEnrollments;
use App\Mail\EnrollmentApprovedMail;
use App\Models\Enrollment;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class FilamentEnrollmentApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_approving_an_enrollment_from_the_admin_table_queues_the_notification(): void
    {
        Mail::fake();

        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $admin = User::factory()->create(['is_admin' => true]);
        $enrollment = Enrollment::factory()->create(['status' => EnrollmentStatus::Pending]);

        Livewire::actingAs($admin)
            ->test(ListEnrollments::class)
            ->callAction(TestAction::make('approve')->table($enrollment));

        $this->assertSame(EnrollmentStatus::Active, $enrollment->fresh()->status);

        Mail::assertQueued(
            EnrollmentApprovedMail::class,
            fn (EnrollmentApprovedMail $mail) => $mail->hasTo($enrollment->student->email),
        );
    }
}
