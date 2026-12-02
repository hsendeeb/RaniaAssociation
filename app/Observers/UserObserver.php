<?php

namespace App\Observers;

use App\Mail\TeacherWelcomeMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class UserObserver
{
    /**
     * Send the teacher welcome email the first time a teacher account is created.
     *
     * Teacher accounts are created by administrators from the instructors
     * resource, so this covers every creation path without duplicating
     * the notification inside the Filament form.
     */
    public function created(User $user): void
    {
        if (! $user->is_teacher || $user->is_admin) {
            return;
        }

        try {
            Mail::to($user)->queue(new TeacherWelcomeMail($user));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
