<?php

namespace App\Http\Controllers\Transaksi;

use App\Models\MstPerson;
use App\Models\Transaksi;
use App\Models\HargaSatuan;
use App\Models\DiskonBarang;
use App\Models\PenyesuaianStok;
use Illuminate\Http\Request;
use App\Models\ItemTransaksi;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use function GuzzleHttp\json_encode;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class ReturJualController extends Controller
{
    private $menu = 'Verifikasi Retur Jual';
    private $transaksi;
    private $person;
    private $item;
    private $akses;

    public function __construct()
    {
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->transaksi = new Transaksi();
        $this->person = new MstPerson();
        $this->item = new ItemTransaksi();
        $this->akses = $this->getAkses();
    }

    public function getIndex(Request $request)
    {
        $columns = [
            [
                "data" => null,
                "orderable" => false,
                "searchable" => false,
                "name" => "checkbox",
                "width" => "5%"
            ],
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
                "name" => "Tanggal Transaksi",
                "cetak" => true
            ],
            [
                "data" => "KodeManual",
                "name" => "No. Transaksi",
                "cetak" => true
            ],
            [
                "data" => "NoFakturPajak",
                "name" => "No. Faktur",
                "cetak" => true
            ],
            [
                "data" => "NamaUsaha",
                "name" => "Nama Usaha",
                "cetak" => true
            ],
            [
                "data" => "NamaPIC",
                "name" => "Nama PIC",
                "cetak" => true
            ],
            [
                "data" => "NominalRetur",
                "name" => "Nominal Retur",
                "class" => "text-right",
                "cetak" => true
            ],
            [
                "data" => "TagihanSetelahRetur",
                "name" => "Tagihan Setelah Retur",
                "class" => "text-right",
                "cetak" => true
            ],
            [
                "orderable" => false,
                "class" => "text-center",
                "data" => "action",
                "name" => "#",
                "cetak" => false,
                "width" => "15%"
            ],
        ];

        $buttons = [];
        if ($this->akses->PrintData) {
            $buttons[] = [
                "type" => "action",
                "label" => "Cetak Nota Retur",
                'url' => url('verifikasi-retur-jual/cetak-faktur'),
                'method' => 'get'
            ];
        }

        $config = [
            "ajaxUrl" => url('verifikasi-retur-jual/listdata'),
            "columns" => $columns,
            "buttons" => $buttons,
            "title" => "Verifikasi Retur Jual"
        ];

        $personList = $this->person->getRows([
            'select' => [
                'IDPerson',
                'NamaUsaha'
            ],
            'where' => [
                ['IsSupplier', '=', 0],
            ]
        ])['data'];

        return view('transaksi.retur-jual.index', [
            'config' => $config,
            'title' => 'Verifikasi Retur Jual',
            'personList' => $personList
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

        $params['where'] = [
            [DB::raw('DATE(TanggalTrans)'), '>=', $tglawal],
            [DB::raw('DATE(TanggalTrans)'), '<=', $tglakhir],
            ['JenisTrans', '=', 'RETUR JUAL'],
            ['IsVerifRetur', '!=', 1],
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
                'param' => 'left'
            ]
        ];
        $params['select'] = [
            'transaksi.*',
            'mstperson.NamaUsaha',
            'mstperson.NamaPIC'
        ];

        $params['pre_datatable'] = function ($datatable) {
            return $datatable
                ->editColumn('TanggalTrans', function ($row) {
                    return date('d-m-Y', strtotime($row->TanggalTrans));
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
                        $button .= '<a style="padding:3px;" class="text-info" href="' . url('verifikasi-retur-jual/detail/' . my_encrypt($row->NoTrans)) . '"><i class="bx bx-show"></i> </a>';
                    }
                    return $button;
                })
                ->setRowAttr([
                    'data-id' => function ($row) {
                        return my_encrypt_aday($row->NoTrans);
                    },
                ])
                ->rawColumns(['action']);
        };

        return $this->transaksi->getRows($params);
    }

    public function getDetail(Request $request, ?string $kode = null)
    {
        if (!isset($kode)) {
            return redirect()->back()->with('error', 'Kode transaksi tidak valid.');
        }

        $NoTrans = Purify::clean(my_decrypt($kode));
        $data = $this->transaksi->getRow([
            'select' => [
                'transaksi.*',
                'mstperson.NamaUsaha',
                'mstperson.NamaPIC'
            ],
            'where' => [
                'NoTrans' => $NoTrans
            ],
            'join' => [
                [
                    'table' => 'mstperson',
                    'on' => ['mstperson.IDPerson', 'transaksi.IDPerson'],
                    'param' => 'left'
                ]
            ]
        ])['data'];

        if (!$data) {
            return redirect()->back()->with('error', 'Data transaksi tidak ditemukan.');
        }

        if (isset($data['TanggalTrans']) && $data['TanggalTrans']) {
            $data['TanggalTrans'] = date('Y-m-d', strtotime($data['TanggalTrans']));
        }

        $itemList = $this->item->getRows([
            'select' => [
                'itemtransaksi.*',
                'mstbarang.NamaBarang'
            ],
            'where' => [
                ['itemtransaksi.NoTrans', '=', $NoTrans],
            ],
            'join' => [
                [
                    'table' => 'mstbarang',
                    'on' => ['mstbarang.IDBarang', 'itemtransaksi.IDBarang'],
                    'param' => 'left'
                ]
            ]
        ])['data'];

        $dataPenjualan = $this->transaksi->getRow([
            'select' => [
                'transaksi.*'
            ],
            'where' => [
                'NoTrans' => $data['NoReferensi']
            ]
        ])['data'];

        return view('transaksi.retur-jual.detail', [
            'data' => $data,
            'itemList' => $itemList,
            'dataPenjualan' => $dataPenjualan
        ]);
    }

    public function postProses(Request $request)
    {
        try {
            $noTrans = $request->input('NoTrans');
            if (!$noTrans) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nomor transaksi tidak ditemukan'
                ]);
            }

            $transaksi = $this->transaksi->where('NoTrans', $noTrans)->first();

            if (!$transaksi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaksi tidak ditemukan'
                ]);
            }

            if ($transaksi->JenisTrans !== 'RETUR JUAL') {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaksi bukan retur jual'
                ]);
            }

            $updateData = [
                'TglVerifRetur' => now(),
                'UserVerifRetur' => Auth::user()->IDUser ?? 'System',
                'IsVerifRetur' => 1
            ];

            $result = $this->transaksi->updateData($updateData, ['NoTrans' => $noTrans]);

            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'Retur berhasil diproses'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memproses retur'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
}
