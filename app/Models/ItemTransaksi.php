<?php

namespace App\Models;

use App\MyModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ItemTransaksi extends MyModel
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'itemtransaksi';

    protected $primaryKey = ['NoUrut', 'NoTrans'];

    public $incrementing = false;

    protected $fillable = [
        'NoUrut',
        'QtyDebet',
        'HargaNormal',
        'Total',
        'NoTrans',
        'Keterangan',
        'HargaJadi',
        'QtyKredit',
        'IDSatuan',
        'IDBarang',
        'Konversi',
        'KodeBatch',
        'TglExp',
        'NilaiHPP',
        'DiskonProsen',
        'DiskonNominal',
    ];

    protected $casts = [
        'TglExp' => 'datetime',
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'NoTrans', 'NoTrans');
    }

    public function hargaSatuan()
    {
        return $this->belongsTo(HargaSatuan::class, 'IDSatuan', 'IDSatuan')
            ->where('IDBarang', $this->IDBarang);
    }

    public function mstBarang()
    {
        return $this->belongsTo(MstBarang::class, 'IDBarang', 'IDBarang');
    }
}
