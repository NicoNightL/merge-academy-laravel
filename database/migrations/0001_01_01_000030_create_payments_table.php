<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('yookassa_payment_id', 128)->unique(); // YooKassa external ID
            $table->string('yookassa_idempotence_key', 128)->unique(); // idempotency
            $table->enum('status', ['pending', 'waiting_for_capture', 'succeeded', 'canceled', 'refunded', 'partial_refund'])->default('pending');
            $table->unsignedBigInteger('amount'); // in kopecks
            $table->string('currency', 3)->default('RUB');
            $table->string('payment_method_type', 64)->nullable(); // bank_card, sberpay, etc.
            $table->jsonb('payment_method_details')->nullable(); // masked card, etc.
            $table->jsonb('receipt')->nullable(); // 54-FZ receipt data
            $table->jsonb('metadata')->nullable(); // YooKassa metadata
            $table->timestampTz('captured_at')->nullable();
            $table->timestampTz('canceled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestampsTz();

            $table->index(['user_id', 'status']);
            $table->index(['order_id', 'status']);
            $table->index('yookassa_idempotence_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
