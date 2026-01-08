<?php

namespace App\Services;

use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use Stevebauman\Purify\Facades\Purify;

class LaporanPembelianService
{
    protected $transaksiModel;

    public function __construct(Transaksi $transaksiModel)
    {
        $this->transaksiModel = $transaksiModel;
    }

    public function getReportData(array $filters): array
    {
        $parsedFilters = $this->parseFilters($filters);
        $data = $this->fetchReportData($parsedFilters);

        return [
            'items' => $data,
            'periode' => $this->formatPeriode($parsedFilters['tglawal'], $parsedFilters['tglakhir']),
            'filters' => $parsedFilters,
        ];
    }

    protected function parseFilters(array $filters): array
    {
        $tgl = Purify::clean($filters['tanggal'] ?? '');

        if ($tgl != '') {
            $tgl = explode(' - ', $tgl);
            $tglawal = date('Y-m-d', strtotime($tgl[0]));
            $tglakhir = date('Y-m-d', strtotime($tgl[1]));
        } else {
            $tglawal = date('Y-m-d', strtotime('-1 month'));
            $tglakhir = date('Y-m-d');
        }

        return [
            'tglawal' => $tglawal,
            'tglakhir' => $tglakhir,
            'supplier' => Purify::clean($filters['supplier'] ?? ''),
            'status' => Purify::clean($filters['status'] ?? ''),
        ];
    }

    protected function fetchReportData(array $filters): array
    {
        $query = $this->transaksiModel->newQuery()
            ->pembelian()
            ->dateRange($filters['tglawal'], $filters['tglakhir'])
            ->where('transaksi.StatusTrans', 'SELESAI');

        if ($filters['supplier'] != '') {
            $query->ofPerson(my_decrypt($filters['supplier']));
        }

        if ($filters['status'] != '') {
            $query->ofStatus($filters['status']);
        }

        $query->with('mstPerson:IDPerson,NamaUsaha');
        $query->leftJoin('transaksi AS t1', 'transaksi.NoReferensi', '=', 't1.NoTrans');
        $query->select($this->getSelectColumns());
        $query->orderBy('transaksi.TanggalTrans');

        return $query->get()->toArray();
    }

    protected function getSelectColumns(): array
    {
        return [
            'transaksi.NoTrans',
            'transaksi.KodeManual',
            'transaksi.TanggalTrans',
            'transaksi.IDPerson',
            'transaksi.TotalHarga',
            'transaksi.NominalDebet',
            'transaksi.BuktiBayar',
            'transaksi.IsVerified',
            'transaksi.UserVerify',
            'transaksi.TglVerify',
            'transaksi.IsBayar',
            'transaksi.IsDisiapkan',
            'transaksi.UserDisiapkan',
            'transaksi.TglDisiapkan',
            'transaksi.IsDikirim',
            'transaksi.UserKirim',
            'transaksi.TglKirim',
            'transaksi.UserKurirPengirim',
            'transaksi.IsSerahCust',
            'transaksi.TglSerahCust',
            'transaksi.StatusTrans',
            DB::raw('IF(transaksi.MetodeBayar = "COD", transaksi.JenisBayar, t1.JenisBayar) AS JenisBayar'),
            'transaksi.Ongkir',
            'transaksi.TotalTagihan',
            'transaksi.TipeTrans',
            'transaksi.TipeKirim',
            'transaksi.JenisTrans',
            'transaksi.NoReferensi',
            'transaksi.NominalKredit',
            'transaksi.KetVerify',
            'transaksi.KetCust',
            'transaksi.MetodeBayar',
            'transaksi.NoFaktur',
            'transaksi.StatusFaktur',
            'transaksi.TglPenagihan',
            'transaksi.NominalRetur',
            'transaksi.TagihanSetelahRetur',
            'transaksi.IsVerifRetur',
            'transaksi.TglVerifRetur',
            'transaksi.UserVerifRetur',
            'transaksi.NoFakturPajak',
            'transaksi.UmurTempo',
            'transaksi.TglJatuhTempo',
            'transaksi.DiskonProsen',
            'transaksi.DiskonNominal',
            'transaksi.DiskonCOD',
            'transaksi.PPNProsen',
            'transaksi.PPNNominal',
            'transaksi.FileFakturPajak',
            'transaksi.AlasanRetur',
            'mstperson.NamaUsaha',
            DB::raw('IF(transaksi.MetodeBayar = "COD", transaksi.TanggalTrans, t1.TanggalTrans) AS TglBayar'),
        ];
    }

    protected function formatPeriode(string $tglawal, string $tglakhir): string
    {
        return date('d-m-Y', strtotime($tglawal)) . ' s/d ' . date('d-m-Y', strtotime($tglakhir));
    }
}