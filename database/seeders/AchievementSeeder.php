<?php

namespace Database\Seeders;

use App\Enums\AchievementRarity;
use App\Models\Gamification\Achievement;
use App\Models\Catalog\Section;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $programming = Section::where('code', 'programming')->first();
        $design = Section::where('code', 'design')->first();
        $gamedev = Section::where('code', 'gamedev')->first();

        $achievements = [
            // Global achievements
            [
                'code' => 'WELCOME',
                'name' => 'Welcome to Merge Academy',
                'description' => 'Create your account and start learning',
                'icon' => 'bi-house-door',
                'rarity' => AchievementRarity::COMMON,
                'section_id' => null,
                'criteria' => ['type' => 'account_created'],
                'xp_reward' => 50,
                'is_active' => true,
            ],
            [
                'code' => 'FIRST_LESSON',
                'name' => 'First Steps',
                'description' => 'Complete your first lesson',
                'icon' => 'bi-footprint',
                'rarity' => AchievementRarity::COMMON,
                'section_id' => null,
                'criteria' => ['type' => 'lessons_completed', 'threshold' => 1],
                'xp_reward' => 100,
                'is_active' => true,
            ],
            [
                'code' => 'LEARNER_10',
                'name' => 'Dedicated Learner',
                'description' => 'Complete 10 lessons',
                'icon' => 'bi-book',
                'rarity' => AchievementRarity::UNCOMMON,
                'section_id' => null,
                'criteria' => ['type' => 'lessons_completed', 'threshold' => 10],
                'xp_reward' => 500,
                'is_active' => true,
            ],
            [
                'code' => 'LEARNER_50',
                'name' => 'Knowledge Seeker',
                'description' => 'Complete 50 lessons',
                'icon' => 'bi-book-half',
                'rarity' => AchievementRarity::RARE,
                'section_id' => null,
                'criteria' => ['type' => 'lessons_completed', 'threshold' => 50],
                'xp_reward' => 2000,
                'is_active' => true,
            ],
            [
                'code' => 'STREAK_7',
                'name' => 'Week Warrior',
                'description' => 'Maintain a 7-day learning streak',
                'icon' => 'bi-calendar-week',
                'rarity' => AchievementRarity::UNCOMMON,
                'section_id' => null,
                'criteria' => ['type' => 'streak_days', 'threshold' => 7],
                'xp_reward' => 300,
                'is_active' => true,
            ],
            [
                'code' => 'STREAK_30',
                'name' => 'Monthly Master',
                'description' => 'Maintain a 30-day learning streak',
                'icon' => 'bi-calendar-month',
                'rarity' => AchievementRarity::EPIC,
                'section_id' => null,
                'criteria' => ['type' => 'streak_days', 'threshold' => 30],
                'xp_reward' => 2000,
                'is_active' => true,
            ],
            [
                'code' => 'FIRST_TRACK',
                'name' => 'Track Finisher',
                'description' => 'Complete your first track',
                'icon' => 'bi-flag-fill',
                'rarity' => AchievementRarity::RARE,
                'section_id' => null,
                'criteria' => ['type' => 'tracks_completed', 'threshold' => 1],
                'xp_reward' => 1000,
                'is_active' => true,
            ],
            [
                'code' => 'PERFECT_QUIZ',
                'name' => 'Quiz Master',
                'description' => 'Score 100% on a quiz',
                'icon' => 'bi-100-circle',
                'rarity' => AchievementRarity::UNCOMMON,
                'section_id' => null,
                'criteria' => ['type' => 'perfect_quiz_score'],
                'xp_reward' => 200,
                'is_active' => true,
            ],
            [
                'code' => 'CODE_NINJA',
                'name' => 'Code Ninja',
                'description' => 'Solve 25 code tasks',
                'icon' => 'bi-terminal',
                'rarity' => AchievementRarity::RARE,
                'section_id' => null,
                'criteria' => ['type' => 'code_tasks_solved', 'threshold' => 25],
                'xp_reward' => 1500,
                'is_active' => true,
            ],
            [
                'code' => 'FIRST_CERTIFICATE',
                'name' => 'Certified',
                'description' => 'Earn your first certificate',
                'icon' => 'bi-award',
                'rarity' => AchievementRarity::RARE,
                'section_id' => null,
                'criteria' => ['type' => 'certificates_earned', 'threshold' => 1],
                'xp_reward' => 500,
                'is_active' => true,
            ],
            // Section-specific achievements
            [
                'code' => 'PYTHON_BEGINNER',
                'name' => 'Python Beginner',
                'description' => 'Complete Python Basics track',
                'icon' => 'bi-filetype-py',
                'rarity' => AchievementRarity::UNCOMMON,
                'section_id' => $programming?->id,
                'criteria' => ['type' => 'track_completed', 'track_slug' => 'python-basics'],
                'xp_reward' => 500,
                'is_active' => true,
            ],
            [
                'code' => 'WEB_DESIGNER',
                'name' => 'Web Designer',
                'description' => 'Complete Web Design Fundamentals track',
                'icon' => 'bi-browser-chrome',
                'rarity' => AchievementRarity::UNCOMMON,
                'section_id' => $design?->id,
                'criteria' => ['type' => 'track_completed', 'track_slug' => 'web-design-fundamentals'],
                'xp_reward' => 500,
                'is_active' => true,
            ],
            [
                'code' => 'UNITY_EXPLORER',
                'name' => 'Unity Explorer',
                'description' => 'Complete Unity Game Dev Intro quest',
                'icon' => 'bi-controller',
                'rarity' => AchievementRarity::RARE,
                'section_id' => $gamedev?->id,
                'criteria' => ['type' => 'track_completed', 'track_slug' => 'unity-game-dev-intro'],
                'xp_reward' => 1000,
                'is_active' => true,
            ],
            [
                'code' => 'LEGENDARY_LEARNER',
                'name' => 'Legendary Learner',
                'description' => 'Complete all tracks in all sections',
                'icon' => 'bi-star-fill',
                'rarity' => AchievementRarity::LEGENDARY,
                'section_id' => null,
                'criteria' => ['type' => 'all_tracks_completed'],
                'xp_reward' => 10000,
                'is_active' => true,
            ],
        ];

        foreach ($achievements as $achievement) {
            Achievement::updateOrCreate(
                ['code' => $achievement['code']],
                $achievement
            );
        }

        $this->command->info('Achievements seeded: ' . count($achievements));
    }
}
