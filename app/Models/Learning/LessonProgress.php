<?php

namespace App\Models\Learning;

use App\Enums\LessonProgressStatus;
use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonProgress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'lesson_id',
        'enrollment_id',
        'status',
        'started_at',
        'completed_at',
        'time_spent_seconds',
        'attempts',
        'best_score',
        'last_attempt_at',
        'payload',
    ];

    protected $casts = [
        'status' => LessonProgressStatus::class,
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'time_spent_seconds' => 'integer',
        'attempts' => 'integer',
        'best_score' => 'integer',
        'last_attempt_at' => 'datetime',
        'payload' => 'array',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    // Scopes
    public function scopeCompleted($query)
    {
        return $query->where('status', LessonProgressStatus::Completed);
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', LessonProgressStatus::InProgress);
    }

    // Methods
    public function markStarted(): void
    {
        if ($this->status === LessonProgressStatus::NotStarted) {
            $this->status = LessonProgressStatus::InProgress;
            $this->started_at = now();
            $this->save();
        }
    }

    public function markCompleted(int $score = 100): void
    {
        $this->status = LessonProgressStatus::Completed;
        $this->completed_at = now();
        $this->best_score = max($this->best_score ?? 0, $score);
        $this->save();

        // Update enrollment progress
        $this->enrollment?->updateProgress();
    }

    public function markFailed(): void
    {
        $this->status = LessonProgressStatus::Failed;
        $this->completed_at = now();
        $this->save();
    }

    public function recordAttempt(int $score = 0, ?array $payload = null): void
    {
        $this->attempts++;
        $this->best_score = max($this->best_score ?? 0, $score);
        $this->last_attempt_at = now();
        if ($payload) {
            $this->payload = array_merge($this->payload ?? [], $payload);
        }
        $this->save();
    }
}
