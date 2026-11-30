<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('yookassa_refund_id', 128)->unique();
            $table->string('yookassa_idempotence_key', 128)->unique();
            $table->unsignedBigInteger('amount'); // in kopecks
            $table->enum('status', ['pending', 'succeeded', 'canceled'])->default('pending');
            $table->string('reason', 64)->nullable(); // fraud, customer_request, etc.
            $table->text('description')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestampTz('processed_at')->nullable();
            $table->timestampsTz();

            $table->index(['payment_id', 'status']);
            $table->index('yookassa_idempotence_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refunds');
    }
};
