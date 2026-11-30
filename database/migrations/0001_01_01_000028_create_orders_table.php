<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Must-Fix #5: orders.number from SEQUENCE + trigger (PostgreSQL)
            // For SQLite, use auto-increment with formatted string
            $table->string('number', 32)->unique(); // format: ORD-{YYYY}-{NNNNN}
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['pending', 'paid', 'completed', 'cancelled', 'refunded', 'failed'])->default('pending');
            $table->enum('type', ['track', 'subscription', 'certificate', 'promo', 'manual'])->default('track');
            $table->unsignedInteger('currency_minor'); // amount in minor units (kopecks/cents)
            $table->string('currency', 3)->default('RUB');
            $table->jsonb('metadata')->nullable(); // YooKassa payment_id, etc.
            $table->timestampTz('paid_at')->nullable();
            $table->timestampTz('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestampsTz();

            $table->index(['user_id', 'status']);
            $table->index(['status', 'created_at']);
        });

        // SQLite doesn't support CREATE SEQUENCE, use a helper table for order numbers
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE SEQUENCE IF NOT EXISTS order_numbers;');
            DB::unprepared("
                CREATE OR REPLACE FUNCTION generate_order_number()
                RETURNS TRIGGER AS $$
                BEGIN
                    NEW.number := format('ORD-%s-%05s', to_char(NEW.created_at, 'YYYY'), nextval('order_numbers'));
                    RETURN NEW;
                END;
                $$ LANGUAGE plpgsql;
            ");
            DB::unprepared('
                DROP TRIGGER IF EXISTS set_order_number ON orders;
                CREATE TRIGGER set_order_number
                BEFORE INSERT ON orders
                FOR EACH ROW
                EXECUTE FUNCTION generate_order_number();
            ');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::unprepared('DROP TRIGGER IF EXISTS set_order_number ON orders;');
            DB::unprepared('DROP FUNCTION IF EXISTS generate_order_number();');
            DB::statement('DROP SEQUENCE IF EXISTS order_numbers;');
        }
        Schema::dropIfExists('orders');
    }
};
