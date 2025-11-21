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
        Schema::create('akseslevel', function (Blueprint $table) {
            $table->integer('KodeLevel')->primary();
            $table->string('NamaLevel', 150)->nullable();
            $table->tinyInteger('IsAktif')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('akseslevel');
    }
};
