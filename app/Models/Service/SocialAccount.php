<?php

namespace App\Models\Service;

use App\Enums\SocialProvider;
use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'provider',
        'provider_user_id',
        'email',
        'name',
        'avatar_url',
        'access_token',
        'refresh_token',
        'token_expires_at',
        'metadata',
    ];

    protected $casts = [
        'provider' => SocialProvider::class,
        'provider_user_id' => 'string',
        'email' => 'string',
        'name' => 'string',
        'avatar_url' => 'string',
        'access_token' => 'encrypted',
        'refresh_token' => 'encrypted',
        'token_expires_at' => 'datetime',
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
    public function scopeByProvider($query, SocialProvider $provider)
    {
        return $query->where('provider', $provider->value);
    }

    // Methods
    public function isTokenExpired(): bool
    {
        return $this->token_expires_at && $this->token_expires_at->isPast();
    }

    public function updateTokens(string $accessToken, ?string $refreshToken = null, ?int $expiresIn = null): void
    {
        $this->access_token = $accessToken;
        if ($refreshToken) {
            $this->refresh_token = $refreshToken;
        }
        if ($expiresIn) {
            $this->token_expires_at = now()->addSeconds($expiresIn);
        }
        $this->save();
    }
}
