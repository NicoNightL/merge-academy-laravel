<?php

namespace App\Models\Learning;

use App\Enums\LessonType;
use App\Models\Catalog\Module;
use App\Models\Catalog\Track;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_id',
        'title',
        'description',
        'type',
        'content',
        'video_url',
        'video_duration',
        'sort_order',
        'is_published',
        'is_free_preview',
        'settings',
    ];

    protected $casts = [
        'type' => LessonType::class,
        'content' => 'array',
        'video_url' => 'string',
        'video_duration' => 'integer',
        'sort_order' => 'integer',
        'is_published' => 'boolean',
        'is_free_preview' => 'boolean',
        'settings' => 'array',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function track()
    {
        return $this->module->track();
    }

    public function quizQuestions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('sort_order');
    }

    public function codeTask(): HasMany
    {
        return $this->hasMany(CodeTask::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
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

    public function scopeByType($query, LessonType $type)
    {
        return $query->where('type', $type->value);
    }

    // Methods
    public function getTrack(): ?Track
    {
        return $this->module?->track;
    }

    public function isQuiz(): bool
    {
        return $this->type === LessonType::Quiz;
    }

    public function isCodeTask(): bool
    {
        return $this->type === LessonType::CodeTask;
    }

    public function isInteractive(): bool
    {
        return $this->type->isInteractive();
    }
}
