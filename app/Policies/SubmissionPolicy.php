<?php

namespace App\Policies;

use App\Models\Auth\User;
use App\Models\Learning\Submission;

class SubmissionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('submissions.view');
    }

    public function view(User $user, Submission $submission): bool
    {
        return $user->id === $submission->user_id || $user->can('submissions.view');
    }

    public function run(User $user, Submission $submission): bool
    {
        return $user->id === $submission->user_id && $user->can('submissions.run');
    }

    public function review(User $user, Submission $submission): bool
    {
        return $user->can('submissions.review');
    }

    public function grade(User $user, Submission $submission): bool
    {
        return $user->can('submissions.grade');
    }
}
