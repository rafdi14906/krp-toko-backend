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
        Schema::create('sales_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->date('order_date');
            $table->date('due_date')->nullable();
            $table->unsignedBigInteger('customer_id');
            $table->string('status');
            $table->decimal('total', 14, 2)->default(0);
            $table->decimal('ppn_percentage')->default(0);
            $table->decimal('ppn_value', 14, 2)->default(0);
            $table->decimal('discount', 14, 2)->default(0);
            $table->decimal('global_discount', 14, 2)->default(0);
            $table->decimal('grand_total', 14, 2)->default(0);
            $table->decimal('paid', 14, 2)->default(0);
            $table->decimal('outstanding', 14, 2)->default(0);
            $table->text('notes')->nullable();
            $table->boolean('price_inc_tax')->default(false);
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestampsTz();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_orders');
    }
};
