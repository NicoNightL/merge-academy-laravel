<?php

namespace App\Models\Catalog;

use App\Enums\LessonType;
use App\Models\Learning\CodeTask;
use App\Models\Learning\LessonProgress;
use App\Models\Learning\QuizQuestion;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Tags\HasTags;

class Lesson extends Model implements HasMedia
{
    use HasFactory, HasTags, InteractsWithMedia, \Orchid\Screen\AsSource;

    protected $table = 'lessons';

    protected $fillable = [
        'module_id',
        'type',
        'title',
        'slug',
        'description',
        'content',
        'settings',
        'sort_order',
        'is_published',
        'is_free',
        'estimated_minutes',
    ];

    protected $casts = [
        'type' => LessonType::class,
        'content' => 'array',
        'settings' => 'array',
        'is_published' => 'boolean',
        'is_free' => 'boolean',
        'estimated_minutes' => 'integer',
        'sort_order' => 'integer',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function quizQuestions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class);
    }

    public function codeTasks(): HasMany
    {
        return $this->hasMany(CodeTask::class);
    }

    public function getIsQuizAttribute(): bool
    {
        return $this->type === LessonType::QUIZ;
    }

    public function getIsCodeTaskAttribute(): bool
    {
        return $this->type === LessonType::CODE_TASK;
    }

    // Media collections
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('thumbnails')->singleFile();
        $this->addMediaCollection('attachments');
        $this->addMediaCollection('videos');
    }
}
