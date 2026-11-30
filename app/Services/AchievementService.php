<?php

namespace App\Services;

use App\Models\Auth\User;
use App\Models\Gamification\Achievement;
use App\Models\Gamification\UserAchievement;

class AchievementService
{
    protected XpService $xpService;

    public function __construct(XpService $xpService)
    {
        $this->xpService = $xpService;
    }

    public function checkAndUnlockAchievements(User $user): array
    {
        $unlocked = [];

        $activeAchievements = Achievement::where('is_active', true)
            ->whereDoesntHave('users', fn ($q) => $q->where('user_id', $user->id))
            ->get();

        foreach ($activeAchievements as $achievement) {
            if ($this->evaluateCriteria($user, $achievement->criteria)) {
                $this->unlockAchievement($user, $achievement);
                $unlocked[] = $achievement;
            }
        }

        return $unlocked;
    }

    public function unlockAchievement(User $user, Achievement $achievement): UserAchievement
    {
        $userAchievement = UserAchievement::create([
            'user_id' => $user->id,
            'achievement_id' => $achievement->id,
            'unlocked_at' => now(),
            'progress' => 100,
        ]);

        // Award XP for achievement
        if ($achievement->xp_reward > 0) {
            $this->xpService->awardXp(
                $user,
                $achievement->section_id ?? 'global',
                $achievement->xp_reward,
                'achievement_unlocked',
                "achievement_{$achievement->id}_$user->id",
                ['achievement_id' => $achievement->id]
            );
        }

        return $userAchievement;
    }

    public function getProgress(User $user, Achievement $achievement): int
    {
        if (! $achievement->criteria || ! isset($achievement->criteria['type'])) {
            return 0;
        }

        return match ($achievement->criteria['type']) {
            'lessons_completed' => $this->getLessonsCompletedProgress($user, $achievement->criteria['threshold'] ?? 0),
            'tracks_completed' => $this->getTracksCompletedProgress($user, $achievement->criteria['threshold'] ?? 0),
            'streak_days' => $this->getStreakDaysProgress($user, $achievement->criteria['threshold'] ?? 0),
            'xp_earned' => $this->getXpEarnedProgress($user, $achievement->criteria['threshold'] ?? 0),
            'quiz_perfect_score' => $this->getQuizPerfectScoreProgress($user, $achievement->criteria['threshold'] ?? 0),
            'comments_count' => $this->getCommentsCountProgress($user, $achievement->criteria['threshold'] ?? 0),
            'review_likes' => $this->getReviewLikesProgress($user, $achievement->criteria['threshold'] ?? 0),
            'user_rank' => $this->getUserRankProgress($user, $achievement->criteria['threshold'] ?? 0),
            'late_night_lesson' => $this->getLateNightLessonProgress($user, $achievement->criteria['threshold'] ?? 0),
            default => 0,
        };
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
        // Would need a likes relationship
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
        return false;
    }

    // Progress getters (0-100)
    protected function getLessonsCompletedProgress(User $user, int $threshold): int
    {
        if ($threshold === 0) {
            return 100;
        }
        $count = $user->lessonProgress()->where('status', 'completed')->count();

        return min(100, round(($count / $threshold) * 100));
    }

    protected function getTracksCompletedProgress(User $user, int $threshold): int
    {
        if ($threshold === 0) {
            return 100;
        }
        $count = $user->enrollments()->where('status', 'completed')->count();

        return min(100, round(($count / $threshold) * 100));
    }

    protected function getStreakDaysProgress(User $user, int $threshold): int
    {
        if ($threshold === 0) {
            return 100;
        }
        $streak = $user->sectionStats()->max('streak_days') ?? 0;

        return min(100, round(($streak / $threshold) * 100));
    }

    protected function getXpEarnedProgress(User $user, int $threshold): int
    {
        if ($threshold === 0) {
            return 100;
        }
        $xp = $user->sectionStats()->sum('total_xp');

        return min(100, round(($xp / $threshold) * 100));
    }

    protected function getQuizPerfectScoreProgress(User $user, int $threshold): int
    {
        if ($threshold === 0) {
            return 100;
        }
        $count = $user->submissions()
            ->whereHas('lesson', fn ($q) => $q->where('type', 'quiz'))
            ->where('score', 100)
            ->count();

        return min(100, round(($count / $threshold) * 100));
    }

    protected function getCommentsCountProgress(User $user, int $threshold): int
    {
        if ($threshold === 0) {
            return 100;
        }
        $count = $user->comments()->count();

        return min(100, round(($count / $threshold) * 100));
    }

    protected function getReviewLikesProgress(User $user, int $threshold): int
    {
        return 0;
    }

    protected function getUserRankProgress(User $user, int $threshold): int
    {
        if ($threshold === 0) {
            return 100;
        }
        $rank = User::where('id', '<=', $user->id)->count();

        return min(100, round(($threshold / $rank) * 100));
    }

    protected function getLateNightLessonProgress(User $user, int $threshold): int
    {
        return 0;
    }

    public function getUserAchievements(User $user): array
    {
        return $user->achievements()
            ->with('section')
            ->get()
            ->map(function ($achievement) {
                return [
                    'achievement' => $achievement,
                    'unlocked_at' => $achievement->pivot->unlocked_at,
                    'progress' => 100,
                ];
            })
            ->toArray();
    }

    public function getAvailableAchievements(User $user): array
    {
        $unlockedIds = $user->achievements()->pluck('achievements.id')->toArray();

        return Achievement::where('is_active', true)
            ->whereNotIn('id', $unlockedIds)
            ->with('section')
            ->get()
            ->map(function ($achievement) use ($user) {
                return [
                    'achievement' => $achievement,
                    'progress' => $this->getProgress($user, $achievement),
                    'unlocked' => false,
                ];
            })
            ->toArray();
    }
}
