<?php

namespace App\Models\Catalog;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class TrackPrerequisite extends Pivot
{
    use HasFactory;

    protected $table = 'track_prerequisites';

    protected $fillable = [
        'track_id',
        'prerequisite_id',
    ];

    public $timestamps = true;

    // Relationships
    public function track()
    {
        return $this->belongsTo(Track::class, 'track_id');
    }

    public function prerequisite()
    {
        return $this->belongsTo(Track::class, 'prerequisite_id');
    }
}
