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
        Schema::create('mstsatuan', function (Blueprint $table) {
            $table->string('IDSatuan', 20)->primary();
            $table->string('NamaSatuan', 100)->nullable();
            $table->string('KodeSatuan', 20)->nullable();
            $table->tinyInteger('IsAktif')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mstsatuan');
    }
};
