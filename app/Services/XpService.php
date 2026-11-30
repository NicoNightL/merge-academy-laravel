<?php

namespace App\Services;

use App\Models\Auth\User;
use App\Models\Gamification\Achievement;
use App\Models\Gamification\UserAchievement;
use App\Models\Gamification\UserActivityDay;
use App\Models\Gamification\UserSectionStat;
use App\Models\Gamification\XpEvent;
use Illuminate\Support\Carbon;

class XpService
{
    public function awardXp(User $user, string $sectionId, int $amount, string $eventType, string $dedupeKey, array $metadata = []): XpEvent
    {
        // Check for duplicate
        $existing = XpEvent::where('dedupe_key', $dedupeKey)->first();
        if ($existing) {
            return $existing;
        }

        $xpEvent = XpEvent::create([
            'user_id' => $user->id,
            'section_id' => $sectionId,
            'amount' => $amount,
            'event_type' => $eventType,
            'dedupe_key' => $dedupeKey,
            'metadata' => $metadata,
        ]);

        // Update section stats
        $this->updateSectionStats($user, $sectionId, $amount);

        // Update activity day
        $this->updateActivityDay($user);

        // Check achievements
        $this->checkAchievements($user);

        return $xpEvent;
    }

    protected function updateSectionStats(User $user, string $sectionId, int $amount): void
    {
        $stat = UserSectionStat::firstOrCreate(
            ['user_id' => $user->id, 'section_id' => $sectionId],
            ['total_xp' => 0, 'streak_days' => 0, 'last_activity_date' => null]
        );

        $stat->increment('total_xp', $amount);

        // Recalculate streak
        $this->recalculateStreak($stat);
    }

    protected function updateActivityDay(User $user): void
    {
        $today = Carbon::today($user->timezone ?? 'UTC')->format('Y-m-d');

        UserActivityDay::firstOrCreate(
            ['user_id' => $user->id, 'date' => $today],
            ['activities_count' => 0]
        )->increment('activities_count');
    }

    protected function recalculateStreak(UserSectionStat $stat): void
    {
        $activityDays = UserActivityDay::where('user_id', $stat->user_id)
            ->orderByDesc('date')
            ->pluck('date')
            ->toArray();

        $streak = 0;
        $currentDate = Carbon::today()->format('Y-m-d');

        foreach ($activityDays as $date) {
            if ($date === $currentDate || $date === Carbon::parse($currentDate)->subDay()->format('Y-m-d')) {
                $streak++;
                $currentDate = Carbon::parse($date)->subDay()->format('Y-m-d');
            } else {
                break;
            }
        }

        $stat->update([
            'streak_days' => $streak,
            'last_activity_date' => Carbon::today(),
        ]);
    }

    protected function checkAchievements(User $user): void
    {
        $activeAchievements = Achievement::where('is_active', true)->get();

        foreach ($activeAchievements as $achievement) {
            if ($user->achievements()->where('achievement_id', $achievement->id)->exists()) {
                continue;
            }

            if ($this->evaluateCriteria($user, $achievement->criteria)) {
                UserAchievement::create([
                    'user_id' => $user->id,
                    'achievement_id' => $achievement->id,
                    'unlocked_at' => now(),
                    'progress' => 100,
                ]);

                // Award XP for achievement
                if ($achievement->xp_reward > 0) {
                    $this->awardXp(
                        $user,
                        $achievement->section_id ?? 'global',
                        $achievement->xp_reward,
                        'achievement_unlocked',
                        "achievement_{$achievement->id}_$user->id",
                        ['achievement_id' => $achievement->id]
                    );
                }
            }
        }
    }

    protected function evaluateCriteria(User $user, ?array $criteria): bool
    {
        if (! $criteria || ! isset($criteria['type'])) {
            return false;
        }

        return match ($criteria['type']) {
            'lessons_completed' => $this->checkLessonsCompleted($user, $criteria['threshold'] ?? 0),
            'tracks_completed' => $this->checkTracksCompleted($user, $criteria['threshold'] ?? 0),
            'streak_days' => $this->checkStreakDays($user, $criteria['threshold'] ?? 0),
            'xp_earned' => $this->checkXpEarned($user, $criteria['threshold'] ?? 0),
            'quiz_perfect_score' => $this->checkQuizPerfectScore($user, $criteria['threshold'] ?? 0),
            'comments_count' => $this->checkCommentsCount($user, $criteria['threshold'] ?? 0),
            'review_likes' => $this->checkReviewLikes($user, $criteria['threshold'] ?? 0),
            'user_rank' => $this->checkUserRank($user, $criteria['threshold'] ?? 0),
            'late_night_lesson' => $this->checkLateNightLesson($user, $criteria['threshold'] ?? 0),
            default => false,
        };
    }

    protected function checkLessonsCompleted(User $user, int $threshold): bool
    {
        return $user->lessonProgress()
            ->where('status', 'completed')
            ->count() >= $threshold;
    }

    protected function checkTracksCompleted(User $user, int $threshold): bool
    {
        return $user->enrollments()
            ->where('status', 'completed')
            ->count() >= $threshold;
    }

    protected function checkStreakDays(User $user, int $threshold): bool
    {
        return $user->sectionStats()->max('streak_days') >= $threshold;
    }

    protected function checkXpEarned(User $user, int $threshold): bool
    {
        return $user->sectionStats()->sum('total_xp') >= $threshold;
    }

    protected function checkQuizPerfectScore(User $user, int $threshold): bool
    {
        $perfectCount = $user->submissions()
            ->whereHas('lesson', fn ($q) => $q->where('type', 'quiz'))
            ->where('score', 100)
            ->count();

        return $perfectCount >= $threshold;
    }

    protected function checkCommentsCount(User $user, int $threshold): bool
    {
        return $user->comments()->count() >= $threshold;
    }

    protected function checkReviewLikes(User $user, int $threshold): bool
    {
        // This would need a likes relationship on reviews
        return false;
    }

    protected function checkUserRank(User $user, int $threshold): bool
    {
        $rank = User::where('id', '<=', $user->id)->count();

        return $rank <= $threshold;
    }

    protected function checkLateNightLesson(User $user, int $threshold): bool
    {
        // Check if user completed any lesson after midnight
        return false; // Placeholder
    }

    public function getUserLevel(int $totalXp): int
    {
        // Level formula: level = floor(sqrt(xp / 100)) + 1
        return max(1, floor(sqrt($totalXp / 100)) + 1);
    }

    public function getXpForNextLevel(int $currentLevel): int
    {
        // XP needed for next level: (level)^2 * 100
        return pow($currentLevel, 2) * 100;
    }
}
