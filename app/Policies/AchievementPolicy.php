<?php

namespace App\Policies;

use App\Models\Auth\User;
use App\Models\Gamification\Achievement;

class AchievementPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Achievement $achievement): bool
    {
        return $achievement->is_active || $user->can('achievements.view');
    }

    public function create(User $user): bool
    {
        return $user->can('achievements.create');
    }

    public function update(User $user, Achievement $achievement): bool
    {
        return $user->can('achievements.edit');
    }

    public function delete(User $user, Achievement $achievement): bool
    {
        return $user->can('achievements.delete');
    }
}
