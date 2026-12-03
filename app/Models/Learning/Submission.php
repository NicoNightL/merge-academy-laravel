<?php

namespace App\Models\Learning;

use App\Enums\SubmissionStatus;
use App\Models\Auth\User;
use App\Models\Catalog\Judge0Language;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Submission extends Model
{
    use HasFactory, \Orchid\Screen\AsSource;

    protected $fillable = [
        'user_id',
        'code_task_id',
        'lesson_progress_id',
        'language_id',
        'source_code',
        'status',
        'payload_version',
        'payload',
        'stdout',
        'stderr',
        'compile_output',
        'execution_time_ms',
        'memory_used_kb',
        'exit_code',
        'started_at',
        'completed_at',
        'judge0_token',
    ];

    protected $casts = [
        'status' => SubmissionStatus::class,
        'payload' => 'array',
        'result' => 'array',
        'submitted_at' => 'datetime',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'time_used' => 'float',
        'memory_used' => 'integer',
        'status' => SubmissionStatus::class,
        'payload_version' => 'integer',
        'payload' => 'array',
        'source_code' => 'string',
        'stdout' => 'string',
        'stderr' => 'string',
        'compile_output' => 'string',
        'execution_time_ms' => 'integer',
        'memory_used_kb' => 'integer',
        'exit_code' => 'integer',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'judge0_token' => 'string',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function codeTask(): BelongsTo
    {
        return $this->belongsTo(CodeTask::class);
    }

    public function lessonProgress(): BelongsTo
    {
        return $this->belongsTo(LessonProgress::class);
    }

    public function language(): BelongsTo
    {
        return $this->belongsTo(Judge0Language::class, 'language_id');
    }

    public function testResults(): HasMany
    {
        return $this->hasMany(SubmissionTestResult::class)->orderBy('sort_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(SubmissionReview::class);
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', SubmissionStatus::Pending);
    }

    public function scopeRunning($query)
    {
        return $query->where('status', SubmissionStatus::Running);
    }

    public function scopeTerminal($query)
    {
        return $query->whereIn('status', [
            SubmissionStatus::Completed,
            SubmissionStatus::Failed,
            SubmissionStatus::Error,
            SubmissionStatus::Timeout,
            SubmissionStatus::MemoryLimit,
            SubmissionStatus::CompilationError,
        ]);
    }

    // Methods
    public function isTerminal(): bool
    {
        return $this->status->isTerminal();
    }

    public function isSuccess(): bool
    {
        return $this->status->isSuccess();
    }

    public function markRunning(string $judge0Token): void
    {
        $this->status = SubmissionStatus::Running;
        $this->started_at = now();
        $this->judge0_token = $judge0Token;
        $this->save();
    }

    public function markCompleted(array $result): void
    {
        $this->status = SubmissionStatus::Completed;
        $this->completed_at = now();
        $this->stdout = $result['stdout'] ?? null;
        $this->stderr = $result['stderr'] ?? null;
        $this->execution_time_ms = $result['time'] ?? null;
        $this->memory_used_kb = $result['memory'] ?? null;
        $this->exit_code = $result['exit_code'] ?? 0;
        $this->save();
    }

    public function markFailed(SubmissionStatus $status, array $result): void
    {
        $this->status = $status;
        $this->completed_at = now();
        $this->stdout = $result['stdout'] ?? null;
        $this->stderr = $result['stderr'] ?? null;
        $this->compile_output = $result['compile_output'] ?? null;
        $this->execution_time_ms = $result['time'] ?? null;
        $this->memory_used_kb = $result['memory'] ?? null;
        $this->exit_code = $result['exit_code'] ?? -1;
        $this->save();
    }

    public function getPassedTestsCount(): int
    {
        return $this->testResults()->where('passed', true)->count();
    }

    public function getTotalTestsCount(): int
    {
        return $this->testResults()->count();
    }

    public function getScore(): int
    {
        $total = $this->getTotalTestsCount();
        if ($total === 0) {
            return 0;
        }

        return (int) round(($this->getPassedTestsCount() / $total) * 100);
    }
}
