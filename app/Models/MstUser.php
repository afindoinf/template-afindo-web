<?php

namespace App\Models;

use App\MyModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MstUser extends MyModel
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'mstuser';

    protected $primaryKey = 'IDUser';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'IDUser',
        'NamaLengkap',
        'Alamat',
        'NIP',
        'Username',
        'Password',
        'NoHP',
        'IsAktif',
        'KodeLevel',
        'Email',
        'FotoProfile'
    ];

    public function getKode()
    {
        $tahun = date('Y');
        $data = self::select('IDUser AS kode')
            ->where('IDUser', 'like', '%' . $tahun . '%')
            ->orderByRaw('RIGHT(IDUser, 6) DESC')
            ->first();
        if ($data) {
            $kode = substr($data->kode, -6) + 1;
        } else {
            $kode = 1;
        }
        $bikin_kode = str_pad($kode, 6, '0', STR_PAD_LEFT);
        $kode_jadi = 'USR-' . $tahun . '-' . $bikin_kode;

        return $kode_jadi;
    }

    public function aksesLevel()
    {
        return $this->belongsTo(AksesLevel::class, 'KodeLevel', 'KodeLevel');
    }

    protected $hidden = [
        'Password',
        'remember_token',
    ];

    public function getAuthPassword()
    {
        return $this->Password;
    }
}
