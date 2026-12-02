<?php

namespace App\Observers;

use App\Enums\EnrollmentStatus;
use App\Mail\EnrollmentApprovedMail;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Mail;

class EnrollmentObserver
{
    /**
     * Notify the student when an enrollment is created as active.
     */
    public function created(Enrollment $enrollment): void
    {
        $this->sendApprovalMailWhenActive($enrollment);
    }

    /**
     * Notify the student when an enrollment is approved.
     *
     * This covers the "approve" row action, the bulk action and the edit
     * form, since they all persist the status through the model.
     */
    public function updated(Enrollment $enrollment): void
    {
        if (! $enrollment->wasChanged('status')) {
            return;
        }

        $this->sendApprovalMailWhenActive($enrollment);
    }

    protected function sendApprovalMailWhenActive(Enrollment $enrollment): void
    {
        if ($enrollment->status !== EnrollmentStatus::Active) {
            return;
        }

        $enrollment->loadMissing(['course', 'student.user']);

        $email = $enrollment->student?->user?->email ?? $enrollment->student?->email;

        if (blank($email)) {
            return;
        }

        try {
            Mail::to($email)->queue(new EnrollmentApprovedMail($enrollment));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
