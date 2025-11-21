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
        Schema::create('serverfitur', function (Blueprint $table) {
            $table->integer('KodeFitur')->primary();
            $table->integer('NoUrut')->nullable();
            $table->string('NamaFitur', 255)->nullable();
            $table->string('KelompokFitur', 255)->nullable();
            $table->tinyInteger('IsAktif')->nullable();
            $table->mediumText('Icon')->nullable();
            $table->string('Slug', 255)->nullable();
            $table->string('Url', 255)->nullable();
            $table->string('Method', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('serverfitur');
    }
};
