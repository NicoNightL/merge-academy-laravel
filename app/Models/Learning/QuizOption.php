<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id',
        'text',
        'is_correct',
        'sort_order',
        'feedback',
    ];

    protected $casts = [
        'text' => 'string',
        'is_correct' => 'boolean',
        'sort_order' => 'integer',
        'feedback' => 'string',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function question(): BelongsTo
    {
        return $this->belongsTo(QuizQuestion::class);
    }

    // Scopes
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    public function scopeCorrect($query)
    {
        return $query->where('is_correct', true);
    }
}
