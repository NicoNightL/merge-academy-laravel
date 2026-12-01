<?php

namespace App\Policies;

use App\Models\Auth\User;

class UserPolicy
{
    public function viewAny(?User $user): bool
    {
        return $user !== null && $user->can('view users');
    }

    public function view(?User $user, User $model): bool
    {
        if ($user === null) {
            return false;
        }

        return $user->id === $model->id || $user->can('view users');
    }

    public function create(?User $user): bool
    {
        return $user !== null && $user->can('create users');
    }

    public function update(?User $user, User $model): bool
    {
        if ($user === null) {
            return false;
        }

        return $user->id === $model->id || $user->can('edit users');
    }

    public function delete(?User $user, User $model): bool
    {
        return $user !== null && $user->can('delete users');
    }

    public function impersonate(?User $user, User $model): bool
    {
        return $user !== null && $user->can('manage roles');
    }
}
