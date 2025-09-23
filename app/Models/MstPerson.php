<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\MyModel;

class MstPerson extends MyModel
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'mstperson';
    protected $primaryKey = 'IDPerson';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'IDPerson',
        'NamaUsaha',
        'NoHP',
        'Alamat',
        'IDDesa',
        'IDKec',
        'IDKab',
        'IDProv',
        'TglRegistrasi',
        'Email',
        'Password',
        'KoorLat',
        'KoorLong',
        'NamaPIC',
        'IsSupplier',
        'TglVerifikasi',
        'IsVerified',
        'NPWP',
        'FileNPWP',
        'KTP',
        'FileKTP',
        'SIA',
        'FileSIA',
        'SIPA',
        'FileSIPA',
        'CDOB',
        'FileCDOB',
        'Spesimen',
        'FileSpesimen'
    ];

    protected $casts = [
        'TglRegistrasi' => 'datetime',
        'TglVerifikasi' => 'datetime'
    ];

    public function getKodeMember()
    {
        $tahun = date('y'); // Ambil 2 digit tahun terakhir
        $prefix = $tahun . '-PL';
        
        $data = self::select("IDPerson AS kode")
            ->where('IDPerson', 'like', $prefix . '%')
            ->orderByRaw("IDPerson DESC")
            ->first();
        
        if ($data) {
            $kode = (int)substr($data->kode, 6) + 1;
        } else {
            $kode = 1;
        }
        
        $bikin_kode = str_pad($kode, 4, "0", STR_PAD_LEFT);
        $kode_jadi = $prefix . $bikin_kode;
        return $kode_jadi;
    }

    public function getKodeSupplier()
    {
        $tahun = date('y'); // Ambil 2 digit tahun terakhir
        $prefix = $tahun . '-SP';
        
        $data = self::select("IDPerson AS kode")
            ->where('IDPerson', 'like', $prefix . '%')
            ->orderByRaw("IDPerson DESC")
            ->first();
        
        if ($data) {
            $kode = (int)substr($data->kode, 6) + 1;
        } else {
            $kode = 1;
        }
        
        $bikin_kode = str_pad($kode, 4, "0", STR_PAD_LEFT);
        $kode_jadi = $prefix . $bikin_kode;
        return $kode_jadi;
    }
}
