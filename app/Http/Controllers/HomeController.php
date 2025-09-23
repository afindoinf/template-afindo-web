<?php

namespace App\Http\Controllers;

use DateTime;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;
use App\Models\Mstloket;
use App\Models\Transaksi;
use App\Models\MstPerson;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    private $menu = 'Dashboard';
    private $akses;

    private $transaksi;
    private $mstperson;

    public function __construct()
    {
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->transaksi = new Transaksi();
        $this->mstperson = new MstPerson();
        $this->akses = $this->getAkses();
    }

    public function index(Request $request)
    {
        $tglawal = date('Y-m-01');
        $tglakhir = date('Y-m-d');

        $pendapatanResult = $this->transaksi->getRows([
            'select' => 'SUM(TotalTagihan) as TotalPendapatan',
            'where' => [
                [DB::raw('DATE(TanggalTrans)'), '>=', $tglawal],
                [DB::raw('DATE(TanggalTrans)'), '<=', $tglakhir],
                ['JenisTrans', '=', 'PENJUALAN'],
                ['StatusTrans', '=', 'SELESAI'],
                ['IsBayar', '=', 1]
            ]
        ], true);

        $pendapatanBulanIni = $pendapatanResult['data'][0]->TotalPendapatan ?? 0;

        $jumlahMemberResult = $this->mstperson->getRows([
            'select' => 'COUNT(*) as TotalMember',
            'where' => [
                ['IsSupplier', '=', 0]
            ]
        ], true);

        $jumlahMember = $jumlahMemberResult['data'][0]->TotalMember ?? 0;

        $dataPembelian = [];
        $tahunSekarang = date('Y');
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $tglawal = $tahunSekarang . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '-01';
            $tglakhir = date('Y-m-t', strtotime($tglawal));

            $pembelianResult = $this->transaksi->getRows([
                'select' => 'SUM(TotalTagihan) as TotalPembelian',
                'where' => [
                    [DB::raw('DATE(TanggalTrans)'), '>=', $tglawal],
                    [DB::raw('DATE(TanggalTrans)'), '<=', $tglakhir],
                    ['JenisTrans', '=', 'PEMBELIAN'],
                    ['StatusTrans', '=', 'SELESAI']
                ]
            ], true);

            $dataPembelian[] = round($pembelianResult['data'][0]->TotalPembelian ?? 0);
        }

        $dataPenjualan = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $tglawal = $tahunSekarang . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '-01';
            $tglakhir = date('Y-m-t', strtotime($tglawal));

            $penjualanResult = $this->transaksi->getRows([
                'select' => 'SUM(TotalTagihan) as TotalPenjualan',
                'where' => [
                    [DB::raw('DATE(TanggalTrans)'), '>=', $tglawal],
                    [DB::raw('DATE(TanggalTrans)'), '<=', $tglakhir],
                    ['JenisTrans', '=', 'PENJUALAN'],
                    ['StatusTrans', '=', 'SELESAI']
                ]
            ], true);

            $dataPenjualan[] = round($penjualanResult['data'][0]->TotalPenjualan ?? 0);
        }

        $bulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        $maxPembelian = max($dataPembelian);
        $maxPenjualan = max($dataPenjualan);
        $maxChart = max($maxPembelian, $maxPenjualan);

        $maxChart = $maxChart * 1.2;

        return view('home', compact(
            'pendapatanBulanIni',
            'jumlahMember',
            'dataPembelian',
            'dataPenjualan',
            'bulan',
            'maxChart'
        ));
    }
}
