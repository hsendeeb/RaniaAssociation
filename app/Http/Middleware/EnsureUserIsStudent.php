<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsStudent
{
    /**
     * Keep the student portal limited to student accounts.
     *
     * Admins and teachers are staff accounts and always belong in the Filament
     * panel, even if an old student profile is still linked to their user.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->isStaff()) {
            // Inertia::location() handles both full page visits (redirect) and
            // Inertia visits (409 + X-Inertia-Location) so staff never receive
            // an Inertia page they are not allowed to see.
            return Inertia::location(route('filament.admin.pages.dashboard'));
        }

        return $next($request);
    }
}
