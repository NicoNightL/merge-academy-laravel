<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('track_id')->constrained()->cascadeOnDelete();
            // Must-Fix #4: enrollments.status CHECK constraint
            $table->string('status', 32)->default('active'); // CHECK applied below
            $table->unsignedBigInteger('price_paid')->default(0); // in kopecks
            $table->string('currency', 3)->default('RUB');
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->timestampTz('enrolled_at')->useCurrent();
            $table->timestampTz('started_at')->nullable();
            $table->timestampTz('completed_at')->nullable();
            $table->timestampTz('expires_at')->nullable(); // for time-limited access
            $table->decimal('progress', 5, 2)->default(0.00); // 0-100%
            $table->integer('xp_earned')->default(0);
            $table->jsonb('metadata')->nullable(); // e.g., { "source": "purchase|gift|promo" }
            $table->timestampsTz();

            $table->unique(['user_id', 'track_id']);
            $table->index(['user_id', 'status']);
            $table->index(['track_id', 'status']);
            $table->index(['status', 'enrolled_at']);
        });

        // Must-Fix #4: CHECK constraint for enrollments.status
        DB::statement("ALTER TABLE enrollments ADD CONSTRAINT enrollments_status_check CHECK (status IN ('active', 'completed', 'expired', 'cancelled', 'refunded'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
