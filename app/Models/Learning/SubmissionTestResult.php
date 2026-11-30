<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubmissionTestResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'submission_id',
        'test_id',
        'passed',
        'stdout',
        'stderr',
        'execution_time_ms',
        'memory_used_kb',
        'exit_code',
        'sort_order',
    ];

    protected $casts = [
        'passed' => 'boolean',
        'stdout' => 'string',
        'stderr' => 'string',
        'execution_time_ms' => 'integer',
        'memory_used_kb' => 'integer',
        'exit_code' => 'integer',
        'sort_order' => 'integer',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    public function test(): BelongsTo
    {
        return $this->belongsTo(CodeTaskTest::class);
    }

    // Scopes
    public function scopePassed($query)
    {
        return $query->where('passed', true);
    }

    public function scopeFailed($query)
    {
        return $query->where('passed', false);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
