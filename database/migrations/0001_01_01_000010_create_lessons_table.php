<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug');
            $table->text('description')->nullable();
            // Must-Fix #2: lessons.type CHECK constraint
            $table->string('type', 32); // CHECK applied below: theory|video|quiz|code_task|field_task|assignment
            $table->longText('content')->nullable(); // rich text for theory lessons
            $table->string('video_url')->nullable(); // YouTube/Vimeo/self-hosted
            $table->integer('video_duration')->nullable(); // seconds
            $table->integer('sort_order')->default(0);
            $table->string('status', 16)->default('draft'); // CHECK applied below
            $table->boolean('is_free')->default(false);
            $table->boolean('is_published')->default(false);
            $table->integer('estimated_minutes')->default(0);
            // Should-Fix #11: settings structure per lesson type
            // theory: { "reading_time": 15 }
            // video: { "provider": "youtube|vimeo|self", "start_at": 0 }
            // quiz: { "passing_score": 70, "shuffle_questions": true, "time_limit": 30 }
            // code_task: { "language_restrictions": ["python", "javascript"], "time_limit": 3600 }
            // field_task: { "file_types": ["pdf", "zip"], "max_size_mb": 50 }
            // assignment: { "review_type": "instructor|peer", "rubric_id": 1 }
            $table->jsonb('settings')->nullable();
            $table->timestampsTz();

            $table->unique(['module_id', 'slug']);
            $table->index(['module_id', 'sort_order']);
            $table->index(['module_id', 'status']);
            $table->index(['module_id', 'is_published']);
            $table->index(['type', 'status']);
        });

        // Must-Fix #2: CHECK constraint for lessons.type
        DB::statement("ALTER TABLE lessons ADD CONSTRAINT lessons_type_check CHECK (type IN ('theory', 'video', 'quiz', 'code_task', 'field_task', 'assignment'))");
        // Must-Fix #3: CHECK constraint for lessons.status
        DB::statement("ALTER TABLE lessons ADD CONSTRAINT lessons_status_check CHECK (status IN ('draft', 'published', 'archived'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
