<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\ItemTransaksi;
use App\Models\MstPerson;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;

class PelunasanHutangController extends Controller
{
    private $menu = 'Pelunasan Hutang';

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
                'name' => 'Tanggal Pembelian',
                'cetak' => true,
            ],
            [
                'data' => 'KodeManual',
                'name' => 'No. Pembelian',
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
                'data' => 'NoBayar',
                'name' => 'No. Bayar',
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
                'name' => 'StatusFaktur',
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

        $config = [
            'ajaxUrl' => url('pelunasan-hutang/listdata'),
            'columns' => $columns,
            'buttons' => $buttons,
            'title' => 'Pelunasan Hutang',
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

        return view('transaksi.pelunasan-hutang.index', [
            'config' => $config,
            'title' => 'Pelunasan Hutang',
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
            ['transaksi.JenisTrans', '=', 'PEMBELIAN'],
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
            'transaksi.*',
            'mstperson.NamaUsaha',
            't1.TanggalTrans AS TglBayar',
            't1.KodeManual AS NoBayar',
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
                    return number_format($row->TotalTagihan, 0, ',', '.');
                })
                ->editColumn('TanggalTrans', function ($row) {
                    return date('d-m-Y', strtotime($row->TanggalTrans));
                })
                ->addColumn('action', function ($row) {
                    $button = '';
                    if ($this->akses->EditData) {
                        $button .= '<a style="padding:3px;" class="text-primary" href="'.url('pelunasan-hutang/detail/'.my_encrypt($row->NoTrans)).'" title="Detail"><i class="bx bx-show"></i> </a>';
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

            // Check if there's existing payment data
            $existingPayment = $this->transaksi->getRow([
                'where' => [
                    'NoReferensi' => $NoTrans,
                    'JenisTrans' => 'BAYAR HUTANG',
                ],
            ])['data'];

            if ($existingPayment) {
                if (isset($existingPayment['TanggalTrans']) && $existingPayment['TanggalTrans']) {
                    $existingPayment['TanggalTrans'] = date('Y-m-d', strtotime($existingPayment['TanggalTrans']));
                }
                $x['dataHutang'] = $existingPayment;
            }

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
                ['IsSupplier', '=', 1],
            ],
        ])['data'];

        return view('transaksi.pelunasan-hutang.detail', $x);
    }

    public function postStore(Request $request)
    {
        try {
            $data = Purify::clean($request->all());

            if (! isset($data['NoReferensi']) || empty($data['NoReferensi'])) {
                return response()->json([
                    'status' => false,
                    'message' => 'Nomor referensi transaksi tidak valid.',
                ], 400);
            }

            if (! isset($data['KodeManual']) || empty($data['KodeManual'])) {
                return response()->json([
                    'status' => false,
                    'message' => 'Kode manual tidak valid.',
                ], 400);
            }

            if (! isset($data['TanggalTrans']) || empty($data['TanggalTrans'])) {
                return response()->json([
                    'status' => false,
                    'message' => 'Tanggal transaksi harus diisi.',
                ], 400);
            }

            if (! isset($data['JenisBayar']) || empty($data['JenisBayar'])) {
                return response()->json([
                    'status' => false,
                    'message' => 'Jenis bayar harus dipilih.',
                ], 400);
            }

            DB::beginTransaction();

            $isUpdate = isset($data['NoTrans']) && ! empty($data['NoTrans']);
            $existingTrans = null;

            if ($isUpdate) {
                $existingTrans = $this->transaksi->getRow([
                    'where' => ['NoTrans' => $data['NoTrans']],
                ])['data'];

                if (! $existingTrans) {
                    throw new \Exception('Data transaksi yang akan diupdate tidak ditemukan.');
                }
            }

            $refTrans = $this->transaksi->getRow([
                'where' => ['NoTrans' => $data['NoReferensi']],
            ])['data'];

            if (! $refTrans) {
                throw new \Exception('Transaksi referensi tidak ditemukan.');
            }

            if (! $isUpdate && $refTrans['StatusFaktur'] == 'LUNAS') {
                throw new \Exception('Transaksi sudah lunas.');
            }

            $buktiBayarFileName = null;
            $oldBuktiBayar = $isUpdate ? $existingTrans['BuktiBayar'] : null;

            if ($request->hasFile('BuktiBayar')) {
                $file = $request->file('BuktiBayar');

                $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
                $extension = strtolower($file->getClientOriginalExtension());

                if (! in_array($extension, $allowedExtensions)) {
                    throw new \Exception('Format file tidak diizinkan. Gunakan: PDF, JPG, JPEG, PNG.');
                }

                if ($file->getSize() > 2048000) {
                    throw new \Exception('Ukuran file terlalu besar. Maksimal 2MB.');
                }
                $buktiBayarFileName = time().'_'.uniqid().'.'.$extension;
                $file->storeAs('public/buktibayar', $buktiBayarFileName);

                if ($isUpdate && $oldBuktiBayar) {
                    $oldFilePath = storage_path('app/public/buktibayar/'.$oldBuktiBayar);
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }
            } else {
                if ($data['JenisBayar'] == 'TRANSFER' && (! $isUpdate || ! $oldBuktiBayar)) {
                    throw new \Exception('Bukti bayar wajib diupload untuk pembayaran transfer.');
                }
                if ($isUpdate) {
                    $buktiBayarFileName = $oldBuktiBayar;
                }
            }

            $transaksiData = [
                'KodeManual' => $data['KodeManual'],
                'TanggalTrans' => date('Y-m-d', strtotime($data['TanggalTrans'])),
                'JenisTrans' => 'BAYAR HUTANG',
                'IDPerson' => $refTrans['IDPerson'],
                'NoReferensi' => $data['NoReferensi'],
                'TotalTagihan' => $refTrans['TotalTagihan'],
                'JenisBayar' => $data['JenisBayar'],
                'BuktiBayar' => $buktiBayarFileName,
                'IsBayar' => 1,
                'StatusFaktur' => 'LUNAS',
                'IsVerified' => 1,
                'UserVerify' => Auth::id(),
                'TglVerify' => date('Y-m-d H:i:s'),
            ];

            if ($isUpdate) {
                $this->transaksi->updateData($transaksiData, ['NoTrans' => $data['NoTrans']]);
                $message = 'Data pembayaran hutang berhasil diupdate!';
            } else {
                $noTransBaru = $this->transaksi->getKodeTrans();
                $transaksiData['NoTrans'] = $noTransBaru;

                $this->transaksi->insertData($transaksiData);
                $this->transaksi->updateData([
                    'IsVerified' => 1,
                    'UserVerify' => Auth::id(),
                    'TglVerify' => date('Y-m-d H:i:s'),
                    'StatusFaktur' => 'LUNAS',
                    'IsBayar' => 1,
                ], ['NoTrans' => $data['NoReferensi']]);

                $message = 'Data pembayaran hutang berhasil disimpan!';
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => $message,
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            if (isset($buktiBayarFileName) && $buktiBayarFileName && ! $isUpdate) {
                $filePath = storage_path('app/public/buktibayar/'.$buktiBayarFileName);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ], 200);
        }
    }

    public function getGenerateKode()
    {
        try {
            $kode = $this->transaksi->getKodeBayarHutang();

            return response()->json([
                'status' => true,
                'kode' => $kode,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal generate kode: '.$e->getMessage(),
            ], 500);
        }
    }
}
