<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Redirect the user to Google's OAuth consent screen.
     */
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle the callback from Google.
     */
    public function callback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')->withErrors([
                'email' => __('Unable to authenticate with Google. Please try again.'),
            ]);
        }

        $email = $googleUser->getEmail();

        if (! $email) {
            return redirect()->route('login')->withErrors([
                'email' => __('Google did not return an email address.'),
            ]);
        }

        $user = User::where('google_id', $googleUser->getId())->first();
        $createdNewUser = false;

        if (! $user) {
            $user = User::where('email', $email)->first();

            if ($user) {
                $user->forceFill([
                    'name' => $user->name ?: ($googleUser->getName() ?: $googleUser->getNickname()),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'google_token' => $googleUser->token,
                    'google_refresh_token' => $googleUser->refreshToken,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();
            } else {
                $user = User::create([
                    'name' => $googleUser->getName() ?: ($googleUser->getNickname() ?: 'Google User'),
                    'email' => $email,
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'google_token' => $googleUser->token,
                    'google_refresh_token' => $googleUser->refreshToken,
                    'email_verified_at' => now(),
                    'password' => null,
                ]);

                $createdNewUser = true;
            }
        } else {
            $user->forceFill([
                'name' => $googleUser->getName() ?: $user->name,
                'avatar' => $googleUser->getAvatar() ?: $user->avatar,
                'google_token' => $googleUser->token,
                'google_refresh_token' => $googleUser->refreshToken ?? $user->google_refresh_token,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
        }

        if ($createdNewUser) {
            try {
                Mail::to($user)->queue(new WelcomeMail($user));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        Auth::login($user, true);

        if ($user->isStaff()) {
            return redirect()->to(route('filament.admin.pages.dashboard'));
        }

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Alias for redirect() (common tutorial method name).
     */
    public function redirectToGoogle(): RedirectResponse
    {
        return $this->redirect();
    }

    /**
     * Alias for callback() (common tutorial method name).
     */
    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        return $this->callback($request);
    }
}
