<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promo_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique(); // user-facing code
            // Must-Fix #6: promo_codes.value CHECK constraint
            $table->string('kind', 16)->default('fixed'); // CHECK applied below: percent|fixed
            $table->unsignedInteger('value'); // minor units or percent (1-100)
            $table->unsignedInteger('usage_limit')->nullable(); // null = unlimited
            $table->unsignedInteger('usage_count')->default(0);
            $table->unsignedInteger('per_user_limit')->default(1);
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            // CHECK: value >= 0, if percent then value <= 100
            $table->text('applicable_to')->nullable(); // JSON array of purchasable types
            $table->jsonb('restrictions')->nullable(); // min_order, sections, tracks, new_users_only, etc.
            $table->timestampsTz();

            $table->index(['code', 'is_active', 'starts_at', 'ends_at']);
        });

        // Must-Fix #6: CHECK constraint for promo_codes.kind and value
        DB::statement("ALTER TABLE promo_codes ADD CONSTRAINT promo_codes_kind_check CHECK (kind IN ('percent', 'fixed'))");
        DB::statement("ALTER TABLE promo_codes ADD CONSTRAINT promo_codes_value_check CHECK (value >= 0 AND (kind != 'percent' OR value <= 100))");
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_codes');
    }
};
