<?php

namespace App\Models\Catalog;

use App\Models\Auth\User;
use App\Models\Gamification\UserSectionStat;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Tags\HasTags;

class Section extends Model
{
    use HasFactory, HasTags, \Orchid\Screen\AsSource;

    protected $fillable = [
        'code',
        'name',
        'description',
        'icon',
        'color',
        'settings',
        'sort_order',
        'is_active',
        'code',
        'name',
        'description',
        'icon',
        'color',
        'sort_order',
        'is_active',
        'settings',
    ];

    protected $casts = [
        'icon' => 'string',
        'color' => 'string',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'settings' => 'array',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    protected $tagsType = 'sections';

    // Relationships
    public function tracks(): HasMany
    {
        return $this->hasMany(Track::class)->where('is_published', true)->orderBy('sort_order');
    }

    public function allTracks(): HasMany
    {
        return $this->hasMany(Track::class)->orderBy('sort_order');
    }

    public function userStats(): HasMany
    {
        return $this->hasMany(UserSectionStat::class);
    }

    public function mentors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'track_mentors')
            ->withPivot('track_id', 'role')
            ->withTimestamps();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
