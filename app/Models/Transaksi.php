<?php

namespace App\Models;

use App\MyModel;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaksi extends MyModel
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'transaksi';

    protected $primaryKey = 'NoTrans';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'NoTrans', 'KodeManual', 'TipeTrans', 'JenisTrans', 'JenisBayar', 'MetodeBayar', 'TipeKirim', 'NoReferensi', 'NoFaktur', 'StatusFaktur', 'NoFakturPajak', 'FileFakturPajak', 'IDPerson', 'KetCust', 'TanggalTrans', 'TglPenagihan', 'UmurTempo', 'TglJatuhTempo', 'TotalHarga', 'DiskonProsen', 'DiskonNominal', 'DiskonCOD', 'ProsenDiskonCOD', 'TotalSetelahDiskon', 'PPNProsen', 'PPNNominal', 'Ongkir', 'TotalTagihan', 'NominalDebet', 'NominalKredit', 'NominalRetur', 'TagihanSetelahRetur', 'IsVerified', 'KetVerify', 'IsBayar', 'IsDisiapkan', 'IsDikirim', 'IsSerahCust', 'StatusTrans', 'IsVerifRetur', 'AlasanRetur', 'UserVerify', 'TglVerify', 'UserDisiapkan', 'TglDisiapkan', 'UserKirim', 'TglKirim', 'UserKurirPengirim', 'TglSerahCust', 'TglVerifRetur', 'UserVerifRetur', 'BuktiBayar', 'SuratPesanan', 'NamaBank', 'NoRekBank', 'AtasNamaBank',
    ];

    protected $casts = [
        'TanggalTrans' => 'datetime',
        'TglVerify' => 'datetime',
        'TglDisiapkan' => 'datetime',
        'TglKirim' => 'datetime',
        'TglSerahCust' => 'datetime',
        'TglPenagihan' => 'datetime',
        'TglJatuhTempo' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function mstPerson()
    {
        return $this->belongsTo(MstPerson::class, 'IDPerson', 'IDPerson');
    }

    public function itemTransaksi()
    {
        return $this->hasMany(ItemTransaksi::class, 'NoTrans', 'NoTrans');
    }

    /**
     * Query Scopes
     */
    #[Scope]
    public function scopeOfJenis(Builder $query, string $jenisTrans): void
    {
        $query->where('transaksi.JenisTrans', $jenisTrans);
    }

    #[Scope]
    public function scopePembelian(Builder $query): void
    {
        $query->where('transaksi.JenisTrans', 'PEMBELIAN');
    }

    #[Scope]
    public function scopePenjualan(Builder $query): void
    {
        $query->where('transaksi.JenisTrans', 'PENJUALAN');
    }

    #[Scope]
    public function scopeBayarHutang(Builder $query): void
    {
        $query->where('transaksi.JenisTrans', 'BAYAR HUTANG');
    }

    #[Scope]
    public function scopeTerimaPiutang(Builder $query): void
    {
        $query->where('transaksi.JenisTrans', 'TERIMA PIUTANG');
    }

    #[Scope]
    public function scopeReturJual(Builder $query): void
    {
        $query->where('transaksi.JenisTrans', 'RETUR JUAL');
    }

    #[Scope]
    public function scopeOfPerson(Builder $query, string $idPerson): void
    {
        $query->where('transaksi.IDPerson', $idPerson);
    }

    #[Scope]
    public function scopeOfStatus(Builder $query, string $status): void
    {
        $query->where('transaksi.StatusFaktur', $status);
    }

    #[Scope]
    public function scopeLunas(Builder $query): void
    {
        $query->where('transaksi.StatusFaktur', 'LUNAS');
    }

    #[Scope]
    public function scopeBelumLunas(Builder $query): void
    {
        $query->where('transaksi.StatusFaktur', 'BELUM LUNAS');
    }

    #[Scope]
    public function scopeDateRange(Builder $query, string $from, string $to): void
    {
        $query->whereDate('transaksi.TanggalTrans', '>=', $from)
              ->whereDate('transaksi.TanggalTrans', '<=', $to);
    }

    #[Scope]
    public function scopeThisMonth(Builder $query): void
    {
        $query->whereMonth('transaksi.TanggalTrans', date('m'))
              ->whereYear('transaksi.TanggalTrans', date('Y'));
    }

    #[Scope]
    public function scopeLastMonth(Builder $query): void
    {
        $lastMonth = date('m', strtotime('-1 month'));
        $year = date('Y', strtotime('-1 month'));
        $query->whereMonth('transaksi.TanggalTrans', $lastMonth)
              ->whereYear('transaksi.TanggalTrans', $year);
    }

    #[Scope]
    public function scopeVerified(Builder $query): void
    {
        $query->where('transaksi.IsVerified', 1);
    }

    #[Scope]
    public function scopeBelumVerified(Builder $query): void
    {
        $query->where('transaksi.IsVerified', 0);
    }

    #[Scope]
    public function scopeSudahBayar(Builder $query): void
    {
        $query->where('transaksi.IsBayar', 1);
    }

    #[Scope]
    public function scopeBelumBayar(Builder $query): void
    {
        $query->where('transaksi.IsBayar', 0);
    }

    /**
     * Generate Kode Methods
     */
    public function getKodePembelian()
    {
        $monthYear = date('my');
        $latestTrans = self::where('JenisTrans', 'PEMBELIAN')
            ->where('KodeManual', 'like', '%/BL/S/'.$monthYear)
            ->orderBy('KodeManual', 'desc')
            ->first();

        $nextNumber = 1;
        if ($latestTrans) {
            $parts = explode('/', $latestTrans->KodeManual);
            if (count($parts) >= 4) {
                $currentNumber = intval($parts[0]);
                $nextNumber = $currentNumber + 1;
            }
        }
        $formattedNumber = str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

        return $formattedNumber.'/BL/S/'.$monthYear;
    }

    public function getKodePenjualan()
    {
        $monthYear = date('my');
        $latestTrans = self::where('JenisTrans', 'PENJUALAN')
            ->where('KodeManual', 'like', '%/JL/S/'.$monthYear)
            ->orderBy('KodeManual', 'desc')
            ->first();

        $nextNumber = 1;
        if ($latestTrans) {
            $parts = explode('/', $latestTrans->KodeManual);
            if (count($parts) >= 4) {
                $currentNumber = intval($parts[0]);
                $nextNumber = $currentNumber + 1;
            }
        }
        $formattedNumber = str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

        return $formattedNumber.'/JL/S/'.$monthYear;
    }

    public function getKodeBayarHutang()
    {
        $monthYear = date('my');
        $latestTrans = self::where('JenisTrans', 'BAYAR HUTANG')
            ->where('KodeManual', 'like', '%/BH/S/'.$monthYear)
            ->orderBy('KodeManual', 'desc')
            ->first();

        $nextNumber = 1;
        if ($latestTrans) {
            $parts = explode('/', $latestTrans->KodeManual);
            if (count($parts) >= 4) {
                $currentNumber = intval($parts[0]);
                $nextNumber = $currentNumber + 1;
            }
        }
        $formattedNumber = str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

        return $formattedNumber.'/BH/S/'.$monthYear;
    }

    public function getKodeBayarPiutang()
    {
        $monthYear = date('my');
        $latestTrans = self::where('JenisTrans', 'TERIMA PIUTANG')
            ->where('KodeManual', 'like', '%/TP/S/'.$monthYear)
            ->orderBy('KodeManual', 'desc')
            ->first();

        $nextNumber = 1;
        if ($latestTrans) {
            $parts = explode('/', $latestTrans->KodeManual);
            if (count($parts) >= 4) {
                $currentNumber = intval($parts[0]);
                $nextNumber = $currentNumber + 1;
            }
        }
        $formattedNumber = str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

        return $formattedNumber.'/TP/S/'.$monthYear;
    }

    public function getKodeReturPenjualan()
    {
        $monthYear = date('my');
        $latestTrans = self::where('JenisTrans', 'RETUR JUAL')
            ->where('KodeManual', 'like', '%/RJ/S/'.$monthYear)
            ->orderBy('KodeManual', 'desc')
            ->first();

        $nextNumber = 1;
        if ($latestTrans) {
            $parts = explode('/', $latestTrans->KodeManual);
            if (count($parts) >= 4) {
                $currentNumber = intval($parts[0]);
                $nextNumber = $currentNumber + 1;
            }
        }
        $formattedNumber = str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

        return $formattedNumber.'/RJ/S/'.$monthYear;
    }

    public function getKodeTrans()
    {
        $monthYear = date('my');

        return $this->createId('TRX-'.$monthYear, 'NoTrans', $this->table);
    }
}
