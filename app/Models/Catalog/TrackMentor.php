<?php

namespace App\Models\Catalog;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class TrackMentor extends Pivot
{
    use HasFactory;

    protected $table = 'track_mentors';

    protected $fillable = [
        'track_id',
        'user_id',
        'role',
    ];

    public $timestamps = true;

    protected $casts = [
        'role' => 'string', // lead, reviewer, assistant
    ];

    // Relationships
    public function track()
    {
        return $this->belongsTo(Track::class);
    }

    public function mentor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
