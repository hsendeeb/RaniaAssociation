<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_users_can_visit_the_dashboard()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/dashboard');
        $response->assertStatus(200);
    }

    public function test_teachers_are_redirected_away_from_the_student_dashboard(): void
    {
        $teacher = User::factory()->create(['is_teacher' => true]);

        $this->actingAs($teacher)
            ->get('/dashboard')
            ->assertRedirect(route('filament.admin.pages.dashboard'));
    }

    public function test_admins_are_redirected_away_from_the_student_dashboard(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertRedirect(route('filament.admin.pages.dashboard'));
    }
}
