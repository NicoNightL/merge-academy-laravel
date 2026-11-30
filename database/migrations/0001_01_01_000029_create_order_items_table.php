<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->morphs('purchasable'); // track, bundle, subscription
            $table->string('name'); // snapshot of name
            $table->unsignedBigInteger('unit_price'); // snapshot
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedBigInteger('total'); // unit_price * quantity
            $table->jsonb('metadata')->nullable(); // snapshot of purchasable data
            $table->timestampsTz();

            $table->index(['order_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
