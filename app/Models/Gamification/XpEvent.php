<?php

namespace App\Models\Gamification;

use App\Models\Auth\User;
use App\Models\Catalog\Section;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class XpEvent extends Model
{
    protected $table = 'xp_events';

    protected $fillable = [
        'user_id',
        'section_id',
        'source_type',
        'source_id',
        'xp_amount',
        'dedupe_key',
        'meta',
    ];

    protected $casts = [
        'xp_amount' => 'integer',
        'meta' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }
}
