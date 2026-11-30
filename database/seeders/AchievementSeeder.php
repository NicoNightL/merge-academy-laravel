<?php

namespace Database\Seeders;

use App\Models\Gamification\Achievement;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $achievements = [
            // Learning achievements
            ['code' => 'first-lesson', 'name' => 'Первый шаг', 'description' => 'Завершите первый урок', 'icon' => 'star', 'rarity' => 'common', 'section_id' => null, 'criteria' => json_encode(['type' => 'lessons_completed', 'threshold' => 1]), 'xp_reward' => 50, 'is_active' => true],
            ['code' => 'lessons-10', 'name' => 'Ученик', 'description' => 'Завершите 10 уроков', 'icon' => 'book-open', 'rarity' => 'common', 'section_id' => null, 'criteria' => json_encode(['type' => 'lessons_completed', 'threshold' => 10]), 'xp_reward' => 200, 'is_active' => true],
            ['code' => 'lessons-50', 'name' => 'Знаток', 'description' => 'Завершите 50 уроков', 'icon' => 'graduation-cap', 'rarity' => 'rare', 'section_id' => null, 'criteria' => json_encode(['type' => 'lessons_completed', 'threshold' => 50]), 'xp_reward' => 1000, 'is_active' => true],
            ['code' => 'lessons-100', 'name' => 'Мастер обучения', 'description' => 'Завершите 100 уроков', 'icon' => 'award', 'rarity' => 'epic', 'section_id' => null, 'criteria' => json_encode(['type' => 'lessons_completed', 'threshold' => 100]), 'xp_reward' => 2500, 'is_active' => true],

            // Track completion
            ['code' => 'first-track', 'name' => 'Первый трек', 'description' => 'Завершите первый трек полностью', 'icon' => 'trophy', 'rarity' => 'common', 'section_id' => null, 'criteria' => json_encode(['type' => 'tracks_completed', 'threshold' => 1]), 'xp_reward' => 500, 'is_active' => true],
            ['code' => 'tracks-5', 'name' => 'Коллекционер знаний', 'description' => 'Завершите 5 треков', 'icon' => 'medal', 'rarity' => 'rare', 'section_id' => null, 'criteria' => json_encode(['type' => 'tracks_completed', 'threshold' => 5]), 'xp_reward' => 2000, 'is_active' => true],
            ['code' => 'tracks-10', 'name' => 'Полиглот', 'description' => 'Завершите 10 треков', 'icon' => 'crown', 'rarity' => 'epic', 'section_id' => null, 'criteria' => json_encode(['type' => 'tracks_completed', 'threshold' => 10]), 'xp_reward' => 5000, 'is_active' => true],

            // Streak achievements
            ['code' => 'streak-3', 'name' => 'Начало привычки', 'description' => 'Учитесь 3 дня подряд', 'icon' => 'flame', 'rarity' => 'common', 'section_id' => null, 'criteria' => json_encode(['type' => 'streak_days', 'threshold' => 3]), 'xp_reward' => 100, 'is_active' => true],
            ['code' => 'streak-7', 'name' => 'Неделя дисциплины', 'description' => 'Учитесь 7 дней подряд', 'icon' => 'zap', 'rarity' => 'rare', 'section_id' => null, 'criteria' => json_encode(['type' => 'streak_days', 'threshold' => 7]), 'xp_reward' => 300, 'is_active' => true],
            ['code' => 'streak-30', 'name' => 'Месяц постоянства', 'description' => 'Учитесь 30 дней подряд', 'icon' => 'calendar', 'rarity' => 'epic', 'section_id' => null, 'criteria' => json_encode(['type' => 'streak_days', 'threshold' => 30]), 'xp_reward' => 1500, 'is_active' => true],
            ['code' => 'streak-100', 'name' => 'Железная воля', 'description' => 'Учитесь 100 дней подряд', 'icon' => 'shield', 'rarity' => 'legendary', 'section_id' => null, 'criteria' => json_encode(['type' => 'streak_days', 'threshold' => 100]), 'xp_reward' => 5000, 'is_active' => true],

            // XP achievements
            ['code' => 'xp-1000', 'name' => 'Первые очки', 'description' => 'Накопите 1000 XP', 'icon' => 'coins', 'rarity' => 'common', 'section_id' => null, 'criteria' => json_encode(['type' => 'xp_earned', 'threshold' => 1000]), 'xp_reward' => 100, 'is_active' => true],
            ['code' => 'xp-10000', 'name' => 'Опытный', 'description' => 'Накопите 10 000 XP', 'icon' => 'gem', 'rarity' => 'rare', 'section_id' => null, 'criteria' => json_encode(['type' => 'xp_earned', 'threshold' => 10000]), 'xp_reward' => 500, 'is_active' => true],
            ['code' => 'xp-50000', 'name' => 'Эксперт', 'description' => 'Накопите 50 000 XP', 'icon' => 'diamond', 'rarity' => 'epic', 'section_id' => null, 'criteria' => json_encode(['type' => 'xp_earned', 'threshold' => 50000]), 'xp_reward' => 2000, 'is_active' => true],

            // Quiz achievements
            ['code' => 'quiz-perfect', 'name' => 'Идеальный балл', 'description' => 'Пройдите тест на 100%', 'icon' => 'check-circle', 'rarity' => 'common', 'section_id' => null, 'criteria' => json_encode(['type' => 'quiz_perfect_score', 'threshold' => 1]), 'xp_reward' => 100, 'is_active' => true],
            ['code' => 'quiz-perfect-10', 'name' => 'Гений тестов', 'description' => 'Пройдите 10 тестов на 100%', 'icon' => 'brain', 'rarity' => 'rare', 'section_id' => null, 'criteria' => json_encode(['type' => 'quiz_perfect_score', 'threshold' => 10]), 'xp_reward' => 1000, 'is_active' => true],

            // Social achievements
            ['code' => 'first-comment', 'name' => 'Активный участник', 'description' => 'Оставьте первый комментарий', 'icon' => 'message-circle', 'rarity' => 'common', 'section_id' => null, 'criteria' => json_encode(['type' => 'comments_count', 'threshold' => 1]), 'xp_reward' => 50, 'is_active' => true],
            ['code' => 'helpful-review', 'name' => 'Ментор', 'description' => 'Получите 5 лайков на своих отзывах', 'icon' => 'heart', 'rarity' => 'rare', 'section_id' => null, 'criteria' => json_encode(['type' => 'review_likes', 'threshold' => 5]), 'xp_reward' => 300, 'is_active' => true],

            // Special achievements
            ['code' => 'early-bird', 'name' => 'Ранняя пташка', 'description' => 'Будьте среди первых 100 студентов платформы', 'icon' => 'sunrise', 'rarity' => 'legendary', 'section_id' => null, 'criteria' => json_encode(['type' => 'user_rank', 'threshold' => 100]), 'xp_reward' => 500, 'is_active' => true],
            ['code' => 'night-owl', 'name' => 'Ночная сова', 'description' => 'Завершите урок после полуночи', 'icon' => 'moon', 'rarity' => 'rare', 'section_id' => null, 'criteria' => json_encode(['type' => 'late_night_lesson', 'threshold' => 1]), 'xp_reward' => 100, 'is_active' => true],
        ];

        foreach ($achievements as $achievement) {
            Achievement::updateOrCreate(
                ['code' => $achievement['code']],
                $achievement
            );
        }

        $this->command->info('Achievements seeded successfully.');
    }
}
