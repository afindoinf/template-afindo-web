<?php

namespace App\Http\Controllers\Laporan;

use App\Exports\LaporanPembelianExport;
use App\Http\Controllers\Controller;
use App\Models\MstPerson;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Maatwebsite\Excel\Facades\Excel;
use Stevebauman\Purify\Facades\Purify;

class LaporanPembelianController extends Controller
{
    private $menu = 'Laporan Pembelian';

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
            'select' => [
                'IDPerson',
                'NamaUsaha',
            ],
            'where' => [
                ['IsSupplier', '=', 1],
            ],
        ])['data'];

        return view('laporan.pembelian.index', [
            'config' => $config,
            'title' => 'Laporan Pembelian',
            'personList' => $personList,
        ]);
    }

    public function xgetListdata(Request $request)
    {
        $params = $request->all();

        $tgl = Purify::clean($params['tanggal']) ?? '';
        unset($params['tanggal']);
        if ($tgl != '') {
            $tgl = explode(' - ', $tgl);
            $tglawal = date('Y-m-d', strtotime($tgl[0]));
            $tglakhir = date('Y-m-d', strtotime($tgl[1]));
        } else {
            $tglawal = date('Y-m-d', strtotime('-1 month'));
            $tglakhir = date('Y-m-d');
        }

        $params['where'] = [
            [DB::raw('DATE(transaksi.TanggalTrans)'), '>=', $tglawal],
            [DB::raw('DATE(transaksi.TanggalTrans)'), '<=', $tglakhir],
            ['transaksi.JenisTrans', '=', 'PEMBELIAN'],
            ['transaksi.StatusTrans', '=', 'SELESAI'],
        ];

        $supplier = Purify::clean($params['supplier']) ?? '';
        unset($params['supplier']);
        if ($supplier != '') {
            $params['where'][] = ['transaksi.IDPerson', '=', my_decrypt($supplier)];
        }

        $status = Purify::clean($params['status']) ?? '';
        unset($params['status']);
        if ($status != '') {
            $params['where'][] = ['transaksi.StatusFaktur', '=', $status];
        }

        $params['join'] = [
            [
                'table' => 'mstperson',
                'on' => ['mstperson.IDPerson', 'transaksi.IDPerson'],
                'param' => 'left',
            ],
            [
                'table' => 'transaksi AS t1',
                'on' => ['transaksi.NoTrans', 't1.NoReferensi'],
                'param' => 'left',
            ],
        ];

        $params['select'] = [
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
            'IF(transaksi.MetodeBayar = "COD", transaksi.JenisBayar, t1.JenisBayar) AS JenisBayar',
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
            'IF(transaksi.MetodeBayar = "COD", transaksi.TanggalTrans, t1.TanggalTrans) AS TglBayar',
        ];

        $params['pre_datatable'] = function ($datatable) {
            return $datatable
                ->editColumn('StatusFaktur', function ($row) {
                    return (@$row->StatusFaktur ?? '') == 'LUNAS' ? '<span class="badge rounded-pill bg-label-success">LUNAS</span>' : '<span class="badge rounded-pill bg-label-warning">BELUM LUNAS</span>';
                })
                ->editColumn('TglBayar', function ($row) {
                    return $row->TglBayar ? date('d-m-Y', strtotime($row->TglBayar)) : '';
                })
                ->editColumn('TglJatuhTempo', function ($row) {
                    return date('d-m-Y', strtotime($row->TglJatuhTempo));
                })
                ->editColumn('TotalTagihan', function ($row) {
                    return displayNominal($row->TotalTagihan, '');
                })
                ->editColumn('TanggalTrans', function ($row) {
                    return date('d-m-Y', strtotime($row->TanggalTrans));
                })
                ->rawColumns(['StatusFaktur']);
        };

        return $this->transaksi->getRows($params);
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

        $where = [
            [DB::raw('DATE(transaksi.TanggalTrans)'), '>=', $tglawal],
            [DB::raw('DATE(transaksi.TanggalTrans)'), '<=', $tglakhir],
            ['transaksi.JenisTrans', '=', 'PEMBELIAN'],
            ['transaksi.StatusTrans', '=', 'SELESAI'],
        ];

        $supplier = isset($params['supplier']) ? Purify::clean($params['supplier']) : '';
        if ($supplier != '') {
            $where[] = ['transaksi.IDPerson', '=', my_decrypt($supplier)];
        }

        $status = isset($params['status']) ? Purify::clean($params['status']) : '';
        if ($status != '') {
            $where[] = ['transaksi.StatusFaktur', '=', $status];
        }

        $data = $this->transaksi->getRows([
            'where' => $where,
            'join' => [
                [
                    'table' => 'mstperson',
                    'on' => ['mstperson.IDPerson', 'transaksi.IDPerson'],
                    'param' => 'left',
                ],

                [
                    'table' => 'transaksi AS t1',
                    'on' => ['transaksi.NoTrans', 't1.NoReferensi'],
                    'param' => 'left',
                ],
            ],
            'select' => [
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
                'IF(transaksi.MetodeBayar = "COD", transaksi.JenisBayar, t1.JenisBayar) AS JenisBayar',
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
                'IF(transaksi.MetodeBayar = "COD", transaksi.TanggalTrans, t1.TanggalTrans) AS TglBayar',
            ],
            'order_by' => 'transaksi.TanggalTrans',
        ])['data'];

        $pdf = Pdf::loadView('laporan.pembelian.cetak-pdf', [
            'data' => $data,
            'periode' => date('d-m-Y', strtotime($tglawal)).' s/d '.date('d-m-Y', strtotime($tglakhir)),
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-pembelian-'.date('Y-m-d').'.pdf');
    }

    public function getExportExcel(Request $request)
    {
        $params = $request->all();

        return Excel::download(new LaporanPembelianExport($params), 'laporan-pembelian-'.date('Y-m-d').'.xlsx');
    }
}
