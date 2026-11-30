<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promo_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique(); // user-facing code
            // Must-Fix #6: promo_codes.value CHECK constraint
            $table->enum('value_type', ['fixed_minor', 'percent'])->default('fixed_minor');
            $table->unsignedInteger('value'); // minor units or percent (1-100)
            $table->unsignedInteger('usage_limit')->nullable(); // null = unlimited
            $table->unsignedInteger('usage_count')->default(0);
            $table->unsignedInteger('per_user_limit')->default(1);
            $table->date('starts_at')->nullable();
            $table->date('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            // CHECK: value >= 0, if percent then value <= 100
            $table->text('applicable_to')->nullable(); // JSON array of purchasable types
            $table->jsonb('restrictions')->nullable(); // min_order, sections, tracks, new_users_only, etc.
            $table->timestampsTz();

            $table->index(['code', 'is_active', 'starts_at', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_codes');
    }
};
