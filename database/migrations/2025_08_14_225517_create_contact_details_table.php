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
        Schema::create('contact_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_id')->references('id')->on('contacts')->cascadeOnDelete();
            $table->string('country_code', 50)->nullable();
            $table->string('province_code', 50)->nullable();
            $table->string('regency_code', 50)->nullable();
            $table->string('district_code', 50)->nullable();
            $table->string('village_code', 50)->nullable();
            $table->text('address')->nullable();
            $table->enum('identity_type', ['KTP', 'Passport', 'SIM', 'Lainnya']);
            $table->string('identity_number')->nullable();
            $table->string('npwp')->nullable();
            $table->timestampsTz();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_details');
    }
};
