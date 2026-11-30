<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('track_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            // Should-Fix #10: unlock_rule JSONB - consider separate table
            // Structure: { "type": "sequential|xp|manual|date", "value": 1000, "date": "2024-01-01" }
            $table->jsonb('unlock_rule')->nullable();
            $table->timestampTz('available_at')->nullable();
            $table->timestampsTz();

            $table->index(['track_id', 'sort_order']);
            $table->index(['track_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
