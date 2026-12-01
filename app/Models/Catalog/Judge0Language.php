<?php

namespace App\Models\Catalog;

use App\Models\Learning\CodeTask;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Judge0Language extends Model
{
    use HasFactory;

    protected $table = 'judge0_languages';

    protected $fillable = [
        'judge0_id',
        'name',
        'slug',
        'version',
        'file_extension',
        'is_active',
        'compile_options',
        'run_options',
        'sort_order',
    ];

    protected $casts = [
        'judge0_id' => 'integer',
        'name' => 'string',
        'slug' => 'string',
        'version' => 'string',
        'file_extension' => 'string',
        'is_active' => 'boolean',
        'compile_options' => 'json',
        'run_options' => 'json',
        'sort_order' => 'integer',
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
        return $query->orderBy('sort_order');
    }
}
