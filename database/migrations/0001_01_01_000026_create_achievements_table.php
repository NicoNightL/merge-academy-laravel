<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique(); // e.g., 'first_lesson', 'streak_7', 'track_master'
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->string('rarity', 32)->default('common'); // common, rare, epic, legendary
            $table->foreignId('section_id')->nullable()->constrained()->nullOnDelete(); // section-specific or global
            $table->jsonb('criteria')->nullable(); // { "type": "streak", "days": 7 }
            $table->integer('xp_reward')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();

            $table->index(['section_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
