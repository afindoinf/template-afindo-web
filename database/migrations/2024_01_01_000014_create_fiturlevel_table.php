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
        Schema::create('fiturlevel', function (Blueprint $table) {
            $table->integer('KodeLevel');
            $table->integer('KodeFitur');
            $table->tinyInteger('ViewData')->nullable();
            $table->tinyInteger('AddData')->nullable();
            $table->tinyInteger('EditData')->nullable();
            $table->tinyInteger('DeleteData')->nullable();
            $table->tinyInteger('PrintData')->nullable();
            
            // Composite primary key
            $table->primary(['KodeLevel', 'KodeFitur']);
            
            // Foreign key constraint
            $table->foreign('KodeLevel')->references('KodeLevel')->on('akseslevel');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fiturlevel');
    }
};