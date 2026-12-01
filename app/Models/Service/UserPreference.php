<?php

namespace App\Models\Service;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPreference extends Model
{
    protected $table = 'user_preferences';

    protected $fillable = [
        'user_id',
        'creative_category_ids',
        'learning_goals',
        'notifications',
        'ui_preferences',
        'privacy_preferences',
    ];

    protected $casts = [
        'creative_category_ids' => 'array',
        'learning_goals' => 'array',
        'notifications' => 'array',
        'ui_preferences' => 'array',
        'privacy_preferences' => 'array',
    ];

    protected $attributes = [
        'creative_category_ids' => '[]',
        'learning_goals' => '[]',
        'notifications' => '{"email":true,"push":true,"telegram":false}',
        'ui_preferences' => '{"theme":"system","language":"ru"}',
        'privacy_preferences' => '{"profile_visible":true,"progress_visible":true}',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
