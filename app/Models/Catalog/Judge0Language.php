<?php

namespace App\Models\Catalog;

use App\Models\Learning\CodeTask;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Judge0Language extends Model
{
    use HasFactory;

    protected $table = 'judge0_languages';

    protected $fillable = [
        'judge0_id',
        'name',
        'alias',
        'version',
        'file_extension',
        'is_active',
        'compile_command',
        'run_command',
        'display_order',
    ];

    protected $casts = [
        'judge0_id' => 'integer',
        'name' => 'string',
        'alias' => 'string',
        'version' => 'string',
        'file_extension' => 'string',
        'is_active' => 'boolean',
        'compile_command' => 'string',
        'run_command' => 'string',
        'display_order' => 'integer',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function codeTasks(): BelongsToMany
    {
        return $this->belongsToMany(CodeTask::class, 'code_task_language')
            ->withPivot('starter_code', 'solution_code')
            ->withTimestamps();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order');
    }
}
