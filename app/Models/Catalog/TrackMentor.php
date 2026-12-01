<?php

namespace App\Models\Catalog;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrackMentor extends Model
{
    protected $table = 'track_mentors';

    protected $fillable = [
        'track_id',
        'user_id',
        'role',
    ];

    public function track(): BelongsTo
    {
        return $this->belongsTo(Track::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
