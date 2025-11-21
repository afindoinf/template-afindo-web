<?php

namespace App\Http\Controllers\Laporan;

use App\Exports\LaporanReturExport;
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

class LaporanReturController extends Controller
{
    private $menu = 'Laporan Retur Jual';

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
                'cetak' => true,
            ],
            [
                'data' => 'KodeManual',
                'name' => 'No. Transaksi',
                'cetak' => true,
            ],
            [
                'data' => 'NoFakturPajak',
                'name' => 'No. Faktur',
                'cetak' => true,
            ],
            [
                'data' => 'NamaUsaha',
                'name' => 'Nama Usaha',
                'cetak' => true,
            ],
            [
                'data' => 'NamaPIC',
                'name' => 'Nama PIC',
                'cetak' => true,
            ],
            [
                'data' => 'NominalRetur',
                'name' => 'Nominal Retur',
                'class' => 'text-right',
                'cetak' => true,
            ],
            [
                'data' => 'TagihanSetelahRetur',
                'name' => 'Tagihan Setelah Retur',
                'class' => 'text-right',
                'cetak' => true,
            ],
            [
                'data' => 'TglVerifRetur',
                'name' => 'Tgl Verifikasi',
                'cetak' => true,
            ],
            [
                'orderable' => false,
                'class' => 'text-center',
                'data' => 'action',
                'name' => '#',
                'cetak' => false,
                'width' => '10%',
            ],
        ];

        $buttons = [];
        if ($this->akses->PrintData) {
            $buttons[] = [
                'type' => 'pdf',
                'label' => 'Cetak PDF',
                'url' => url('laporan-retur/cetak-pdf'),
            ];
            $buttons[] = [
                'type' => 'excel',
                'label' => 'Export Excel',
                'url' => url('laporan-retur/export-excel'),
            ];
        }

        $config = [
            'ajaxUrl' => url('laporan-retur/listdata'),
            'columns' => $columns,
            'buttons' => $buttons,
            'title' => 'Laporan Retur Jual',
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

        return view('laporan.retur.index', [
            'config' => $config,
            'title' => 'Laporan Retur Jual',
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
            [DB::raw('DATE(TanggalTrans)'), '>=', $tglawal],
            [DB::raw('DATE(TanggalTrans)'), '<=', $tglakhir],
            ['JenisTrans', '=', 'RETUR JUAL'],
            ['IsVerifRetur', '=', 1], // Hanya yang sudah diverifikasi
        ];

        $member = Purify::clean($params['member']) ?? '';
        unset($params['member']);
        if ($member != '') {
            $params['where'][] = ['transaksi.IDPerson', '=', my_decrypt($member)];
        }

        $params['join'] = [
            [
                'table' => 'mstperson',
                'on' => ['mstperson.IDPerson', 'transaksi.IDPerson'],
                'param' => 'left',
            ],
        ];
        $params['select'] = [
            'transaksi.*',
            'mstperson.NamaUsaha',
            'mstperson.NamaPIC',
        ];

        $params['pre_datatable'] = function ($datatable) {
            return $datatable
                ->editColumn('TanggalTrans', function ($row) {
                    return date('d-m-Y', strtotime($row->TanggalTrans));
                })
                ->editColumn('TglVerifRetur', function ($row) {
                    return $row->TglVerifRetur ? date('d-m-Y', strtotime($row->TglVerifRetur)) : '-';
                })
                ->editColumn('NominalRetur', function ($row) {
                    return displayNominal($row->NominalRetur ?? 0, '');
                })
                ->editColumn('TagihanSetelahRetur', function ($row) {
                    return displayNominal($row->TagihanSetelahRetur ?? 0, '');
                })
                ->addColumn('action', function ($row) {
                    $button = '';
                    if ($this->akses->ViewData) {
                        $button .= '<a style="padding:3px;" class="text-info" href="'.url('laporan-retur/detail/'.my_encrypt($row->NoTrans)).'"><i class="bx bx-show"></i> </a>';
                    }

                    return $button;
                })
                ->rawColumns(['action']);
        };

        return $this->transaksi->getRows($params);
    }

    public function getDetail(Request $request, ?string $kode = null)
    {
        if (! isset($kode)) {
            return redirect()->back()->with('error', 'Kode transaksi tidak valid.');
        }

        $NoTrans = Purify::clean(my_decrypt($kode));
        $data = $this->transaksi->getRow([
            'select' => [
                'transaksi.*',
                'mstperson.NamaUsaha',
                'mstperson.NamaPIC',
            ],
            'where' => [
                'NoTrans' => $NoTrans,
            ],
            'join' => [
                [
                    'table' => 'mstperson',
                    'on' => ['mstperson.IDPerson', 'transaksi.IDPerson'],
                    'param' => 'left',
                ],
            ],
        ])['data'];

        if (! $data) {
            return redirect()->back()->with('error', 'Data transaksi tidak ditemukan.');
        }

        if (isset($data['TanggalTrans']) && $data['TanggalTrans']) {
            $data['TanggalTrans'] = date('Y-m-d', strtotime($data['TanggalTrans']));
        }

        $itemList = $this->item->getRows([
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

        $dataPenjualan = $this->transaksi->getRow([
            'select' => [
                'transaksi.*',
            ],
            'where' => [
                'NoTrans' => $data['NoReferensi'],
            ],
        ])['data'];

        return view('laporan.retur.detail', [
            'data' => $data,
            'itemList' => $itemList,
            'dataPenjualan' => $dataPenjualan,
        ]);
    }

    public function getCetakPdf(Request $request)
    {
        $params = $request->all();

        $tgl = isset($params['tanggal']) ? Purify::clean($params['tanggal']) : '';
        $member = isset($params['member']) ? Purify::clean($params['member']) : '';

        if ($tgl != '') {
            $tgl = explode(' - ', $tgl);
            $tglawal = date('Y-m-d', strtotime($tgl[0]));
            $tglakhir = date('Y-m-d', strtotime($tgl[1]));
        } else {
            $tglawal = date('Y-m-d', strtotime('-1 month'));
            $tglakhir = date('Y-m-d');
        }

        $query = DB::table('transaksi')
            ->select([
                'transaksi.*',
                'mstperson.NamaUsaha',
                'mstperson.NamaPIC',
            ])
            ->leftJoin('mstperson', 'mstperson.IDPerson', '=', 'transaksi.IDPerson')
            ->where('TanggalTrans', '>=', $tglawal)
            ->where('TanggalTrans', '<=', $tglakhir)
            ->where('JenisTrans', '=', 'RETUR JUAL')
            ->where('IsVerifRetur', '=', 1);

        if (! empty($member)) {
            $query->where('transaksi.IDPerson', '=', my_decrypt($member));
        }

        $data = $query->orderBy('TanggalTrans', 'desc')->get();

        $memberFilter = '';
        if (! empty($member)) {
            $personData = $this->person->getRows([
                'where' => [['IDPerson', '=', my_decrypt($member)]],
            ])['data'];
            $memberFilter = $personData->first()->NamaUsaha ?? '';
        }

        $pdf = Pdf::loadView('laporan.retur.cetak-pdf', [
            'data' => $data,
            'tglawal' => $tglawal,
            'tglakhir' => $tglakhir,
            'memberFilter' => $memberFilter,
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-retur-jual-'.date('Y-m-d').'.pdf');
    }

    public function getExportExcel(Request $request)
    {
        $params = $request->all();

        $safeParams = [
            'tanggal' => isset($params['tanggal']) ? $params['tanggal'] : '',
            'member' => isset($params['member']) ? $params['member'] : '',
        ];

        return Excel::download(new LaporanReturExport($safeParams), 'laporan-retur-jual-'.date('Y-m-d').'.xlsx');
    }
}
