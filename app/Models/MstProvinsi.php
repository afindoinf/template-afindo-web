<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\MyModel;

class MstProvinsi extends MyModel
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'mstprovinsi';
    protected $primaryKey = 'IDProv';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'IDProv',
        'NamaProv'
    ];

    public function mstKabupaten()
    {
        return $this->hasMany(MstKabupaten::class, 'IDProv', 'IDProv');
    }
}