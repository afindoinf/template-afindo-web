<?php

namespace App\Models;

use App\MyModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DiskonBarang extends MyModel
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'diskonbarang';

    protected $primaryKey = ['NoUrut', 'IDSatuan', 'IDBarang'];

    public $incrementing = false;

    protected $fillable = [
        'NoUrut',
        'JumlahAtas',
        'ProsenDiskon',
        'IDSatuan',
        'IDBarang',
        'JumlahBawah',
        'IsSeterusnya',
    ];

    public function hargaSatuan()
    {
        return $this->belongsTo(HargaSatuan::class, 'IDSatuan', 'IDSatuan')
            ->where('IDBarang', $this->IDBarang);
    }

    public function getDiskon($IDBarang, $IDSatuan)
    {
        return $this->where('IDBarang', $IDBarang)->where('IDSatuan', $IDSatuan)->orderBy('JumlahBawah', 'asc')->get();
    }

    public function getNoUrut($IDBarang, $IDSatuan)
    {
        return ($this->where('IDBarang', $IDBarang)
            ->where('IDSatuan', $IDSatuan)
            ->max('NoUrut') ?? 0) + 1;
    }
}
