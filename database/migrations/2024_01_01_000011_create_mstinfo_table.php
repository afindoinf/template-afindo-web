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
        Schema::create('mstinfo', function (Blueprint $table) {
            $table->string('IDInfo', 25)->primary();
            $table->string('JudulInfo', 100)->nullable();
            $table->text('IsiInfo')->nullable();
            $table->string('FotoInfo', 255)->nullable();
            $table->datetime('TglInfo')->nullable();
            $table->string('UserInfo', 50)->nullable();
            $table->tinyInteger('IsActive')->nullable();
            $table->string('KetInfo', 255)->nullable();
            $table->string('TipeInfo', 20)->nullable();
            $table->integer('ViewCount')->nullable();
            $table->string('TagInfo', 255)->nullable();
            $table->string('StatusInfo', 20)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mstinfo');
    }
};