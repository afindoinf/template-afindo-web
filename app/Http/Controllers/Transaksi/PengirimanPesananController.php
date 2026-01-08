<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\ItemTransaksi;
use App\Models\MstPerson;
use App\Models\MstUser;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;

class PengirimanPesananController extends Controller
{
    private $menu = 'Pengiriman Pesanan';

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
                'data' => null,
                'orderable' => false,
                'searchable' => false,
                'name' => 'checkbox',
                'width' => '5%',
            ],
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
                'data' => 'StatusTrans',
                'name' => 'Status',
                'class' => 'text-center',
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
                'data' => 'MetodeBayar',
                'name' => 'Metode Bayar',
                'class' => 'text-center',
                'cetak' => true,
            ],
            [
                'data' => 'JenisBayar',
                'name' => 'Jenis Bayar',
                'class' => 'text-center',
                'cetak' => true,
            ],
            [
                'data' => 'TotalTagihan',
                'name' => 'Total Penjualan',
                'class' => 'text-right',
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

        $config = [
            'ajaxUrl' => url('pengiriman-pesanan/listdata'),
            'columns' => $columns,
            'buttons' => $buttons,
            'title' => 'Pengiriman Pesanan',
        ];

        // # Konfigurasi kondisi checkbox
        $checkboxCondition = [
            'type' => 'hide_when_equal',
            'field' => 'StatusTransRaw',
            'value' => 'DIKIRIM',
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

        $kurirList = MstUser::where([
            ['IsAktif', '=', 1],
            ['KodeLevel', '=', 2],
        ])->get();

        return view('transaksi.pengiriman-pesanan.index', [
            'config' => $config,
            'title' => 'Pengiriman Pesanan',
            'personList' => $personList,
            'kurirList' => $kurirList ? $kurirList->toArray() : [],
            'checkboxCondition' => $checkboxCondition,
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
            [DB::raw('DATE(TanggalTrans)'), '>=', $tglawal],
            [DB::raw('DATE(TanggalTrans)'), '<=', $tglakhir],
            ['JenisTrans', '=', 'PENJUALAN'],
        ];

        $member = Purify::clean($params['member']) ?? '';
        unset($params['member']);
        if ($member != '') {
            $params['where'][] = ['transaksi.IDPerson', '=', my_decrypt($member)];
        }

        $status = Purify::clean($params['status']) ?? '';
        unset($params['status']);
        if ($status != '') {
            $params['where'][] = ['StatusTrans' => $status];
        } else {
            $params['where'][] = "(StatusTrans = 'DISIAPKAN' OR StatusTrans = 'DIKIRIM')";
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
                ->addColumn('StatusTransRaw', function ($row) {
                    return $row->StatusTrans;
                })
                ->editColumn('StatusTrans', function ($row) {
                    return $row->StatusTrans == 'DISIAPKAN' ? '<span class="badge rounded-pill bg-label-warning">Belum Dikirim</span>' : '<span class="badge rounded-pill bg-label-info">Dikirim</span>';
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
                ->editColumn('MetodeBayar', function ($row) {
                    return $row->MetodeBayar ?? '-';
                })
                ->editColumn('JenisBayar', function ($row) {
                    return $row->JenisBayar ?? '-';
                })
                ->addColumn('action', function ($row) {
                    $button = '';
                    if ($this->akses->ViewData) {
                        $button .= '<a style="padding:3px;" class="text-info" href="' . url('pengiriman-pesanan/detail/' . my_encrypt($row->NoTrans)) . '"><i class="bx bx-show"></i> </a>';
                    }

                    return $button;
                })
                ->setRowAttr([
                    'data-id' => function ($row) {
                        return my_encrypt_aday($row->NoTrans);
                    },
                ])
                ->rawColumns(['action', 'StatusTrans']);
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
                ['itemtransaksi.QtyKredit', '>', 0],
            ],
            'join' => [
                [
                    'table' => 'mstbarang',
                    'on' => ['mstbarang.IDBarang', 'itemtransaksi.IDBarang'],
                    'param' => 'left',
                ],
            ],
        ])['data'];

        return view('transaksi.pengiriman-pesanan.detail', [
            'data' => $data,
            'itemList' => $itemList,
        ]);
    }

    public function postTugaskan(Request $request)
    {
        $params = $request->all();
        $ids = $params['ids'];
        $kurir = my_decrypt($params['kurir']);

        if (empty($ids)) {
            return response()->json([
                'status' => false,
                'message' => 'Tidak ada data yang dipilih untuk dikirim.',
            ], 200);
        }

        $successCount = 0;
        $errorCount = 0;

        foreach ($ids as $encryptedId) {
            try {
                $noTrans = my_decrypt_aday($encryptedId);
                $this->transaksi->updateData([
                    'StatusTrans' => 'DIKIRIM',
                    'IsDikirim' => 1,
                    'UserKirim' => Auth::user()->IDUser,
                    'TglKirim' => now(),
                    'UserKurirPengirim' => $kurir,
                ], ['NoTrans' => $noTrans]);
                $successCount++;
            } catch (\Exception $e) {
                $errorCount++;

                continue;
            }
        }

        return response()->json([
            'status' => true,
            'message' => "Berhasil menugaskan {$successCount} pesanan ke kurir." .
                ($errorCount > 0 ? " {$errorCount} pesanan gagal diproses." : ''),
            'success_count' => $successCount,
            'error_count' => $errorCount,
        ], 200);
    }

    public function postFakturPajak(Request $request)
    {
        try {
            $noTrans = $request->input('NoTrans');
            if (! $noTrans) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nomor transaksi tidak ditemukan',
                ]);
            }

            $transaksi = $this->transaksi->where('NoTrans', $noTrans)->first();

            if (! $transaksi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaksi tidak ditemukan',
                ]);
            }

            $updateData = [];

            // Handle file upload for Faktur Pajak
            if ($request->hasFile('FileFakturPajak')) {
                $result = uploadFilePublic($request->file('FileFakturPajak'), 'fakturpajak');
                if ($result['success']) {
                    $fileName = $result['filename'];
                    $updateData['FileFakturPajak'] = $fileName;
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal mengunggah file faktur pajak: ' . $result['message'],
                    ]);
                }
            }

            // Handle Nomor Faktur Pajak
            if ($request->filled('NoFakturPajak')) {
                $updateData['NoFakturPajak'] = $request->input('NoFakturPajak');
            }

            if (empty($updateData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada data yang diupdate',
                ]);
            }

            $result = $this->transaksi->updateData($updateData, ['NoTrans' => $noTrans]);

            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'Faktur pajak berhasil diupdate',
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengupdate faktur pajak',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ]);
        }
    }
}
