<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CodeTaskTest extends Model
{
    protected $table = 'code_task_tests';

    protected $fillable = [
        'code_task_id',
        'input',
        'expected_output',
        'description',
        'is_hidden',
        'sort_order',
        'time_limit',
        'memory_limit',
    ];

    protected $casts = [
        'is_hidden' => 'boolean',
        'sort_order' => 'integer',
        'time_limit' => 'float',
        'memory_limit' => 'integer',
    ];

    public function codeTask(): BelongsTo
    {
        return $this->belongsTo(CodeTask::class);
    }
}
