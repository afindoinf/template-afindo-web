<?php

namespace App\Models;

use App\MyModel;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Thiagoprz\CompositeKey\HasCompositeKey;

class HargaSatuan extends MyModel
{
    use HasCompositeKey;
    use HasFactory;

    public $timestamps = false;

    protected $table = 'hargasatuan';

    protected $primaryKey = ['IDBarang', 'IDSatuan'];

    public $incrementing = false;

    protected $fillable = [
        'IDBarang',
        'IDSatuan',
        'HargaBeli',
        'LastHargaBeli',
        'HargaJual',
        'Konversi',
        'IsDefault',
        'ProsenMargin',
    ];

    public function mstBarang()
    {
        return $this->belongsTo(MstBarang::class, 'IDBarang', 'IDBarang');
    }

    public function mstSatuan()
    {
        return $this->belongsTo(MstSatuan::class, 'IDSatuan', 'IDSatuan');
    }

    #[Scope]
    protected function ofBarang(Builder $query, string $idBarang): void
    {
        $query->where('hargasatuan.IDBarang', $idBarang);
    }

    #[Scope]
    protected function ofSatuan(Builder $query, string $idSatuan): void
    {
        $query->where('hargasatuan.IDSatuan', $idSatuan);
    }

    #[Scope]
    protected function defaultOnly(Builder $query): void
    {
        $query->where('hargasatuan.IsDefault', 1);
    }

    #[Scope]
    protected function defaultFirst(Builder $query): void
    {
        $query->orderByRaw('CASE WHEN IsDefault = 1 THEN 0 ELSE 1 END');
    }

    #[Scope]
    protected function hargaBeliRange(Builder $query, ?float $min = null, ?float $max = null): void
    {
        if ($min !== null) {
            $query->where('hargasatuan.HargaBeli', '>=', $min);
        }

        if ($max !== null) {
            $query->where('hargasatuan.HargaBeli', '<=', $max);
        }
    }

    #[Scope]
    protected function hargaJualRange(Builder $query, ?float $min = null, ?float $max = null): void
    {
        if ($min !== null) {
            $query->where('hargasatuan.HargaJual', '>=', $min);
        }

        if ($max !== null) {
            $query->where('hargasatuan.HargaJual', '<=', $max);
        }
    }
}
