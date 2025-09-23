<?php

namespace App\Models;

use App\MyModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MstProdukTipe extends MyModel
{
    use HasFactory;
    protected $table = 'mstproduktipe';
    protected $primaryKey = 'IDProdukTipe';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'IDProdukTipe',
        'NamaProdukTipe',
        'IsAktif'
    ];

    // Generate ID otomatis untuk tipe produk
    public function getKode()
    {
        $tahun = date("Y");
        $data = self::select("IDProdukTipe AS kode")
            ->where('IDProdukTipe', 'like', '%' . $tahun . '%')
            ->orderByRaw("RIGHT(IDProdukTipe, 6) DESC")
            ->first();
        if ($data) {
            $kode = substr($data->kode, -6) + 1;
        } else {
            $kode = 1;
        }
        $bikin_kode = str_pad($kode, 6, "0", STR_PAD_LEFT);
        $kode_jadi = 'TIP-' . $tahun . '-' . $bikin_kode;
        return $kode_jadi;
    }

    // Relationship with MstBarang
    public function mstBarang()
    {
        return $this->hasMany(MstBarang::class, 'IDProdukTipe', 'IDProdukTipe');
    }
}
