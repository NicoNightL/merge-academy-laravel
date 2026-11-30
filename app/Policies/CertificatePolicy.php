<?php

namespace App\Policies;

use App\Models\Auth\User;
use App\Models\Service\Certificate;

class CertificatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('certificates.view');
    }

    public function view(User $user, Certificate $certificate): bool
    {
        return $user->id === $certificate->user_id || $user->can('certificates.view');
    }

    public function create(User $user): bool
    {
        return $user->can('certificates.create');
    }

    public function revoke(User $user, Certificate $certificate): bool
    {
        return $user->can('certificates.revoke');
    }

    public function verify(User $user, Certificate $certificate): bool
    {
        return true; // Public verification
    }
}
