<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubmissionTestResult extends Model
{
    protected $table = 'submission_test_results';

    protected $fillable = [
        'submission_id',
        'test_id',
        'status',
        'output',
        'error',
        'time_used',
        'memory_used',
        'exit_code',
    ];

    protected $casts = [
        'time_used' => 'float',
        'memory_used' => 'integer',
        'exit_code' => 'integer',
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }
}
