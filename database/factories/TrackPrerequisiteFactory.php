<?php

namespace Database\Factories;

use App\Models\Catalog\Track;
use App\Models\Catalog\TrackPrerequisite;
use Illuminate\Database\Eloquent\Factories\Factory;

class TrackPrerequisiteFactory extends Factory
{
    protected $model = TrackPrerequisite::class;

    public function definition(): array
    {
        return [
            'track_id' => Track::factory(),
            'prerequisite_id' => Track::factory(),
        ];
    }
}
