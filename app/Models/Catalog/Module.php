<?php

namespace App\Models\Catalog;

use App\Models\Learning\Lesson;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends Model
{
    use HasFactory, \Orchid\Screen\AsSource;

    protected $fillable = [
        'track_id',
        'title',
        'description',
        'sort_order',
        'unlock_rule',
        'is_published',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'unlock_rule' => 'array',
        'is_published' => 'boolean',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function track(): BelongsTo
    {
        return $this->belongsTo(Track::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('sort_order');
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    // Methods
    public function isUnlockedFor(User $user): bool
    {
        if (! $this->unlock_rule) {
            return true;
        }

        // Implement unlock logic based on rule
        // Example: { "type": "complete_module", "module_id": 1 }
        // or { "type": "xp_threshold", "section_code": "web", "xp": 1000 }
        return true; // Simplified for now
    }
}
