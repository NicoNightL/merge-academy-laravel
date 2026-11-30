<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_activity_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('section_id')->nullable()->constrained()->nullOnDelete();
            $table->date('activity_date'); // in user's timezone
            $table->integer('xp_earned')->default(0);
            $table->integer('lessons_completed')->default(0);
            $table->integer('minutes_active')->default(0);
            $table->jsonb('details')->nullable();
            $table->timestampsTz();

            $table->unique(['user_id', 'section_id', 'activity_date']);
            $table->index(['user_id', 'activity_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_activity_days');
    }
};
