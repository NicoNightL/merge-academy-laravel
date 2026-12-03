<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section_id')->constrained()->cascadeOnDelete();
            $table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable(); // MediaLibrary collection
            $table->string('kind', 32)->default('standard'); // CHECK applied below
            $table->jsonb('mechanics')->nullable(); // { "version": 1, "type": "linear", ... }
            $table->jsonb('settings')->nullable(); // track-specific settings
            $table->integer('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->integer('difficulty')->default(1); // 1-5
            $table->float('estimated_hours')->default(0);
            $table->unsignedBigInteger('price_minor')->default(0); // in kopecks/cents
            $table->string('currency', 3)->default('RUB');
            $table->timestampTz('published_at')->nullable();
            $table->timestampsTz();

            $table->unique(['section_id', 'slug']);
            $table->index(['section_id', 'is_published', 'sort_order']);
            $table->index(['is_published', 'is_featured', 'published_at']);
            $table->index('creator_id');
        });

        // Must-Fix #3: CHECK constraint for tracks.kind
        DB::statement("ALTER TABLE tracks ADD CONSTRAINT tracks_kind_check CHECK (kind IN ('standard', 'quest', 'seasonal', 'marathon', 'sandbox'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('tracks');
    }
};
