<?php

namespace App\Models;

use App\MyModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MstSatuan extends MyModel
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'mstsatuan';

    protected $primaryKey = 'IDSatuan';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'IDSatuan',
        'NamaSatuan',
        'KodeSatuan',
        'IsAktif',
    ];

    public function hargaSatuan()
    {
        return $this->hasMany(HargaSatuan::class, 'IDSatuan', 'IDSatuan');
    }
}
