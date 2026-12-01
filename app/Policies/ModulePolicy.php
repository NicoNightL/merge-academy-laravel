<?php

namespace App\Policies;

use App\Models\Auth\User;
use App\Models\Catalog\Module;

class ModulePolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Module $module): bool
    {
        if (! $module->is_published) {
            return $user !== null && $user->can('modules.view');
        }
        if ($user === null) {
            return true;
        }
        $enrollment = $user->enrollments()
            ->where('track_id', $module->track_id)
            ->where('status', 'active')
            ->first();

        return $enrollment !== null || $user->can('modules.view');
    }

    public function create(?User $user): bool
    {
        return $user !== null && $user->can('modules.create');
    }

    public function update(?User $user, Module $module): bool
    {
        return $user !== null && $user->can('modules.edit');
    }

    public function delete(?User $user, Module $module): bool
    {
        return $user !== null && $user->can('modules.delete');
    }

    public function reorder(?User $user): bool
    {
        return $user !== null && $user->can('modules.reorder');
    }
}
