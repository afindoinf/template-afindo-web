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
        Schema::create('mstuser', function (Blueprint $table) {
            $table->string('IDUser', 20)->primary();
            $table->string('NamaLengkap', 100)->nullable();
            $table->string('UserName', 100)->nullable();
            $table->string('Password', 255)->nullable();
            $table->string('Email', 100)->nullable();
            $table->string('NoHP', 20)->nullable();
            $table->string('Alamat', 255)->nullable();
            $table->string('FotoProfile', 255)->nullable();
            $table->integer('KodeLevel')->nullable();
            $table->tinyInteger('IsAktif')->nullable();
            $table->datetime('LastLogin')->nullable();
            $table->string('SessionID', 255)->nullable();
            $table->string('TokenAPI', 255)->nullable();
            $table->datetime('TglExpiredToken')->nullable();
            $table->string('DeviceID', 255)->nullable();
            $table->string('DeviceType', 50)->nullable();
            $table->string('AppVersion', 20)->nullable();
            $table->string('OSVersion', 50)->nullable();
            $table->string('IPAddress', 50)->nullable();
            $table->string('UserAgent', 255)->nullable();
            $table->datetime('TglDaftar')->nullable();
            $table->string('StatusUser', 20)->nullable();
            $table->string('KetUser', 255)->nullable();
            
            $table->foreign('KodeLevel')->references('KodeLevel')->on('akseslevel');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mstuser');
    }
};