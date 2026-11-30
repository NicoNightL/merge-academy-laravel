<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique(); // e.g., 'web-dev', 'data-science', 'game-dev'
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable(); // icon identifier
            $table->string('color', 7)->nullable(); // hex color
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            // Should-Fix #8: document JSON schema in comment
            // settings JSON schema:
            // {
            //   "xp_curve": "linear|exponential|custom",
            //   "xp_per_level_base": 1000,
            //   "xp_multiplier": 1.5,
            //   "level_cap": 50,
            //   "features": ["certificates", "projects", "mentorship"]
            // }
            $table->jsonb('settings')->nullable();
            $table->timestampsTz();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};
