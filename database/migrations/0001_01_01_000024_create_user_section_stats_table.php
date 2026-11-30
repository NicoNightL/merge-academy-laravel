<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_section_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('section_id')->constrained()->cascadeOnDelete();
            $table->bigInteger('total_xp')->default(0);
            // Should-Fix #15: don't store denormalized level, compute from XP + formula
            // level is computed from total_xp + section.settings.xp_curve
            $table->integer('streak_days')->default(0);
            $table->integer('longest_streak')->default(0);
            $table->timestampTz('last_activity_at')->nullable();
            $table->jsonb('stats')->nullable(); // { "lessons_completed": 10, "tracks_completed": 2, ... }
            $table->timestampsTz();

            $table->unique(['user_id', 'section_id']);
            $table->index(['section_id', 'total_xp']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_section_stats');
    }
};
