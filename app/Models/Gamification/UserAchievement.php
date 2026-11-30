<?php

namespace App\Models\Gamification;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAchievement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'achievement_id',
        'unlocked_at',
        'progress',
    ];

    protected $casts = [
        'unlocked_at' => 'datetime',
        'progress' => 'integer',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function achievement(): BelongsTo
    {
        return $this->belongsTo(Achievement::class);
    }

    // Scopes
    public function scopeUnlocked($query)
    {
        return $query->whereNotNull('unlocked_at');
    }

    public function scopeInProgress($query)
    {
        return $query->whereNull('unlocked_at')->where('progress', '>', 0);
    }

    // Methods
    public function updateProgress(int $progress): void
    {
        $this->progress = min(100, max(0, $progress));
        if ($this->progress >= 100 && ! $this->unlocked_at) {
            $this->unlocked_at = now();
        }
        $this->save();
    }

    public function isUnlocked(): bool
    {
        return $this->unlocked_at !== null;
    }
}
