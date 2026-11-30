<?php

namespace App\Models\Catalog;

use App\Enums\TrackKind;
use App\Models\Auth\User;
use App\Models\Gamification\Achievement;
use App\Models\Learning\Enrollment;
use App\Models\Learning\Module;
use App\Models\Service\Certificate;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Tags\HasTags;

class Track extends Model
{
    use HasFactory, HasTags;

    protected $fillable = [
        'section_id',
        'code',
        'title',
        'description',
        'short_description',
        'kind',
        'cover_image',
        'estimated_hours',
        'difficulty',
        'is_published',
        'is_free',
        'price_minor',
        'currency',
        'sort_order',
        'settings',
        'published_at',
    ];

    protected $casts = [
        'kind' => TrackKind::class,
        'cover_image' => 'string',
        'estimated_hours' => 'integer',
        'difficulty' => 'integer',
        'is_published' => 'boolean',
        'is_free' => 'boolean',
        'price_minor' => 'integer',
        'currency' => 'string',
        'sort_order' => 'integer',
        'settings' => 'array',
        'published_at' => 'datetime',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    protected $tagsType = 'tracks';

    // Relationships
    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class)->orderBy('sort_order');
    }

    public function prerequisites(): BelongsToMany
    {
        return $this->belongsToMany(Track::class, 'track_prerequisites', 'track_id', 'prerequisite_id')
            ->withTimestamps();
    }

    public function dependentTracks(): BelongsToMany
    {
        return $this->belongsToMany(Track::class, 'track_prerequisites', 'prerequisite_id', 'track_id')
            ->withTimestamps();
    }

    public function mentors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'track_mentors')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function achievements(): BelongsToMany
    {
        return $this->belongsToMany(Achievement::class, 'achievement_track')
            ->withTimestamps();
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('is_published', true)->whereNotNull('published_at');
    }

    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }

    public function scopePaid($query)
    {
        return $query->where('is_free', false);
    }

    public function scopeByKind($query, TrackKind $kind)
    {
        return $query->where('kind', $kind->value);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    // Accessors
    public function getFormattedPriceAttribute(): string
    {
        if ($this->is_free || $this->price_minor === 0) {
            return 'Бесплатно';
        }

        return number_format($this->price_minor / 100, 0, ',', ' ').' '.strtoupper($this->currency);
    }

    public function getTotalLessonsCountAttribute(): int
    {
        return $this->modules()->withCount('lessons')->get()->sum('lessons_count');
    }
}
