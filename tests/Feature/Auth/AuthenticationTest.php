<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen()
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_teachers_are_redirected_to_the_admin_panel_after_login(): void
    {
        $teacher = User::factory()->create(['is_teacher' => true]);

        $response = $this->post('/login', [
            'email' => $teacher->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($teacher);
        $response->assertRedirect(route('filament.admin.pages.dashboard'));
    }

    public function test_teacher_login_performs_an_inertia_location_visit_to_the_admin_panel(): void
    {
        $teacher = User::factory()->create(['is_teacher' => true]);

        $response = $this->withHeaders(['X-Inertia' => 'true'])
            ->post('/login', [
                'email' => $teacher->email,
                'password' => 'password',
            ]);

        $this->assertAuthenticatedAs($teacher);
        $response->assertStatus(409);
        $response->assertHeader('X-Inertia-Location', route('filament.admin.pages.dashboard'));
    }

    public function test_admins_are_redirected_to_the_admin_panel_after_login(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('filament.admin.pages.dashboard'));
    }

    public function test_users_can_not_authenticate_with_invalid_password()
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
