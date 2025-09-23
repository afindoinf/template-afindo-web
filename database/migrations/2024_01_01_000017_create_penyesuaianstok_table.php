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
        Schema::create('penyesuaianstok', function (Blueprint $table) {
            $table->string('NoPenyesuaian', 50)->primary();
            $table->string('IDBarang', 20)->nullable();
            $table->string('IDSatuan', 20)->nullable();
            $table->string('KodeBatch', 100)->nullable();
            $table->double('Konversi')->nullable();
            $table->dateTime('TglExp')->nullable();
            $table->dateTime('TglPenyesuaian')->nullable();
            $table->integer('Stok')->nullable();
            $table->integer('StokLama')->nullable();
            
            // Foreign key constraints
            $table->foreign('IDBarang')->references('IDBarang')->on('mstbarang');
            $table->foreign('IDSatuan')->references('IDSatuan')->on('mstsatuan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyesuaianstok');
    }
};