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
        Schema::create('mstperson', function (Blueprint $table) {
            $table->string('IDPerson', 25)->primary();
            $table->string('NamaUsaha', 255)->nullable();
            $table->string('NoHP', 20)->nullable();
            $table->string('Alamat', 255)->nullable();
            $table->string('IDDesa', 20)->nullable();
            $table->string('IDKec', 15)->nullable();
            $table->string('IDKab', 10)->nullable();
            $table->string('IDProv', 5)->nullable();
            $table->datetime('TglRegistrasi')->nullable();
            $table->string('Email', 150)->nullable();
            $table->string('Password', 255)->nullable();
            $table->string('KoorLat', 150)->nullable();
            $table->string('KoorLong', 150)->nullable();
            $table->string('NamaPIC', 255)->nullable();
            $table->tinyInteger('IsSupplier')->nullable();
            $table->datetime('TglVerifikasi')->nullable();
            $table->tinyInteger('IsVerified')->nullable();
            $table->string('NPWP', 255)->nullable();
            $table->string('FileNPWP', 255)->nullable();
            $table->string('KTP', 255)->nullable();
            $table->string('FileKTP', 255)->nullable();
            $table->string('SIA', 255)->nullable();
            $table->string('FileSIA', 255)->nullable();
            $table->string('SIPA', 255)->nullable();
            $table->string('FileSIPA', 255)->nullable();
            $table->string('CDOB', 255)->nullable();
            $table->string('FileCDOB', 255)->nullable();
            $table->string('Spesimen', 255)->nullable();
            $table->string('FileSpesimen', 255)->nullable();
            $table->text('Token')->nullable();
            $table->text('KodeOTP')->nullable();
            $table->text('KodeForgotPass')->nullable();
            $table->text('FcmToken')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mstperson');
    }
};
