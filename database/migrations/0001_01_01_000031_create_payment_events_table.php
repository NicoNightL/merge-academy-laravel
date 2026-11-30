<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->cascadeOnDelete();
            $table->string('event_type', 64); // payment.succeeded, payment.canceled, refund.succeeded
            $table->string('yookassa_event_id', 128)->nullable();
            $table->jsonb('payload')->nullable(); // full webhook payload
            $table->boolean('processed')->default(false);
            $table->text('processing_error')->nullable();
            $table->timestampTz('received_at')->useCurrent();
            $table->timestampsTz();

            $table->unique('yookassa_event_id'); // idempotent webhook processing
            $table->index(['payment_id', 'event_type']);
            $table->index(['processed', 'received_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_events');
    }
};
