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
        Schema::create('serversistem', function (Blueprint $table) {
            $table->integer('NoSetting')->primary();
            $table->string('NamaSetting', 50)->nullable();
            $table->text('Value1')->nullable();
            $table->text('Value2')->nullable();
            $table->text('Value3')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('serversistem');
    }
};
