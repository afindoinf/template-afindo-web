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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->string('NoTrans', 25)->primary();
            $table->string('KodeManual', 50)->nullable();
            $table->datetime('TanggalTrans')->nullable();
            $table->string('IDPerson', 25)->nullable();
            $table->double('TotalHarga')->nullable();
            $table->double('Promo')->nullable();
            $table->double('Tagihan')->nullable();
            $table->double('NominalDebet')->nullable();
            $table->string('BuktiBayar', 255)->nullable();
            $table->tinyInteger('IsVerified')->nullable();
            $table->string('UserVerify', 20)->nullable();
            $table->datetime('TglVerify')->nullable();
            $table->tinyInteger('IsBayar')->nullable();
            $table->tinyInteger('IsDisiapkan')->nullable();
            $table->string('UserDisiapkan', 20)->nullable();
            $table->datetime('TglDisiapkan')->nullable();
            $table->tinyInteger('IsDikirim')->nullable();
            $table->string('UserKirim', 20)->nullable();
            $table->datetime('TglKirim')->nullable();
            $table->string('UserKurirPengirim', 20)->nullable();
            $table->tinyInteger('IsSerahCust')->nullable();
            $table->datetime('TglSerahCust')->nullable();
            $table->string('StatusTrans', 20)->nullable();
            $table->string('JenisBayar', 20)->nullable();
            $table->double('Ongkir')->nullable();
            $table->double('TotalTagihan')->nullable();
            $table->string('TipeTrans', 20)->nullable();
            $table->string('TipeKirim', 20)->nullable();
            $table->string('JenisTrans', 20)->nullable();
            $table->string('NoReferensi', 25)->nullable();
            $table->double('NominalKredit')->nullable();
            $table->string('KetVerify', 255)->nullable();
            $table->string('KetCust', 255)->nullable();
            $table->string('MetodeBayar', 20)->nullable();
            $table->string('NoFaktur', 100)->nullable();
            $table->string('StatusFaktur', 20)->nullable();
            $table->datetime('TglPenagihan')->nullable();
            $table->double('NominalRetur')->nullable();
            $table->double('TagihanSetelahRetur')->nullable();
            $table->integer('QtyRetur')->nullable();
            $table->tinyInteger('IsVerifRetur')->nullable();
            $table->datetime('TglVerifRetur')->nullable();
            $table->string('UserVerifRetur', 50)->nullable();
            $table->string('NoFakturPajak', 100)->nullable();
            $table->integer('UmurTempo')->nullable();
            $table->datetime('TglJatuhTempo')->nullable();
            $table->double('DiskonProsen')->nullable();
            $table->double('DiskonNominal')->nullable();
            $table->double('DiskonCOD')->nullable();
            $table->double('PPNProsen')->nullable();
            $table->double('PPNNominal')->nullable();
            $table->string('FileFakturPajak', 255)->nullable();
            $table->text('AlasanRetur')->nullable();
            
            $table->foreign('IDPerson')->references('IDPerson')->on('mstperson');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};