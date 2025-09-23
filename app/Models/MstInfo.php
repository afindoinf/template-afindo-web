<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\MyModel;

class MstInfo extends MyModel
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'mstinfo';
    protected $primaryKey = 'IDInfo';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'IDInfo',
        'Judul',
        'IsAktif',
        'Gambar'
    ];

    public function getKode()
    {
        $tahun = date("Ymd");
        $data = self::select("IDInfo AS kode")
            ->where('IDInfo', 'like', '%' . $tahun . '%')
            ->orderByRaw("RIGHT(IDInfo, 4) DESC")
            ->first();
        if ($data) {
            $kode = substr($data->kode, -4) + 1;
        } else {
            $kode =  1;
        }
        $bikin_kode = str_pad($kode, 4, "0", STR_PAD_LEFT);
        $kode_jadi = 'INF-' . $tahun . '-' . $bikin_kode;
        return $kode_jadi;
    }
}
