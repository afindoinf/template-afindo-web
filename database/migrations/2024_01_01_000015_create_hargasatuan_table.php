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
        Schema::create('hargasatuan', function (Blueprint $table) {
            $table->string('IDSatuan', 20);
            $table->string('IDBarang', 20);
            $table->double('HargaJual')->nullable();
            $table->double('HargaBeli')->nullable();
            $table->string('Konversi', 255)->nullable();
            $table->tinyInteger('IsDefault')->nullable();
            $table->string('NamaSatuan', 100)->nullable();
            $table->double('NilaiHPP')->nullable();
            $table->double('LastHargaBeli')->nullable();
            
            // Composite primary key
            $table->primary(['IDSatuan', 'IDBarang']);
            
            // Foreign key constraints
            $table->foreign('IDSatuan')->references('IDSatuan')->on('mstsatuan');
            $table->foreign('IDBarang')->references('IDBarang')->on('mstbarang');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hargasatuan');
    }
};