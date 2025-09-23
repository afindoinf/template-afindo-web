<?php

namespace App\Http\Controllers\Laporan;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanPendapatanExport;

class LaporanPendapatanController extends Controller
{
    private $menu = 'Laporan Pendapatan';
    private $transaksi;
    private $akses;

    public function __construct()
    {
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->transaksi = new Transaksi();
        $this->akses = $this->getAkses();
    }

    public function getIndex(Request $request)
    {
        $columns = [
            [
                "data" => "DT_RowIndex",
                "orderable" => false,
                "searchable" => false,
                "name" => "No",
                "class" => "text-center",
                "cetak" => true,
                "width" => "5%"
            ],
            [
                "data" => "TanggalTrans",
                "name" => "Tanggal",
                "cetak" => true
            ],
            [
                "data" => "JumlahTransaksi",
                "name" => "Jumlah Transaksi",
                "class" => "text-center",
                "cetak" => true
            ],
            [
                "data" => "TotalPendapatan",
                "name" => "Total Pendapatan",
                "class" => "text-right",
                "cetak" => true
            ]
        ];

        $buttons = [];
        if ($this->akses->PrintData) {
            $buttons[] = [
                "type" => "pdf",
                "label" => "Cetak PDF",
                "url" => url('laporan-pendapatan/cetak-pdf'),
            ];
            $buttons[] = [
                "type" => "excel",
                "label" => "Export Excel",
                "url" => url('laporan-pendapatan/export-excel'),
            ];
        }

        $config = [
            "ajaxUrl" => url('laporan-pendapatan/listdata'),
            "columns" => $columns,
            "buttons" => $buttons,
            "title" => "Laporan Pendapatan Harian"
        ];

        return view('laporan.pendapatan.index', [
            'config' => $config,
            'title' => 'Laporan Pendapatan'
        ]);
    }

    public function getListdata(Request $request)
    {
        $params = $request->all();

        $tgl = Purify::clean($params['tanggal']) ?? '';
        unset($params['tanggal']);
        if ($tgl != '') {
            $tgl = explode(" - ", $tgl);
            $tglawal = date('Y-m-d', strtotime($tgl[0]));
            $tglakhir = date('Y-m-d', strtotime($tgl[1]));
        } else {
            $tglawal = date("Y-m-d", strtotime('-1 month'));
            $tglakhir = date('Y-m-d');
        }

        $params['select'] = "DATE(TanggalTrans) as TanggalTrans, COUNT(*) as JumlahTransaksi, SUM(NominalDebet) as TotalPendapatan";

        $params['where'] = [
            [DB::raw('DATE(TanggalTrans)'), '>=', $tglawal],
            [DB::raw('DATE(TanggalTrans)'), '<=', $tglakhir],
            ['JenisTrans', '=', 'PENJUALAN'],
            ['StatusTrans', '=', 'SELESAI'],
            ['IsBayar', '=', 1]
        ];

        $params['groupBy'] = 'TanggalTrans';
        $params['orderBy'] = 'TanggalTrans asc';

        // Menggunakan pre_datatable untuk formatting
        $params['pre_datatable'] = function ($datatable) {
            return $datatable
                ->editColumn('TanggalTrans', function ($row) {
                    return date('d-m-Y', strtotime($row->TanggalTrans));
                })
                ->editColumn('JumlahTransaksi', function ($row) {
                    return number_format($row->JumlahTransaksi, 0, ',', '.');
                })
                ->editColumn('TotalPendapatan', function ($row) {
                    return displayNominal($row->TotalPendapatan);
                });
        };

        return $this->transaksi->getRows($params);
    }

    public function getCetakPdf(Request $request)
    {
        $params = $request->all();

        $tgl = isset($params['tanggal']) ? Purify::clean($params['tanggal']) : '';
        if ($tgl != '') {
            $tgl = explode(" - ", $tgl);
            $tglawal = date('Y-m-d', strtotime($tgl[0]));
            $tglakhir = date('Y-m-d', strtotime($tgl[1]));
        } else {
            $tglawal = date("Y-m-d", strtotime('-1 month'));
            $tglakhir = date('Y-m-d');
        }

        // Parameter untuk getDatatable
        $datatableParams = [
            'select' => "DATE(TanggalTrans) as TanggalTrans, COUNT(*) as JumlahTransaksi, SUM(NominalDebet) as TotalPendapatan",
            'where' => [
                [DB::raw('DATE(TanggalTrans)'), '>=', $tglawal],
                [DB::raw('DATE(TanggalTrans)'), '<=', $tglakhir],
                ['JenisTrans', '=', 'PENJUALAN'],
                ['StatusTrans', '=', 'SELESAI'],
                ['IsBayar', '=', 1]
            ],
            'groupBy' => 'TanggalTrans',
            'order_by' => 'TanggalTrans asc'
        ];

        // Menggunakan getDatatable dengan result_array = true untuk mendapatkan data mentah
        $result = $this->transaksi->getRows($datatableParams, true);
        $data = $result['data'] ?? [];

        $pdf = Pdf::loadView('laporan.pendapatan.cetak-pdf', [
            'data' => $data,
            'periode' => date('d-m-Y', strtotime($tglawal)) . ' s/d ' . date('d-m-Y', strtotime($tglakhir))
        ]);

        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('laporan-pendapatan-' . date('Y-m-d') . '.pdf');
    }

    public function getExportExcel(Request $request)
    {
        $params = $request->all();

        return Excel::download(new LaporanPendapatanExport($params), 'laporan-pendapatan-' . date('Y-m-d') . '.xlsx');
    }
}
