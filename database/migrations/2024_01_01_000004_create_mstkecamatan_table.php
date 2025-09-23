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
        Schema::create('mstkecamatan', function (Blueprint $table) {
            $table->string('IDKec', 5);
            $table->string('IDKab', 5);
            $table->string('IDProv', 5);
            $table->string('NamaKec', 50)->nullable();
            
            $table->primary(['IDKec', 'IDKab', 'IDProv']);
            $table->foreign(['IDKab', 'IDProv'])->references(['IDKab', 'IDProv'])->on('mstkabupaten');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mstkecamatan');
    }
};