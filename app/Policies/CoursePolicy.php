<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_admin || $user->is_teacher;
    }

    public function view(User $user, Course $course): bool
    {
        if ($user->is_admin) {
            return true;
        }

        return $user->is_teacher && $user->instructor?->id === $course->instructor_id;
    }

    public function create(User $user): bool
    {
        return $user->is_admin || $user->is_teacher;
    }

    public function update(User $user, Course $course): bool
    {
        if ($user->is_admin) {
            return true;
        }

        return $user->is_teacher && $user->instructor?->id === $course->instructor_id;
    }

    public function delete(User $user, Course $course): bool
    {
        if ($user->is_admin) {
            return true;
        }

        return $user->is_teacher && $user->instructor?->id === $course->instructor_id;
    }

    public function restore(User $user, Course $course): bool
    {
        return $user->is_admin;
    }

    public function forceDelete(User $user, Course $course): bool
    {
        return $user->is_admin;
    }
}
