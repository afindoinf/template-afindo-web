<?php

namespace App\Http\Controllers\Laporan;

use App\Exports\LaporanPembelianExport;
use App\Http\Controllers\Controller;
use App\Models\MstPerson;
use App\Services\LaporanPembelianService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Maatwebsite\Excel\Facades\Excel;

class LaporanPembelianController extends Controller
{
    private $menu = 'Laporan Pembelian';

    private $laporanService;

    private $person;

    private $akses;

    public function __construct(LaporanPembelianService $laporanService, MstPerson $person)
    {
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->laporanService = $laporanService;
        $this->person = $person;
        $this->akses = $this->getAkses();
    }

    public function getIndex(Request $request)
    {
        $columns = [
            [
                'data' => 'DT_RowIndex',
                'orderable' => false,
                'searchable' => false,
                'name' => 'No',
                'class' => 'text-center',
                'cetak' => true,
                'width' => '5%',
            ],
            [
                'data' => 'TanggalTrans',
                'name' => 'Tanggal Transaksi',
                'cetak' => true,
            ],
            [
                'data' => 'KodeManual',
                'name' => 'No. Transaksi',
                'cetak' => true,
            ],
            [
                'data' => 'NoFaktur',
                'name' => 'No. Faktur Supplier',
                'cetak' => true,
            ],
            [
                'data' => 'NamaUsaha',
                'name' => 'Nama Supplier',
                'cetak' => true,
            ],
            [
                'data' => 'UmurTempo',
                'name' => 'Umur Tempo Kredit',
                'class' => 'text-center',
                'cetak' => true,
            ],
            [
                'data' => 'TglJatuhTempo',
                'name' => 'Tgl. Jatuh Tempo',
                'cetak' => true,
            ],
            [
                'data' => 'TglBayar',
                'name' => 'Tgl. Bayar',
                'cetak' => true,
            ],
            [
                'data' => 'TotalTagihan',
                'name' => 'Total Belanja',
                'class' => 'text-right',
                'cetak' => true,
            ],
            [
                'data' => 'StatusFaktur',
                'name' => 'Status Faktur',
                'class' => 'text-center',
                'cetak' => true,
            ],
        ];

        $buttons = [];
        if ($this->akses->PrintData) {
            $buttons[] = [
                'type' => 'pdf',
                'label' => 'Cetak PDF',
                'url' => url('laporan-pembelian/cetak-pdf'),
            ];
            $buttons[] = [
                'type' => 'excel',
                'label' => 'Export Excel',
                'url' => url('laporan-pembelian/export-excel'),
            ];
        }

        $config = [
            'ajaxUrl' => url('laporan-pembelian/listdata'),
            'columns' => $columns,
            'buttons' => $buttons,
            'title' => 'Laporan Pembelian',
        ];

        $personList = $this->person->getRows([
            'select' => ['IDPerson', 'NamaUsaha'],
            'where' => [['IsSupplier', '=', 1]],
        ])['data'];

        return view('laporan.pembelian.index', [
            'config' => $config,
            'title' => 'Laporan Pembelian',
            'personList' => $personList,
        ]);
    }


    public function getCetakPdf(Request $request)
    {
        $reportData = $this->laporanService->getReportData($request->all());

        $pdf = Pdf::loadView('laporan.pembelian.cetak-pdf', [
            'data' => $reportData['items'],
            'periode' => $reportData['periode'],
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-pembelian-' . date('Y-m-d') . '.pdf');
    }

    public function getExportExcel(Request $request)
    {
        $reportData = $this->laporanService->getReportData($request->all());

        return Excel::download(
            new LaporanPembelianExport($reportData['items']),
            'laporan-pembelian-' . date('Y-m-d') . '.xlsx'
        );
    }
}
