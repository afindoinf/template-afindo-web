<?php

namespace App\Models;

use App\MyModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MstDesa extends MyModel
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'mstdesa';

    protected $primaryKey = ['IDDesa', 'IDKec', 'IDProv', 'IDKab'];

    public $incrementing = false;

    protected $fillable = [
        'IDDesa',
        'NamaDesa',
        'IDKec',
        'IDKab',
        'IDProv',
    ];

    public function mstKecamatan()
    {
        return $this->belongsTo(MstKecamatan::class, ['IDKec', 'IDKab', 'IDProv'], ['IDKec', 'IDKab', 'IDProv']);
    }

    public function mstPerson()
    {
        return $this->hasMany(MstPerson::class, ['IDDesa', 'IDKec', 'IDProv', 'IDKab'], ['IDDesa', 'IDKec', 'IDProv', 'IDKab']);
    }
}
