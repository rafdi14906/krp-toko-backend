<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->references('id')->on('purchase_orders')->cascadeOnDelete();
            $table->unsignedBigInteger('item_id');
            $table->decimal('quantity');
            $table->decimal('price', 14, 2);
            $table->decimal('discount', 14, 2)->default(0);
            $table->decimal('cost_per_unit', 14, 2);
            $table->decimal('total', 14, 2);
            $table->timestampsTz();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_order_items');
    }
};
