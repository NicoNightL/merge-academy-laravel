<?php

namespace App\Policies;

use App\Models\Auth\User;
use App\Models\Learning\QuizQuestion;

class QuizQuestionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('quiz-questions.view');
    }

    public function view(User $user, QuizQuestion $question): bool
    {
        return $user->can('quiz-questions.view');
    }

    public function create(User $user): bool
    {
        return $user->can('quiz-questions.create');
    }

    public function update(User $user, QuizQuestion $question): bool
    {
        return $user->can('quiz-questions.edit');
    }

    public function delete(User $user, QuizQuestion $question): bool
    {
        return $user->can('quiz-questions.delete');
    }
}
