<?php

namespace App\Models\Gamification;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserActivityDay extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'activity_date',
        'timezone',
        'xp_earned',
        'lessons_completed',
        'submissions_count',
        'metadata',
    ];

    protected $casts = [
        'activity_date' => 'date',
        'timezone' => 'string',
        'xp_earned' => 'integer',
        'lessons_completed' => 'integer',
        'submissions_count' => 'integer',
        'metadata' => 'array',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeForDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('activity_date', [$startDate, $endDate]);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Methods
    public static function recordActivity(User $user, int $xpEarned = 0, int $lessonsCompleted = 0, int $submissionsCount = 0): void
    {
        $timezone = $user->preferences?->ui['timezone'] ?? 'UTC';
        $today = now($timezone)->startOfDay();

        $record = self::firstOrCreate(
            ['user_id' => $user->id, 'activity_date' => $today, 'timezone' => $timezone],
            [
                'xp_earned' => 0,
                'lessons_completed' => 0,
                'submissions_count' => 0,
            ]
        );

        $record->increment('xp_earned', $xpEarned);
        $record->increment('lessons_completed', $lessonsCompleted);
        $record->increment('submissions_count', $submissionsCount);
    }
}
