<?php

namespace App\Models\Gamification;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserActivityDay extends Model
{
    protected $table = 'user_activity_days';

    protected $fillable = [
        'user_id',
        'date',
        'timezone',
        'xp_earned',
        'lessons_completed',
        'minutes_spent',
    ];

    protected $casts = [
        'date' => 'date',
        'xp_earned' => 'integer',
        'lessons_completed' => 'integer',
        'minutes_spent' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
