<?php

namespace App\Models\Gamification;

use App\Models\Auth\User;
use App\Models\Catalog\Section;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class XpEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'section_id',
        'source_type',
        'source_id',
        'xp_amount',
        'dedupe_key',
        'metadata',
    ];

    protected $casts = [
        'xp_amount' => 'integer',
        'metadata' => 'array',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    // Scopes
    public function scopeBySource($query, string $type, int $id)
    {
        return $query->where('source_type', $type)->where('source_id', $id);
    }

    public function scopeForSection($query, int $sectionId)
    {
        return $query->where('section_id', $sectionId);
    }

    // Methods
    public static function createIfUnique(User $user, Section $section, string $sourceType, int $sourceId, int $xpAmount, array $metadata = []): ?self
    {
        $dedupeKey = "{$sourceType}:{$sourceId}:user:{$user->id}";

        return self::firstOrCreate(
            ['dedupe_key' => $dedupeKey],
            [
                'user_id' => $user->id,
                'section_id' => $section->id,
                'source_type' => $sourceType,
                'source_id' => $sourceId,
                'xp_amount' => $xpAmount,
                'metadata' => $metadata,
            ]
        );
    }
}
