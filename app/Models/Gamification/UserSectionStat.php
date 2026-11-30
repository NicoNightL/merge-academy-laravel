<?php

namespace App\Models\Gamification;

use App\Models\Auth\User;
use App\Models\Catalog\Section;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSectionStat extends Model
{
    use HasFactory;

    protected $table = 'user_section_stats';

    protected $fillable = [
        'user_id',
        'section_id',
        'total_xp',
        'level',
        'streak_days',
        'longest_streak',
        'last_activity_at',
        'metadata',
    ];

    protected $casts = [
        'total_xp' => 'integer',
        'level' => 'integer',
        'streak_days' => 'integer',
        'longest_streak' => 'integer',
        'last_activity_at' => 'datetime',
        'metadata' => 'array',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    // Scopes
    public function scopeByLevel($query, int $level)
    {
        return $query->where('level', $level);
    }

    public function scopeOrderedByXp($query)
    {
        return $query->orderByDesc('total_xp');
    }

    // Methods
    public function addXp(int $amount): void
    {
        $this->total_xp += $amount;
        $this->recalculateLevel();
        $this->save();
    }

    public function recalculateLevel(): void
    {
        // Level formula: level = floor(sqrt(total_xp / 100)) + 1
        $this->level = (int) floor(sqrt($this->total_xp / 100)) + 1;
    }

    public function recordActivity(): void
    {
        $today = now()->startOfDay();
        $yesterday = $today->copy()->subDay();

        if ($this->last_activity_at && $this->last_activity_at->isSameDay($yesterday)) {
            $this->streak_days++;
        } elseif (! $this->last_activity_at || ! $this->last_activity_at->isSameDay($today)) {
            $this->streak_days = 1;
        }

        $this->longest_streak = max($this->longest_streak, $this->streak_days);
        $this->last_activity_at = now();
        $this->save();
    }

    public function getXpForNextLevel(): int
    {
        $nextLevel = $this->level + 1;
        $requiredXp = (int) (pow($nextLevel - 1, 2) * 100);

        return max(0, $requiredXp - $this->total_xp);
    }
}
