<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_id',
        'question',
        'explanation',
        'type',
        'sort_order',
        'points',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
        'points' => 'integer',
        'sort_order' => 'integer',
        'question' => 'string',
        'explanation' => 'string',
        'type' => 'string', // single_choice, multiple_choice, true_false, ordering, matching
        'sort_order' => 'integer',
        'points' => 'integer',
        'settings' => 'array',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(QuizOption::class)->orderBy('sort_order');
    }

    public function correctOptions(): HasMany
    {
        return $this->hasMany(QuizOption::class)->where('is_correct', true);
    }

    // Scopes
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    // Methods
    public function getCorrectAnswers(): array
    {
        return $this->correctOptions->pluck('id')->toArray();
    }
}
