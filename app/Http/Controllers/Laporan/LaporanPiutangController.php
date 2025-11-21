<?php

namespace App\Http\Controllers\Laporan;

use App\Exports\LaporanPiutangExport;
use App\Http\Controllers\Controller;
use App\Models\ItemTransaksi;
use App\Models\MstPerson;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Maatwebsite\Excel\Facades\Excel;
use Stevebauman\Purify\Facades\Purify;

class LaporanPiutangController extends Controller
{
    private $menu = 'Laporan Piutang';

    private $transaksi;

    private $person;

    private $item;

    private $akses;

    public function __construct()
    {
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->transaksi = new Transaksi;
        $this->person = new MstPerson;
        $this->item = new ItemTransaksi;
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
                'class' => 'text-center',
                'cetak' => true,
            ],
            [
                'data' => 'KodeManual',
                'name' => 'No. Transaksi',
                'cetak' => true,
            ],
            [
                'data' => 'NoFakturPajak',
                'name' => 'No. Faktur Pajak',
                'cetak' => true,
            ],
            [
                'data' => 'NamaUsaha',
                'name' => 'Nama Customer',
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
                'class' => 'text-center',
                'cetak' => true,
            ],
            [
                'data' => 'TglBayar',
                'name' => 'Tgl. Bayar',
                'class' => 'text-center',
                'cetak' => true,
            ],
            [
                'data' => 'TotalTagihan',
                'name' => 'Total Piutang',
                'class' => 'text-right',
                'cetak' => true,
            ],
            [
                'data' => 'StatusFaktur',
                'name' => 'Status Piutang',
                'class' => 'text-center',
                'cetak' => true,
            ],
            [
                'orderable' => false,
                'class' => 'text-center',
                'data' => 'action',
                'name' => '#',
                'cetak' => false,
                'width' => '15%',
            ],
        ];

        $buttons = [];

        if ($this->akses->PrintData) {
            $buttons[] = [
                'type' => 'pdf',
                'label' => 'Cetak PDF',
                'url' => url('laporan-piutang/cetak-pdf'),
            ];
        }

        if ($this->akses->PrintData) {
            $buttons[] = [
                'type' => 'excel',
                'label' => 'Export Excel',
                'url' => url('laporan-piutang/export-excel'),
            ];
        }

        $config = [
            'ajaxUrl' => url('laporan-piutang/listdata'),
            'columns' => $columns,
            'buttons' => $buttons,
            'title' => 'Laporan Piutang',
        ];

        $personList = $this->person->getRows([
            'select' => [
                'IDPerson',
                'NamaUsaha',
            ],
            'where' => [
                ['IsSupplier', '=', 0],
            ],
        ])['data'];

        return view('laporan.piutang.index', [
            'config' => $config,
            'title' => 'Laporan Piutang',
            'personList' => $personList,
        ]);
    }

    public function getListdata(Request $request)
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
            ['transaksi.JenisTrans', '=', 'PENJUALAN'],
            ['transaksi.StatusTrans', '=', 'SELESAI'],
        ];

        $customer = Purify::clean($params['customer']) ?? '';
        unset($params['customer']);
        if ($customer != '') {
            $params['where'][] = ['transaksi.IDPerson', '=', my_decrypt($customer)];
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
                ->addColumn('action', function ($row) {
                    $button = '';
                    if ($this->akses->EditData) {
                        $button .= '<a style="padding:3px;" class="text-primary" href="'.url('laporan-piutang/detail/'.my_encrypt($row->NoTrans)).'" title="Detail"><i class="bx bx-show"></i> </a>';
                    }

                    return $button;
                })
                ->rawColumns(['action', 'StatusFaktur']);
        };

        return $this->transaksi->getRows($params);
    }

    public function getDetail(Request $request, ?string $kode = null)
    {
        $x = [];
        if (isset($kode)) {
            $NoTrans = Purify::clean(my_decrypt($kode));
            $data = $this->transaksi->getRow(
                [
                    'select' => [
                        'transaksi.*',
                        'mstperson.NamaUsaha',
                        'mstperson.NamaPIC',
                    ],
                    'join' => [
                        [
                            'table' => 'mstperson',
                            'on' => ['mstperson.IDPerson', 'transaksi.IDPerson'],
                            'param' => 'left',
                        ],
                    ],
                    'where' => [
                        'NoTrans' => $NoTrans,
                    ],
                ]
            )['data'];

            if (isset($data['TanggalTrans']) && $data['TanggalTrans']) {
                $data['TanggalTrans'] = date('Y-m-d', strtotime($data['TanggalTrans']));
            }

            $x['data'] = $data;

            $x['itemList'] = $this->item->getRows([
                'select' => [
                    'itemtransaksi.*',
                    'mstbarang.NamaBarang',
                ],
                'where' => [
                    ['itemtransaksi.NoTrans', '=', $NoTrans],
                ],
                'join' => [
                    [
                        'table' => 'mstbarang',
                        'on' => ['mstbarang.IDBarang', 'itemtransaksi.IDBarang'],
                        'param' => 'left',
                    ],
                ],
            ])['data'];
        }

        $x['personList'] = $this->person->getRows([
            'select' => [
                'IDPerson',
                'NamaUsaha',
            ],
            'where' => [
                ['IsSupplier', '=', 0],
            ],
        ])['data'];

        return view('laporan.piutang.detail', $x);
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
            ['transaksi.JenisTrans', '=', 'PENJUALAN'],
            ['transaksi.StatusTrans', '=', 'SELESAI'],
        ];

        $customer = isset($params['customer']) ? Purify::clean($params['customer']) : '';
        if ($customer != '') {
            $where[] = ['transaksi.IDPerson', '=', my_decrypt($customer)];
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

        $pdf = Pdf::loadView('laporan.piutang.cetak-pdf', [
            'data' => $data,
            'periode' => date('d-m-Y', strtotime($tglawal)).' s/d '.date('d-m-Y', strtotime($tglakhir)),
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-piutang-'.date('Y-m-d').'.pdf');
    }

    public function getExportExcel(Request $request)
    {
        $params = $request->all();

        return Excel::download(new LaporanPiutangExport($params), 'laporan-piutang-'.date('Y-m-d').'.xlsx');
    }
}
