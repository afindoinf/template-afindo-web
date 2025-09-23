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
        Schema::create('mstdesa', function (Blueprint $table) {
            $table->string('IDDesa', 5);
            $table->string('IDKec', 5);
            $table->string('IDProv', 5);
            $table->string('IDKab', 5);
            $table->string('NamaDesa', 50)->nullable();
            
            $table->primary(['IDDesa', 'IDKec', 'IDProv', 'IDKab']);
            $table->foreign(['IDKec', 'IDKab', 'IDProv'])->references(['IDKec', 'IDKab', 'IDProv'])->on('mstkecamatan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mstdesa');
    }
};