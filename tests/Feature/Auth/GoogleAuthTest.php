<?php

namespace Tests\Feature\Auth;

use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_google_redirect_sends_user_to_google(): void
    {
        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('redirect')->andReturn(redirect('https://accounts.google.com/o/oauth2/auth'));

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $response = $this->get(route('auth.google'));

        $response->assertRedirect('https://accounts.google.com/o/oauth2/auth');
    }

    public function test_google_callback_creates_and_logs_in_user(): void
    {
        Mail::fake();

        $fakeUser = SocialiteUser::fake([
            'id' => 'google-123',
            'name' => 'Google User',
            'email' => 'google@example.com',
            'avatar' => 'https://example.com/avatar.jpg',
        ]);
        $fakeUser->token = 'google-token';
        $fakeUser->refreshToken = 'google-refresh';

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->andReturn($fakeUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $response = $this->get(route('auth.google.callback'));

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'google@example.com',
            'google_id' => 'google-123',
        ]);

        Mail::assertQueued(WelcomeMail::class, fn (WelcomeMail $mail) => $mail->hasTo('google@example.com'));
    }

    public function test_google_callback_links_existing_user_by_email_without_sending_welcome_mail(): void
    {
        Mail::fake();

        $existing = User::factory()->create([
            'email' => 'existing@example.com',
        ]);

        $fakeUser = SocialiteUser::fake([
            'id' => 'google-999',
            'name' => 'Existing User',
            'email' => 'existing@example.com',
            'avatar' => 'https://example.com/avatar.jpg',
        ]);
        $fakeUser->token = 'google-token';

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->andReturn($fakeUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $response = $this->get(route('auth.google.callback'));

        $this->assertAuthenticatedAs($existing->fresh());
        $this->assertSame('google-999', $existing->fresh()->google_id);
        Mail::assertNothingQueued();
    }

    public function test_google_callback_redirects_teachers_to_the_admin_panel(): void
    {
        Mail::fake();

        $teacher = User::factory()->create([
            'email' => 'teacher@example.com',
            'is_teacher' => true,
        ]);

        $fakeUser = SocialiteUser::fake([
            'id' => 'google-teacher',
            'name' => 'Teacher',
            'email' => 'teacher@example.com',
            'avatar' => 'https://example.com/avatar.jpg',
        ]);
        $fakeUser->token = 'google-token';

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->andReturn($fakeUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $response = $this->get(route('auth.google.callback'));

        $this->assertAuthenticatedAs($teacher->fresh());
        $response->assertRedirect(route('filament.admin.pages.dashboard'));
    }
}
