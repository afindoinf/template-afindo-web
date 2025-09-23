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
        Schema::create('diskonbarang', function (Blueprint $table) {
            $table->string('NoUrut', 20);
            $table->integer('JumlahAtas')->nullable();
            $table->integer('ProsenDiskon')->nullable();
            $table->string('IDSatuan', 20);
            $table->string('IDBarang', 20);
            $table->integer('JumlahBawah')->nullable();
            $table->tinyInteger('IsSeterusnya')->nullable();
            
            // Composite primary key
            $table->primary(['NoUrut', 'IDSatuan', 'IDBarang']);
            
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
        Schema::dropIfExists('diskonbarang');
    }
};