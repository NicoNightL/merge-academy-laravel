<?php

namespace App\Models\Learning;

use App\Enums\LessonProgressStatus;
use App\Models\Catalog\Lesson;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonProgress extends Model
{
    protected $table = 'lesson_progress';

    protected $fillable = [
        'enrollment_id',
        'lesson_id',
        'status',
        'started_at',
        'completed_at',
        'score',
        'time_spent',
        'meta',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'score' => 'integer',
        'time_spent' => 'integer',
        'meta' => 'array',
        'status' => LessonProgressStatus::class,
    ];

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function getIsCompletedAttribute(): bool
    {
        return $this->status === LessonProgressStatus::COMPLETED;
    }
}
