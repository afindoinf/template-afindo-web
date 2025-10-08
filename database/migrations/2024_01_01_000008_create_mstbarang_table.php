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
            $table->string('NamaBarang', 255)->nullable();
            $table->string('Gambar1', 255)->nullable();
            $table->string('Gambar2', 255)->nullable();
            $table->string('Gambar3', 255)->nullable();
            $table->string('Gambar4', 255)->nullable();
            $table->string('KodeBarang', 50)->unique();
            $table->string('IDProdukTipe', 25)->nullable();
            $table->integer('MinOrder')->default(1);
            $table->string('UOM', 20)->default('PCS');
            $table->string('Brand', 100)->nullable();
            $table->string('Package', 50)->nullable();
            $table->string('Manufacture', 100)->nullable();
            $table->string('NIE', 20)->nullable();
            $table->string('StatusRetur', 50)->default('PRODUCT CAN BE RETURNED');
            $table->tinyInteger('IsAktif')->default(1);
            
            // Keep existing columns that might be used elsewhere
            $table->string('KetBarang', 255)->nullable();
            $table->string('MerkBarang', 50)->nullable();
            $table->string('NoRegistrasi', 50)->nullable();
            $table->string('Produsen', 100)->nullable();
            $table->string('Kemasan', 20)->nullable();
            $table->double('BeratBarang')->nullable();
            $table->double('PanjangBarang')->nullable();
            $table->double('LebarBarang')->nullable();
            $table->double('TinggiBarang')->nullable();
            $table->integer('MinStok')->default(0);
            $table->integer('MaxStok')->default(0);
            $table->integer('StokSekarang')->default(0);
            $table->string('LokasiRak', 50)->nullable();
            $table->tinyInteger('IsObat')->default(0);
            $table->tinyInteger('IsResep')->default(0);
            $table->tinyInteger('IsNarkotika')->default(0);
            $table->tinyInteger('IsPsikotropika')->default(0);
            $table->tinyInteger('IsOTC')->default(0);
            $table->tinyInteger('IsSuplemen')->default(0);
            $table->tinyInteger('IsAlkes')->default(0);
            $table->tinyInteger('IsKosmetik')->default(0);
            $table->tinyInteger('IsLainnya')->default(0);
            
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