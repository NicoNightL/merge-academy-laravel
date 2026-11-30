<?php

namespace App\Policies;

use App\Models\Auth\User;
use App\Models\Catalog\Section;

class SectionPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Section $section): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->can('sections.create');
    }

    public function update(User $user, Section $section): bool
    {
        return $user->can('sections.edit');
    }

    public function delete(User $user, Section $section): bool
    {
        return $user->can('sections.delete');
    }

    public function reorder(User $user): bool
    {
        return $user->can('sections.reorder');
    }
}
