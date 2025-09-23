<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\MyModel;

class MstBarang extends MyModel
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'mstbarang';
    protected $primaryKey = 'IDBarang';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'IDBarang',
        'NamaBarang',
        'Gambar1',
        'Gambar2',
        'Gambar3',
        'Gambar4',
        'KodeBarang',
        'IDProdukTipe',
        'MinOrder',
        'UOM',
        'Brand',
        'Package',
        'Manufacture',
        'NIE',
        'StatusRetur',
        'IsAktif'
    ];

    public function mstProdukTipe()
    {
        return $this->belongsTo(MstProdukTipe::class, 'IDProdukTipe', 'IDProdukTipe');
    }

    public function hargaSatuan()
    {
        return $this->hasMany(HargaSatuan::class, 'IDBarang', 'IDBarang');
    }

    public function getKode()
    {
        $currentYear = date('y');
        $prefix = $currentYear . '-S';

        $lastRecord = $this->where('IDBarang', 'like', $prefix . '%')
            ->orderByRaw("IDBarang DESC")
            ->first();

        if ($lastRecord) {
            $lastNumber = (int) substr($lastRecord->IDBarang, 4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}
