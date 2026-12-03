<?php

namespace App\Models\Learning;

use App\Enums\EnrollmentStatus;
use App\Enums\LessonProgressStatus;
use App\Models\Auth\User;
use App\Models\Catalog\Track;
use App\Models\Commerce\Order;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    use HasFactory, \Orchid\Screen\AsSource;

    protected $fillable = [
        'user_id',
        'track_id',
        'order_id',
        'status',
        'started_at',
        'completed_at',
        'expires_at',
        'progress_percent',
        'current_module_id',
        'current_lesson_id',
        'metadata',
    ];

    protected $casts = [
        'status' => EnrollmentStatus::class,
        'enrolled_at' => 'datetime',
        'completed_at' => 'datetime',
        'expires_at' => 'datetime',
        'progress' => 'float',
        'price_paid_minor' => 'integer',
        'status' => EnrollmentStatus::class,
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'expires_at' => 'datetime',
        'progress_percent' => 'integer',
        'current_module_id' => 'integer',
        'current_lesson_id' => 'integer',
        'metadata' => 'array',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function track(): BelongsTo
    {
        return $this->belongsTo(Track::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function lessonProgress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', EnrollmentStatus::Active);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByTrack($query, int $trackId)
    {
        return $query->where('track_id', $trackId);
    }

    // Methods
    public function isActive(): bool
    {
        return $this->status === EnrollmentStatus::Active;
    }

    public function isFinished(): bool
    {
        return $this->status->isFinished();
    }

    public function canAccessLesson(int $lessonId): bool
    {
        if (! $this->isActive()) {
            return false;
        }

        // Check if lesson belongs to track
        $lesson = Lesson::find($lessonId);
        if (! $lesson || $lesson->track_id !== $this->track_id) {
            return false;
        }

        // Check module unlock rules
        $module = $lesson->module;
        if ($module && ! $module->isUnlockedFor($this->user)) {
            return false;
        }

        return true;
    }

    public function updateProgress(): void
    {
        $totalLessons = $this->track->total_lessons_count;
        if ($totalLessons === 0) {
            $this->progress_percent = 0;
        } else {
            $completedLessons = $this->lessonProgress()
                ->where('status', LessonProgressStatus::Completed)
                ->count();
            $this->progress_percent = (int) round(($completedLessons / $totalLessons) * 100);
        }

        if ($this->progress_percent >= 100 && $this->status === EnrollmentStatus::Active) {
            $this->status = EnrollmentStatus::Completed;
            $this->completed_at = now();
        }

        $this->save();
    }
}
