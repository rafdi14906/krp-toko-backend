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
        // Negara
        Schema::create('countries', function (Blueprint $table) {
            $table->string('code', 5)->unique();
            $table->string('name', 100);
            $table->timestampsTz();
        });

        // Provinsi
        Schema::create('provinces', function (Blueprint $table) {
            $table->string('country_code');
            $table->string('code', 50)->unique();
            $table->string('name', 100);
            $table->timestampsTz();
            $table->foreign('country_code')->references('code')->on('countries')->cascadeOnDelete();
        });

        // Kabupaten/Kota
        Schema::create('regencies', function (Blueprint $table) {
            $table->string('province_code');
            $table->string('code', 50)->unique();
            $table->string('name', 100);
            $table->timestampsTz();
            $table->foreign('province_code')->references('code')->on('provinces')->cascadeOnDelete();
        });

        // Kecamatan
        Schema::create('districts', function (Blueprint $table) {
            $table->string('regency_code');
            $table->string('code', 50)->unique();
            $table->string('name', 100);
            $table->timestampsTz();
            $table->foreign('regency_code')->references('code')->on('regencies')->cascadeOnDelete();
        });

        // Kelurahan/Desa
        Schema::create('villages', function (Blueprint $table) {
            $table->string('district_code');
            $table->string('code', 50)->unique();
            $table->string('name', 100);
            $table->timestampsTz();
            $table->foreign('district_code')->references('code')->on('districts')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('villages');
        Schema::dropIfExists('districts');
        Schema::dropIfExists('regencies');
        Schema::dropIfExists('provinces');
        Schema::dropIfExists('countries');
    }
};
