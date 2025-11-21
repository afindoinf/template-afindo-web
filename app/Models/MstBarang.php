<?php

namespace App\Models;

use App\MyModel;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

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
        'IsAktif',
    ];

    public function mstProdukTipe()
    {
        return $this->belongsTo(MstProdukTipe::class, 'IDProdukTipe', 'IDProdukTipe');
    }

    public function hargaSatuan()
    {
        return $this->hasMany(HargaSatuan::class, 'IDBarang', 'IDBarang');
    }

    public function defaultHarga()
    {
        return $this->hasOne(HargaSatuan::class, 'IDBarang', 'IDBarang')
            ->where('IsDefault', 1);
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('mstbarang.IsAktif', 1);
    }

    #[Scope]
    protected function withTipe(Builder $query): void
    {
        $query->with('mstProdukTipe');
    }

    #[Scope]
    protected function withDefaultHarga(Builder $query): void
    {
        $query->with('defaultHarga');
    }

    /**
     * Contoh Format: YY-SXXXX (contoh: 25-S0001)
     */
    public function getKode(): string
    {
        $currentYear = date('y');
        $prefix = $currentYear.'-S';

        $lastRecord = $this->where('IDBarang', 'like', $prefix.'%')
            ->orderByRaw('IDBarang DESC')
            ->first();

        if ($lastRecord) {
            $lastNumber = (int) substr($lastRecord->IDBarang, 4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix.str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}
