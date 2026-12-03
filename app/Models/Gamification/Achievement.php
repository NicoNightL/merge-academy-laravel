<?php

namespace App\Models\Gamification;

use App\Enums\AchievementRarity;
use App\Models\Catalog\Section;
use App\Models\Catalog\Track;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Tags\HasTags;

class Achievement extends Model
{
    use HasFactory, HasTags, \Orchid\Screen\AsSource;

    protected $fillable = [
        'code',
        'name',
        'description',
        'icon',
        'rarity',
        'section_id',
        'criteria',
        'xp_reward',
        'is_active',
        'code',
        'name',
        'description',
        'icon',
        'category',
        'condition_type',
        'condition_value',
        'xp_reward',
        'is_secret',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'rarity' => AchievementRarity::class,
        'criteria' => 'array',
        'xp_reward' => 'integer',
        'is_active' => 'boolean',
        'code' => 'string',
        'name' => 'string',
        'description' => 'string',
        'icon' => 'string',
        'category' => 'string', // learning, streak, social, special
        'condition_type' => 'string', // xp_threshold, streak_days, lessons_completed, tracks_completed, etc.
        'condition_value' => 'integer',
        'xp_reward' => 'integer',
        'is_secret' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    protected $tagsType = 'achievements';

    // Relationships
    public function userAchievements(): HasMany
    {
        return $this->hasMany(UserAchievement::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function tracks(): BelongsToMany
    {
        return $this->belongsToMany(Track::class, 'achievement_track')
            ->withTimestamps();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeVisible($query)
    {
        return $query->where('is_secret', false)->where('is_active', true);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    // Methods
    public function checkCondition(User $user): bool
    {
        return match ($this->condition_type) {
            'xp_threshold' => $user->total_xp >= $this->condition_value,
            'streak_days' => $user->current_streak >= $this->condition_value,
            'lessons_completed' => $user->lessonProgress()->where('status', 'completed')->count() >= $this->condition_value,
            'tracks_completed' => $user->enrollments()->where('status', 'completed')->count() >= $this->condition_value,
            default => false,
        };
    }

    public function unlockFor(User $user): ?UserAchievement
    {
        if ($this->checkCondition($user)) {
            return $user->achievements()->firstOrCreate(
                ['achievement_id' => $this->id],
                [
                    'unlocked_at' => now(),
                    'progress' => 100,
                ]
            );
        }

        return null;
    }
}
