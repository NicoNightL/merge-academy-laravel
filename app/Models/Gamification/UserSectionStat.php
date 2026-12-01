<?php

namespace App\Models\Gamification;

use App\Models\Auth\User;
use App\Models\Catalog\Section;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSectionStat extends Model
{
    protected $table = 'user_section_stats';

    protected $fillable = [
        'user_id',
        'section_id',
        'total_xp',
        'streak_days',
        'last_activity_at',
    ];

    protected $casts = [
        'last_activity_at' => 'datetime',
        'total_xp' => 'integer',
        'streak_days' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    // Compute level from XP using section settings formula
    public function getLevelAttribute(): int
    {
        if (! $this->section) {
            return 1;
        }

        $formula = $this->section->settings['level_formula'] ?? 'sqrt';
        $xp = $this->total_xp;

        return match ($formula) {
            'linear' => max(1, (int) ($xp / 1000)),
            'sqrt' => max(1, (int) sqrt($xp / 100)),
            'log' => max(1, (int) (log($xp + 1) * 10)),
            default => max(1, (int) sqrt($xp / 100)),
        };
    }
}
