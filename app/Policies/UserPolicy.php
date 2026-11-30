<?php

namespace App\Policies;

use App\Models\Auth\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('users.view');
    }

    public function view(User $user, User $model): bool
    {
        return $user->id === $model->id || $user->can('users.view');
    }

    public function create(User $user): bool
    {
        return $user->can('users.create');
    }

    public function update(User $user, User $model): bool
    {
        return $user->id === $model->id || $user->can('users.edit');
    }

    public function delete(User $user, User $model): bool
    {
        return $user->can('users.delete');
    }

    public function impersonate(User $user, User $model): bool
    {
        return $user->can('users.impersonate');
    }
}
