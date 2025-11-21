<?php

namespace App\Models;

use App\MyModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MstKecamatan extends MyModel
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'mstkecamatan';

    protected $primaryKey = ['IDKec', 'IDKab', 'IDProv'];

    public $incrementing = false;

    protected $fillable = [
        'IDKec',
        'NamaKec',
        'IDKab',
        'IDProv',
    ];

    public function mstKabupaten()
    {
        return $this->belongsTo(MstKabupaten::class, ['IDKab', 'IDProv'], ['IDKab', 'IDProv']);
    }

    public function mstDesa()
    {
        return $this->hasMany(MstDesa::class, ['IDKec', 'IDKab', 'IDProv'], ['IDKec', 'IDKab', 'IDProv']);
    }
}
