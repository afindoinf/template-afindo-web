<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\MyModel;

class MstKabupaten extends MyModel
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'mstkabupaten';
    protected $primaryKey = ['IDKab', 'IDProv'];
    public $incrementing = false;

    protected $fillable = [
        'IDKab',
        'NamaKab',
        'IDProv'
    ];

    public function mstProvinsi()
    {
        return $this->belongsTo(MstProvinsi::class, 'IDProv', 'IDProv');
    }

    public function mstKecamatan()
    {
        return $this->hasMany(MstKecamatan::class, ['IDKab', 'IDProv'], ['IDKab', 'IDProv']);
    }
}