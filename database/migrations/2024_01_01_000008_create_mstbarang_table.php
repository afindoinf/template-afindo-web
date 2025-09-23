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
        Schema::create('mstbarang', function (Blueprint $table) {
            $table->string('IDBarang', 25)->primary();
            $table->string('NamaBarang', 100)->nullable();
            $table->string('KetBarang', 255)->nullable();
            $table->string('IDProdukTipe', 25)->nullable();
            $table->tinyInteger('IsActive')->nullable();
            $table->string('FotoBarang', 255)->nullable();
            $table->string('KodeBarang', 50)->nullable();
            $table->string('MerkBarang', 50)->nullable();
            $table->string('NoRegistrasi', 50)->nullable();
            $table->string('Golongan', 20)->nullable();
            $table->string('Bentuk', 20)->nullable();
            $table->string('Kemasan', 20)->nullable();
            $table->string('Produsen', 100)->nullable();
            $table->string('Distributor', 100)->nullable();
            $table->string('Komposisi', 255)->nullable();
            $table->string('Indikasi', 255)->nullable();
            $table->string('Dosis', 255)->nullable();
            $table->string('Kontraindikasi', 255)->nullable();
            $table->string('EfekSamping', 255)->nullable();
            $table->string('Interaksi', 255)->nullable();
            $table->string('Overdosis', 255)->nullable();
            $table->string('Penyimpanan', 255)->nullable();
            $table->string('Peringatan', 255)->nullable();
            $table->string('KemKecil', 20)->nullable();
            $table->string('KemBesar', 20)->nullable();
            $table->integer('IsiKemBesar')->nullable();
            $table->double('BeratBarang')->nullable();
            $table->double('PanjangBarang')->nullable();
            $table->double('LebarBarang')->nullable();
            $table->double('TinggiBarang')->nullable();
            $table->integer('MinStok')->nullable();
            $table->integer('MaxStok')->nullable();
            $table->integer('StokAwal')->nullable();
            $table->integer('StokSekarang')->nullable();
            $table->string('LokasiRak', 50)->nullable();
            $table->tinyInteger('IsObat')->nullable();
            $table->tinyInteger('IsResep')->nullable();
            $table->tinyInteger('IsNarkotika')->nullable();
            $table->tinyInteger('IsPsikotropika')->nullable();
            $table->tinyInteger('IsOTC')->nullable();
            $table->tinyInteger('IsSuplemen')->nullable();
            $table->tinyInteger('IsAlkes')->nullable();
            $table->tinyInteger('IsKosmetik')->nullable();
            $table->tinyInteger('IsLainnya')->nullable();
            
            $table->foreign('IDProdukTipe')->references('IDProdukTipe')->on('mstproduktipe');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mstbarang');
    }
};