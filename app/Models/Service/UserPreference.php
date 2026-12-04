<?php

namespace App\Models\Service;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPreference extends Model
{
    protected $table = 'user_preferences';

    protected $primaryKey = 'user_id';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'creative_category_ids',
        'learning_goals',
        'bio',
        'timezone',
        'two_factor_enabled',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'notifications',
        'ui',
        'privacy',
    ];

    protected $casts = [
        'creative_category_ids' => 'array',
        'learning_goals' => 'array',
        'two_factor_enabled' => 'boolean',
        'two_factor_recovery_codes' => 'array',
        'notifications' => 'array',
        'ui' => 'array',
        'privacy' => 'array',
    ];

    protected $attributes = [
        'creative_category_ids' => '[]',
        'learning_goals' => '[]',
        'notifications' => '{"email":true,"push":true,"telegram":false,"marketing":true,"weekly_digest":true}',
        'ui' => '{"theme":"system","language":"ru","video_quality":"auto","code_editor_theme":"vs-dark","compact_mode":false,"animations":true}',
        'privacy' => '{"profile_visible":true,"progress_visible":true,"show_certificates":true,"allow_mentor_contact":false}',
        'two_factor_enabled' => false,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
