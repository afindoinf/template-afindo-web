<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\MyModel;

class HargaSatuan extends MyModel
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'hargasatuan';
    protected $primaryKey = ['IDSatuan', 'IDBarang'];
    public $incrementing = false;

    protected $fillable = [
        'IDSatuan',
        'IDBarang',
        'HargaJual',
        'HargaBeli',
        'Konversi',
        'IsDefault',
        'NamaSatuan',
        'NilaiHPP',
        'LastHargaBeli',
        'ProsenMargin'
    ];

    public function getHargaSatuan($IDBarang)
    {
        return $this->where('IDBarang', $IDBarang)->orderBy('IsDefault', 'desc')->get();
    }

    public function mstSatuan()
    {
        return $this->belongsTo(MstSatuan::class, 'IDSatuan', 'IDSatuan');
    }

    public function mstBarang()
    {
        return $this->belongsTo(MstBarang::class, 'IDBarang', 'IDBarang');
    }

    public function diskonBarang()
    {
        return $this->hasMany(DiskonBarang::class, 'IDSatuan', 'IDSatuan')
            ->where('diskonbarang.IDBarang', '=', $this->attributes['IDBarang'] ?? null);
    }

    public function itemTransaksi()
    {
        return $this->hasMany(ItemTransaksi::class, 'IDSatuan', 'IDSatuan')
            ->where('IDBarang', $this->IDBarang);
    }
}
