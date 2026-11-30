<?php

namespace App\Models\Service;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPreference extends Model
{
    use HasFactory;

    protected $table = 'user_preferences';

    protected $primaryKey = 'user_id';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'user_id',
        'creative_category_ids',
        'learning_goals',
        'notifications',
        'ui',
        'privacy',
    ];

    protected $casts = [
        'creative_category_ids' => 'array',
        'learning_goals' => 'array',
        'notifications' => 'array',
        'ui' => 'array',
        'privacy' => 'array',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Methods
    public function getNotificationSetting(string $key, $default = null)
    {
        return $this->notifications[$key] ?? $default;
    }

    public function setNotificationSetting(string $key, $value): void
    {
        $this->notifications = array_merge($this->notifications ?? [], [$key => $value]);
        $this->save();
    }

    public function getUiSetting(string $key, $default = null)
    {
        return $this->ui[$key] ?? $default;
    }

    public function setUiSetting(string $key, $value): void
    {
        $this->ui = array_merge($this->ui ?? [], [$key => $value]);
        $this->save();
    }

    public function getPrivacySetting(string $key, $default = null)
    {
        return $this->privacy[$key] ?? $default;
    }

    public function setPrivacySetting(string $key, $value): void
    {
        $this->privacy = array_merge($this->privacy ?? [], [$key => $value]);
        $this->save();
    }

    public function getDefaultSettings(): array
    {
        return [
            'notifications' => [
                'email' => true,
                'push' => true,
                'telegram' => false,
                'marketing' => true,
                'weekly_digest' => true,
            ],
            'ui' => [
                'theme' => 'system',
                'language' => 'ru',
                'video_quality' => 'auto',
                'code_editor_theme' => 'vs-dark',
            ],
            'privacy' => [
                'show_profile' => true,
                'show_progress' => true,
                'show_certificates' => true,
                'allow_mentor_contact' => false,
            ],
        ];
    }
}
