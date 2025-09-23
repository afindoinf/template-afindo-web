<?php

namespace App\Models;

use App\MyModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class PenyesuaianStok extends MyModel
{

    use HasFactory;

    public $timestamps = false;
    protected $table = 'penyesuaianstok';
    protected $primaryKey = 'NoPenyesuaian';
    public $incrementing = false;

    protected $fillable = [
        'NoPenyesuaian',
        'IDBarang',
        'IDSatuan',
        'KodeBatch',
        'Konversi',
        'TglExp',
        'TglPenyesuaian',
        'Stok',
        'StokLama'
    ];

    public function hitungStok($idBarang, $idSatuan, $kodeBatch)
    {
        $hariIni = date('Y-m-d');
        $akhirPenyesuaian = date('2020-01-01');
        $stok = 0;
        $penyesuaian = PenyesuaianStok::where('IDBarang', $idBarang)
            ->where('IDSatuan', $idSatuan)
            ->where('KodeBatch', $kodeBatch)
            ->where('TglPenyesuaian', '<=', $hariIni)
            ->orderBy('TglPenyesuaian', 'desc')
            ->first();
        if ($penyesuaian) {
            //$stok = (@$penyesuaian->Stok ?? 0) * (@$penyesuaian->Konversi ?? 1);
            $stok = (@$penyesuaian->Stok ?? 0);
            $akhirPenyesuaian = @$penyesuaian->TglPenyesuaian;
        }

        $itemTransactions = ItemTransaksi::join('transaksi', 'itemtransaksi.NoTrans', '=', 'transaksi.NoTrans')
            ->where('itemtransaksi.IDBarang', $idBarang)
            ->where('itemtransaksi.IDSatuan', $idSatuan)
            ->where('itemtransaksi.KodeBatch', $kodeBatch)
            ->where('transaksi.TanggalTrans', '>', $akhirPenyesuaian)
            ->select(
                'itemtransaksi.*',
                'transaksi.TanggalTrans',
                //DB::raw('(COALESCE(itemtransaksi.QtyDebet, 0) - COALESCE(itemtransaksi.QtyKredit, 0)) * COALESCE(itemtransaksi.Konversi, 1) as StokMovement')
                DB::raw('(COALESCE(itemtransaksi.QtyDebet, 0) - COALESCE(itemtransaksi.QtyKredit, 0)) as StokMovement')
            )
            ->orderBy('transaksi.TanggalTrans', 'desc')
            ->get();

        $totalStokMovement = $itemTransactions->sum('StokMovement');
        $finalStok = $stok + $totalStokMovement;

        return $finalStok;
    }

    public function getKodeTrans()
    {
        $monthYear = date('my');
        return $this->createId('STK-' . $monthYear, 'NoPenyesuaian', $this->table);
    }
}
