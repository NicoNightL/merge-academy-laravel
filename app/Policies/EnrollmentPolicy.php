<?php

namespace App\Policies;

use App\Models\Auth\User;
use App\Models\Learning\Enrollment;

class EnrollmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('enrollments.view');
    }

    public function view(User $user, Enrollment $enrollment): bool
    {
        return $user->id === $enrollment->user_id || $user->can('enrollments.view');
    }

    public function create(User $user): bool
    {
        return $user->can('enrollments.create');
    }

    public function update(User $user, Enrollment $enrollment): bool
    {
        return $user->id === $enrollment->user_id || $user->can('enrollments.edit');
    }

    public function cancel(User $user, Enrollment $enrollment): bool
    {
        return $user->id === $enrollment->user_id || $user->can('enrollments.cancel');
    }

    public function progress(User $user, Enrollment $enrollment): bool
    {
        return $user->id === $enrollment->user_id || $user->can('enrollments.progress');
    }
}
