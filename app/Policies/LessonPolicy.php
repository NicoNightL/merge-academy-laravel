<?php

namespace App\Policies;

use App\Models\Auth\User;
use App\Models\Learning\Lesson;

class LessonPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Lesson $lesson): bool
    {
        if (! $lesson->is_published) {
            return $user->can('lessons.view');
        }
        if ($lesson->is_free_preview) {
            return true;
        }
        // Check if user is enrolled in the track
        $enrollment = $user->enrollments()
            ->where('track_id', $lesson->module->track_id)
            ->where('status', 'active')
            ->first();

        return $enrollment !== null || $user->can('lessons.view');
    }

    public function create(User $user): bool
    {
        return $user->can('lessons.create');
    }

    public function update(User $user, Lesson $lesson): bool
    {
        return $user->can('lessons.edit');
    }

    public function delete(User $user, Lesson $lesson): bool
    {
        return $user->can('lessons.delete');
    }

    public function reorder(User $user): bool
    {
        return $user->can('lessons.reorder');
    }
}
