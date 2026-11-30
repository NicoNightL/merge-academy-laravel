<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->string('thumbnail')->nullable(); // MediaLibrary collection
            $table->enum('level', ['beginner', 'intermediate', 'advanced'])->default('beginner');
            // Must-Fix #3: tracks.kind CHECK constraint
            $table->string('kind', 32)->default('standard'); // CHECK applied below
            $table->integer('estimated_hours')->default(0);
            $table->boolean('is_free')->default(true);
            $table->unsignedBigInteger('price')->default(0); // in kopecks/cents
            $table->string('currency', 3)->default('RUB');
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->foreignId('instructor_id')->nullable()->constrained('users')->nullOnDelete();
            // Should-Fix #9: mechanics JSONB with version check
            $table->jsonb('mechanics')->nullable(); // { "version": 1, "unlock_rule": "sequential|xp|manual", ... }
            $table->jsonb('settings')->nullable(); // track-specific settings
            $table->timestampTz('published_at')->nullable();
            $table->timestampsTz();

            $table->unique(['section_id', 'slug']);
            $table->index(['section_id', 'status', 'is_free']);
            $table->index(['instructor_id', 'status']);
            $table->index(['status', 'published_at']);
        });

        // Must-Fix #3: CHECK constraint for tracks.kind
        DB::statement("ALTER TABLE tracks ADD CONSTRAINT tracks_kind_check CHECK (kind IN ('standard', 'quest', 'seasonal', 'marathon', 'sandbox'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('tracks');
    }
};
