<?php

namespace App\Models\Catalog;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrackPrerequisite extends Model
{
    protected $table = 'track_prerequisites';

    protected $fillable = [
        'track_id',
        'prerequisite_track_id',
    ];

    public function track(): BelongsTo
    {
        return $this->belongsTo(Track::class, 'track_id');
    }

    public function prerequisiteTrack(): BelongsTo
    {
        return $this->belongsTo(Track::class, 'prerequisite_track_id');
    }
}
