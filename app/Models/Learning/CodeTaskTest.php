<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CodeTaskTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'code_task_id',
        'input',
        'expected_output',
        'description',
        'sort_order',
        'is_hidden',
        'points',
        'time_limit_ms',
        'memory_limit_mb',
    ];

    protected $casts = [
        'input' => 'string',
        'expected_output' => 'string',
        'description' => 'string',
        'sort_order' => 'integer',
        'is_hidden' => 'boolean',
        'points' => 'integer',
        'time_limit_ms' => 'integer',
        'memory_limit_mb' => 'integer',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function codeTask(): BelongsTo
    {
        return $this->belongsTo(CodeTask::class);
    }

    // Scopes
    public function scopeVisible($query)
    {
        return $query->where('is_hidden', false);
    }

    public function scopeHidden($query)
    {
        return $query->where('is_hidden', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
