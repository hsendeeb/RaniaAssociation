<?php

namespace App\Policies;

use App\Models\Lesson;
use App\Models\User;

class LessonPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_admin || $user->is_teacher;
    }

    public function view(User $user, Lesson $lesson): bool
    {
        if ($user->is_admin) {
            return true;
        }

        return $user->is_teacher && $user->instructor?->id === $lesson->course?->instructor_id;
    }

    public function create(User $user): bool
    {
        return $user->is_admin || $user->is_teacher;
    }

    public function update(User $user, Lesson $lesson): bool
    {
        if ($user->is_admin) {
            return true;
        }

        return $user->is_teacher && $user->instructor?->id === $lesson->course?->instructor_id;
    }

    public function delete(User $user, Lesson $lesson): bool
    {
        if ($user->is_admin) {
            return true;
        }

        return $user->is_teacher && $user->instructor?->id === $lesson->course?->instructor_id;
    }

    public function restore(User $user, Lesson $lesson): bool
    {
        return $user->is_admin;
    }

    public function forceDelete(User $user, Lesson $lesson): bool
    {
        return $user->is_admin;
    }
}
