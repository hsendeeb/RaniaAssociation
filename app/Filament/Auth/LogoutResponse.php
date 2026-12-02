<?php

namespace App\Filament\Auth;

use Filament\Auth\Http\Responses\Contracts\LogoutResponse as LogoutResponseContract;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;

class LogoutResponse implements LogoutResponseContract
{
    /**
     * Send every user, staff included, back to the public home page.
     */
    public function toResponse($request): RedirectResponse|Redirector
    {
        return redirect('/');
    }
}
