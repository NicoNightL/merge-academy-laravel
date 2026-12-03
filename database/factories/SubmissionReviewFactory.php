<?php

namespace Database\Factories;

use App\Models\Auth\User;
use App\Models\Learning\Submission;
use App\Models\Learning\SubmissionReview;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubmissionReviewFactory extends Factory
{
    protected $model = SubmissionReview::class;

    public function definition(): array
    {
        return [
            'submission_id' => Submission::factory(),
            'reviewer_id' => User::factory(),
            'score' => fake()->numberBetween(0, 100),
            'feedback' => fake()->paragraph(),
            'status' => 'approved',
            'reviewed_at' => now(),
        ];
    }
}
