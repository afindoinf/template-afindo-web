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
        Schema::create('mstkabupaten', function (Blueprint $table) {
            $table->string('IDKab', 5);
            $table->string('IDProv', 5);
            $table->string('NamaKab', 50)->nullable();
            
            $table->primary(['IDKab', 'IDProv']);
            $table->foreign('IDProv')->references('IDProv')->on('mstprovinsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mstkabupaten');
    }
};