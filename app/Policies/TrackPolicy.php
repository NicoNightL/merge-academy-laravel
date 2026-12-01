<?php

namespace App\Policies;

use App\Models\Auth\User;
use App\Models\Catalog\Track;

class TrackPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Track $track): bool
    {
        if (! $track->is_published) {
            return $user !== null && $user->can('tracks.view');
        }

        return true;
    }

    public function create(?User $user): bool
    {
        return $user !== null && $user->can('tracks.create');
    }

    public function update(?User $user, Track $track): bool
    {
        return $user !== null && $user->can('tracks.edit');
    }

    public function delete(?User $user, Track $track): bool
    {
        return $user !== null && $user->can('tracks.delete');
    }

    public function publish(?User $user, Track $track): bool
    {
        return $user !== null && $user->can('tracks.publish');
    }

    public function reorder(?User $user): bool
    {
        return $user !== null && $user->can('tracks.reorder');
    }

    public function enroll(?User $user, Track $track): bool
    {
        if (! $track->is_published) {
            return false;
        }
        if ($track->is_free) {
            return true;
        }

        return $user !== null && $user->can('enrollments.create');
    }
}
