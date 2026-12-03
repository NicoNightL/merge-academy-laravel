<?php

namespace App\Models\Learning;

use App\Models\Catalog\Judge0Language;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CodeTask extends Model
{
    use HasFactory, \Orchid\Screen\AsSource;

    protected $fillable = [
        'lesson_id',
        'title',
        'description',
        'starter_code',
        'solution_code',
        'time_limit_ms',
        'memory_limit_mb',
        'cpu_limit_ms',
        'stack_limit_kb',
        'settings',
    ];

    protected $casts = [
        'title' => 'string',
        'description' => 'string',
        'starter_code' => 'array', // [language_id => code]
        'solution_code' => 'array',
        'time_limit_ms' => 'integer',
        'memory_limit_mb' => 'integer',
        'cpu_limit_ms' => 'integer',
        'stack_limit_kb' => 'integer',
        'settings' => 'array',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function tests(): HasMany
    {
        return $this->hasMany(CodeTaskTest::class)->orderBy('sort_order');
    }

    public function languages(): BelongsToMany
    {
        return $this->belongsToMany(Judge0Language::class, 'code_task_language')
            ->withPivot('starter_code', 'solution_code')
            ->withTimestamps();
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    // Scopes
    public function scopeWithTests($query)
    {
        return $query->with('tests');
    }

    // Methods
    public function getStarterCodeForLanguage(int $languageId): ?string
    {
        return $this->starter_code[$languageId] ?? null;
    }

    public function getSolutionCodeForLanguage(int $languageId): ?string
    {
        return $this->solution_code[$languageId] ?? null;
    }
}
