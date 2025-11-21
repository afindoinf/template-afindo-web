<?php

namespace App\Http\Controllers\Laporan;

use App\Exports\LaporanPenjualanMemberExport;
use App\Http\Controllers\Controller;
use App\Models\MstPerson;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Maatwebsite\Excel\Facades\Excel;
use Stevebauman\Purify\Facades\Purify;

class LaporanPenjualanMemberController extends Controller
{
    private $menu = 'Laporan Penjualan Member';

    private $transaksi;

    private $person;

    private $akses;

    public function __construct()
    {
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->transaksi = new Transaksi;
        $this->person = new MstPerson;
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
                'data' => 'NamaUsaha',
                'name' => 'Nama Member',
                'cetak' => true,
            ],
            [
                'data' => 'JumlahTransaksi',
                'name' => 'Jumlah Transaksi',
                'class' => 'text-center',
                'cetak' => true,
            ],
            [
                'data' => 'TotalPenjualan',
                'name' => 'Total Penjualan',
                'class' => 'text-right',
                'cetak' => true,
            ],
        ];

        $buttons = [];
        if ($this->akses->PrintData) {
            $buttons[] = [
                'type' => 'pdf',
                'label' => 'Cetak PDF',
                'url' => url('laporan-penjualan-member/cetak-pdf'),
            ];
            $buttons[] = [
                'type' => 'excel',
                'label' => 'Export Excel',
                'url' => url('laporan-penjualan-member/export-excel'),
            ];
        }

        $config = [
            'ajaxUrl' => url('laporan-penjualan-member/listdata'),
            'columns' => $columns,
            'buttons' => $buttons,
            'title' => 'Laporan Penjualan Per Member',
        ];

        // Get member list untuk filter
        $memberList = $this->person->getRows([
            'select' => [
                'IDPerson',
                'NamaUsaha',
            ],
            'where' => [
                'IsSupplier' => 0,
            ],
            'order' => 'NamaUsaha ASC',
        ])['data'];

        return view('laporan.penjualan-member.index', [
            'config' => $config,
            'title' => 'Laporan Penjualan Member',
            'memberList' => $memberList,
        ]);
    }

    public function getListdata(Request $request)
    {
        $params = $request->all();

        $tgl = Purify::clean($params['tanggal']) ?? '';
        if ($tgl != '') {
            $tgl = explode(' - ', $tgl);
            $tglawal = date('Y-m-d', strtotime($tgl[0]));
            $tglakhir = date('Y-m-d', strtotime($tgl[1]));
        } else {
            $tglawal = date('Y-m-d', strtotime('-1 month'));
            $tglakhir = date('Y-m-d');
        }

        $member = Purify::clean($params['member']) ?? '';

        // Query untuk mendapatkan rekap penjualan per member
        $query = DB::table('transaksi')
            ->join('mstperson', 'transaksi.IDPerson', '=', 'mstperson.IDPerson')
            ->select(
                'mstperson.IDPerson',
                'mstperson.NamaUsaha',
                DB::raw('COUNT(*) as JumlahTransaksi'),
                DB::raw('SUM(transaksi.TotalTagihan) as TotalPenjualan')
            )
            ->where(DB::raw('DATE(transaksi.TanggalTrans)'), '>=', $tglawal)
            ->where(DB::raw('DATE(transaksi.TanggalTrans)'), '<=', $tglakhir)
            ->where('transaksi.JenisTrans', '=', 'PENJUALAN')
            ->where('transaksi.StatusTrans', '=', 'SELESAI')
            ->where('transaksi.IsBayar', '=', 1)
            ->where('mstperson.IsSupplier', '=', 0);

        if ($member != '') {
            $query->where('mstperson.IDPerson', '=', $member);
        }

        $data = $query->groupBy('mstperson.IDPerson', 'mstperson.NamaUsaha')
            ->orderBy('mstperson.NamaUsaha', 'asc')
            ->get();

        // Format data untuk DataTables
        $formattedData = [];
        $no = 1;
        foreach ($data as $row) {
            $formattedData[] = [
                'DT_RowIndex' => $no++,
                'NamaUsaha' => $row->NamaUsaha,
                'JumlahTransaksi' => number_format($row->JumlahTransaksi, 0, ',', '.'),
                'TotalPenjualan' => displayNominal($row->TotalPenjualan),
            ];
        }

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => count($formattedData),
            'recordsFiltered' => count($formattedData),
            'data' => $formattedData,
        ]);
    }

    public function getCetakPdf(Request $request)
    {
        $params = $request->all();

        $tgl = isset($params['tanggal']) ? Purify::clean($params['tanggal']) : '';
        if ($tgl != '') {
            $tgl = explode(' - ', $tgl);
            $tglawal = date('Y-m-d', strtotime($tgl[0]));
            $tglakhir = date('Y-m-d', strtotime($tgl[1]));
        } else {
            $tglawal = date('Y-m-d', strtotime('-1 month'));
            $tglakhir = date('Y-m-d');
        }

        $member = isset($params['member']) ? Purify::clean($params['member']) : '';

        // Parameter untuk getDatatable
        $datatableParams = [
            'join' => [
                [
                    'table' => 'mstperson',
                    'on' => ['transaksi.IDPerson', 'mstperson.IDPerson'],
                    'param' => 'inner',
                ],
            ],
            'select' => [
                'mstperson.IDPerson',
                'mstperson.NamaUsaha',
                'COUNT(*) as JumlahTransaksi',
                'SUM(transaksi.TotalTagihan) as TotalPenjualan',
            ],
            'where' => [
                [DB::raw('DATE(transaksi.TanggalTrans)'), '>=', $tglawal],
                [DB::raw('DATE(transaksi.TanggalTrans)'), '<=', $tglakhir],
                ['transaksi.JenisTrans', '=', 'PENJUALAN'],
                ['transaksi.StatusTrans', '=', 'SELESAI'],
                ['transaksi.IsBayar', '=', 1],
                ['mstperson.IsSupplier', '=', 0],
            ],
            'groupBy' => ['mstperson.IDPerson', 'mstperson.NamaUsaha'],
            'order_by' => ['mstperson.NamaUsaha', 'asc'],
        ];

        // Filter member jika dipilih
        if ($member != '') {
            $datatableParams['where'][] = ['mstperson.IDPerson', '=', $member];
        }

        // Menggunakan getDatatable dengan result_array = true untuk mendapatkan data mentah
        $result = $this->transaksi->getDatatable($datatableParams, true);
        $data = $result['data'] ?? [];

        // Get member name for filter info
        $memberName = '';
        if ($member != '') {
            $memberData = $this->person->getRows([
                'select' => ['NamaUsaha'],
                'where' => ['IDPerson' => $member],
            ]);
            $memberName = isset($memberData['data']) && count($memberData['data']) > 0 ? $memberData['data'][0]['NamaUsaha'] : '';
        }

        $pdf = Pdf::loadView('laporan.penjualan-member.cetak-pdf', [
            'data' => $data,
            'periode' => date('d-m-Y', strtotime($tglawal)).' s/d '.date('d-m-Y', strtotime($tglakhir)),
            'memberFilter' => $memberName,
        ]);

        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('laporan-penjualan-member-'.date('Y-m-d').'.pdf');
    }

    public function getExportExcel(Request $request)
    {
        $params = $request->all();

        return Excel::download(new LaporanPenjualanMemberExport($params), 'laporan-penjualan-member-'.date('Y-m-d').'.xlsx');
    }
}
