<?php

namespace App\Policies;

use App\Models\Auth\User;
use App\Models\Learning\CodeTask;

class CodeTaskPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, CodeTask $codeTask): bool
    {
        $lesson = $codeTask->lesson;
        if (! $lesson->is_published) {
            return $user->can('code-tasks.view');
        }
        $enrollment = $user->enrollments()
            ->where('track_id', $lesson->module->track_id)
            ->where('status', 'active')
            ->first();

        return $enrollment !== null || $user->can('code-tasks.view');
    }

    public function create(User $user): bool
    {
        return $user->can('code-tasks.create');
    }

    public function update(User $user, CodeTask $codeTask): bool
    {
        return $user->can('code-tasks.edit');
    }

    public function delete(User $user, CodeTask $codeTask): bool
    {
        return $user->can('code-tasks.delete');
    }

    public function run(User $user, CodeTask $codeTask): bool
    {
        $lesson = $codeTask->lesson;
        $enrollment = $user->enrollments()
            ->where('track_id', $lesson->module->track_id)
            ->where('status', 'active')
            ->first();

        return $enrollment !== null || $user->can('code-tasks.run');
    }
}
