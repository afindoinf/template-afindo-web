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
        Schema::create('itemtransaksi', function (Blueprint $table) {
            $table->integer('NoUrut');
            $table->float('QtyDebet')->nullable();
            $table->double('HargaNormal')->nullable();
            $table->double('Total')->nullable();
            $table->string('NoTrans', 25);
            $table->string('Keterangan', 255)->nullable();
            $table->double('HargaJadi')->nullable();
            $table->float('QtyKredit')->nullable();
            $table->string('IDSatuan', 20)->nullable();
            $table->string('IDBarang', 20)->nullable();
            $table->string('Konversi', 20)->nullable();
            $table->string('KodeBatch', 100)->nullable();
            $table->dateTime('TglExp')->nullable();
            $table->double('NilaiHPP')->nullable();
            $table->string('DiskonProsen', 20)->nullable();
            $table->double('DiskonNominal')->nullable();
            
            // Composite primary key
            $table->primary(['NoUrut', 'NoTrans']);
            
            // Foreign key constraints
            $table->foreign('NoTrans')->references('NoTrans')->on('transaksi');
            $table->foreign('IDBarang')->references('IDBarang')->on('mstbarang');
            $table->foreign('IDSatuan')->references('IDSatuan')->on('mstsatuan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('itemtransaksi');
    }
};