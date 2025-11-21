<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\HargaSatuan;
use App\Models\ItemTransaksi;
use App\Models\MstPerson;
use App\Models\ServerSistem;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;

class PembelianController extends Controller
{
    private $menu = 'Pembelian Barang';

    private $transaksi;

    private $person;

    private $harga;

    private $item;

    private $akses;

    public function __construct()
    {
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->transaksi = new Transaksi;
        $this->person = new MstPerson;
        $this->harga = new HargaSatuan;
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
        if ($this->akses->AddData) {
            $buttons[] = [
                'type' => 'add',
                'label' => 'Tambah Data',
                'url' => url('transaksi-pembelian/create'),
            ];
        }
        if ($this->akses->DeleteData) {
            $buttons[] = [
                'type' => 'delete',
                'param' => ['id'],
                'url' => url('transaksi-pembelian/delete'),
            ];
        }

        $config = [
            'ajaxUrl' => url('transaksi-pembelian/listdata'),
            'columns' => $columns,
            'buttons' => $buttons,
            'title' => 'Pembelian Barang',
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

        return view('transaksi.pembelian.index', [
            'config' => $config,
            'title' => 'Pembelian Barang',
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
                ->addColumn('action', function ($row) {
                    $button = '';
                    if ($this->akses->EditData) {
                        $button .= '<a style="padding:3px;" class="text-primary" href="'.url('transaksi-pembelian/create/'.my_encrypt($row->NoTrans)).'"><i class="bx bx-edit"></i> </a>';
                    }

                    return $button;
                })
                ->setRowData([
                    'data-id' => function ($row) {
                        return my_encrypt($row->NoTrans);
                    },
                ])
                ->rawColumns(['action', 'StatusFaktur']);
        };

        return $this->transaksi->getRows($params);
    }

    public function getCreate(Request $request, ?string $kode = null)
    {
        $x = [];

        if (isset($kode)) {
            $NoTrans = Purify::clean(my_decrypt($kode));
            $data = $this->transaksi->getRow([
                'where' => [
                    'NoTrans' => $NoTrans,
                ],
            ])['data'];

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
        } else {
            $x['UmurTempo'] = ServerSistem::where('NamaSetting', 'TEMPO KREDIT')->value('Value1');
            $x['PPNProsen'] = ServerSistem::where('NamaSetting', 'PPN')->value('Value1');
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

        $x['barangList'] = $this->harga->getRows([
            'select' => [
                'mstbarang.IDBarang',
                'mstbarang.NamaBarang',
                'hargasatuan.*',
            ],
            'join' => [
                [
                    'table' => 'mstbarang',
                    'on' => ['mstbarang.IDBarang', 'hargasatuan.IDBarang'],
                    'param' => 'left',
                ],
            ],
            'where' => [
                ['mstbarang.IsAktif', '=', 1],
            ],
            'order_by' => 'hargasatuan.Konversi',
        ])['data'];

        return view('transaksi.pembelian.create', $x);
    }

    /* public function postStore(Request $request)
    {
        try {
            $data = Purify::clean($request->all());

            $rules = [
                'TanggalTrans' => 'required|string',
                'KodeManual' => 'required|string|max:50',
                'IDPerson' => 'required|string',
                'NoFaktur' => 'required|string|max:100',
                'UmurTempo' => 'required|integer|min:0',
                'IDBarang' => 'required|array|min:1',
                'IDBarang.*' => 'required|string',
                'QtyDebet' => 'required|array',
                'QtyDebet.*' => 'required|numeric|min:0.01',
                'HargaNormal' => 'required|array',
                'HargaNormal.*' => 'required|numeric|min:0',
                'DiskonProsen' => 'array',
                'DiskonProsen.*' => 'nullable|numeric|min:0|max:100',
                'DiskonNominal' => 'array',
                'DiskonNominal.*' => 'nullable|numeric|min:0',
                'Total' => 'required|array',
                'Total.*' => 'required|numeric|min:0',
                'HargaJadi' => 'required|array',
                'HargaJadi.*' => 'required|numeric|min:0',
                'DiskonGlobalPersen' => 'nullable|numeric|min:0|max:100',
                'DiskonGlobalNominal' => 'nullable|numeric|min:0',
                'PPNProsen' => 'nullable|numeric|min:0|max:100',
                'TotalHarga' => 'required|numeric|min:0',
                'TotalSetelahDiskon' => 'required|numeric|min:0',
                'TotalTagihan' => 'required|numeric|min:0'
            ];

            $messages = [
                'required' => ':attribute harus diisi.',
                'string' => ':attribute harus berupa teks.',
                'numeric' => ':attribute harus berupa angka.',
                'integer' => ':attribute harus berupa bilangan bulat.',
                'min' => ':attribute minimal :min.',
                'max' => ':attribute maksimal :max.',
                'array' => ':attribute harus berupa array.',
                'IDBarang.min' => 'Minimal harus ada 1 item barang.',
                'QtyDebet.*.min' => 'Qty harus lebih dari 0.',
                'HargaNormal.*.min' => 'Harga harus 0 atau lebih.',
                'DiskonProsen.*.max' => 'Diskon persentase maksimal 100%.',
                'DiskonGlobalPersen.max' => 'Diskon global persentase maksimal 100%.',
                'PPNProsen.max' => 'PPN maksimal 100%.',
                'TotalHarga.required' => 'Total harga harus diisi.',
                'TotalSetelahDiskon.required' => 'Total setelah diskon harus diisi.'
            ];

            $validator = Validator::make($data, $rules, $messages);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal.',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Custom validation for discount mutual exclusivity
            $hasItemDiscount = false;
            $hasGlobalDiscount = false;

            // Check if any item has percentage discount
            if (isset($data['DiskonProsen'])) {
                foreach ($data['DiskonProsen'] as $diskonPersen) {
                    if (!empty($diskonPersen) && $diskonPersen > 0) {
                        $hasItemDiscount = true;
                        break;
                    }
                }
            }

            // Check if any item has nominal discount
            if (!$hasItemDiscount && isset($data['DiskonNominal'])) {
                foreach ($data['DiskonNominal'] as $diskonNominal) {
                    if (!empty($diskonNominal) && $diskonNominal > 0) {
                        $hasItemDiscount = true;
                        break;
                    }
                }
            }

            // Check if global discount is used
            $globalDiskonPersen = $data['DiskonGlobalPersen'] ?? 0;
            $globalDiskonNominal = $data['DiskonGlobalNominal'] ?? 0;
            if ($globalDiskonPersen > 0 || $globalDiskonNominal > 0) {
                $hasGlobalDiscount = true;
            }

            // Validate mutual exclusivity
            if ($hasItemDiscount && $hasGlobalDiscount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menggunakan diskon item dan diskon global secara bersamaan. Pilih salah satu jenis diskon.'
                ], 422);
            }

            // Additional validation: within each item, only one type of discount can be used
            if (isset($data['DiskonProsen']) && isset($data['DiskonNominal'])) {
                $itemCount = count($data['IDBarang']);
                for ($i = 0; $i < $itemCount; $i++) {
                    $diskonPersen = $data['DiskonProsen'][$i] ?? 0;
                    $diskonNominal = $data['DiskonNominal'][$i] ?? 0;

                    if ($diskonPersen > 0 && $diskonNominal > 0) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Pada item ke-' . ($i + 1) . ', tidak dapat menggunakan diskon persentase dan nominal secara bersamaan. Pilih salah satu jenis diskon.'
                        ], 422);
                    }
                }
            }

            // Validate global discount mutual exclusivity
            $globalDiskonPersen = $data['DiskonGlobalPersen'] ?? 0;
            $globalDiskonNominal = $data['DiskonGlobalNominal'] ?? 0;
            if ($globalDiskonPersen > 0 && $globalDiskonNominal > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menggunakan diskon global persentase dan nominal secara bersamaan. Pilih salah satu jenis diskon.'
                ], 422);
            }

            DB::beginTransaction();

            $isEdit = !empty($data['NoTrans']);
            $noTrans = $isEdit ? $data['NoTrans'] : $this->transaksi->getKodeTrans();

            $tanggalTrans = \DateTime::createFromFormat('d/m/Y', $data['TanggalTrans']);
            if (!$tanggalTrans) {
                throw new \Exception('Format tanggal tidak valid.');
            }

            $tglJatuhTempo = clone $tanggalTrans;
            $tglJatuhTempo->add(new \DateInterval('P' . $data['UmurTempo'] . 'D'));

            $kodeManual = $data['KodeManual'];
            if (!$isEdit && empty($kodeManual)) {
                $kodeManual = $this->transaksi->getKodePembelian();
            }

            $transactionData = [
                'NoTrans' => $noTrans,
                'KodeManual' => $kodeManual,
                'TanggalTrans' => $tanggalTrans->format('Y-m-d'),
                'IDPerson' => $data['IDPerson'],
                'NoFaktur' => $data['NoFaktur'],
                'UmurTempo' => $data['UmurTempo'],
                'TglJatuhTempo' => $tglJatuhTempo->format('Y-m-d'),
                'DiskonProsen' => $data['DiskonGlobalPersen'] ?? 0,
                'DiskonNominal' => $data['DiskonGlobalNominal'] ?? 0,
                'PPNProsen' => $data['PPNProsen'] ?? 0,
                'TotalHarga' => $data['TotalHarga'],
                'TotalSetelahDiskon' => $data['TotalSetelahDiskon'],
                'TotalTagihan' => $data['TotalTagihan'],
                'NominalKredit' => $data['TotalTagihan'],
                'JenisTrans' => 'PEMBELIAN',
                'JenisBayar' => 'TUNAI',
                'MetodeBayar' => 'KREDIT',
                'StatusTrans' => 'SELESAI',
                'StatusFaktur' => 'BELUM LUNAS',
                'IsBayar' => 0,
                'TipeTrans' => 'OFFLINE'
            ];

            $subtotal = $data['TotalTagihan'] / (1 + ($data['PPNProsen'] ?? 0) / 100);
            $transactionData['PPNNominal'] = $data['TotalTagihan'] - $subtotal;

            if ($isEdit) {
                $this->transaksi->updateData($transactionData, ['NoTrans' => $noTrans]);
                $this->item->deleteData(['NoTrans' => $noTrans]);
            } else {
                $this->transaksi->insertData($transactionData);
            }

            $itemCount = count($data['IDBarang']);
            for ($i = 0; $i < $itemCount; $i++) {
                $expDate = null;
                if (!empty($data['TglExp'][$i])) {
                    $expDateTime = \DateTime::createFromFormat('d/m/Y', $data['TglExp'][$i]);
                    if ($expDateTime) {
                        $expDate = $expDateTime->format('Y-m-d');
                    }
                }

                $itemData = [
                    'NoUrut' => $i + 1,
                    'NoTrans' => $noTrans,
                    'IDBarang' => $data['IDBarang'][$i],
                    'IDSatuan' => $data['IDSatuan'][$i] ?? '',
                    'Konversi' => $data['Konversi'][$i] ?? 1,
                    'QtyDebet' => $data['QtyDebet'][$i],
                    'HargaNormal' => $data['HargaNormal'][$i],
                    'DiskonProsen' => $data['DiskonProsen'][$i] ?? 0,
                    'DiskonNominal' => $data['DiskonNominal'][$i] ?? 0,
                    'Total' => $data['Total'][$i],
                    'HargaJadi' => $data['HargaJadi'][$i],
                    'KodeBatch' => $data['KodeBatch'][$i] ?? '',
                    'TglExp' => $expDate,
                    'NilaiHPP' => $data['HargaNormal'][$i]
                ];

                $this->item->insertData($itemData);

                $this->harga->updateData(['HargaBeli' => $data['HargaNormal'][$i]], [
                    'IDBarang' => $data['IDBarang'][$i],
                    'IDSatuan' => $data['IDSatuan'][$i]
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $isEdit ? 'Data transaksi pembelian berhasil diperbarui!' : 'Data transaksi pembelian berhasil disimpan!',
                'data' => [
                    'NoTrans' => $noTrans,
                    'KodeManual' => $kodeManual
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    } */

    public function postStore(Request $request)
    {
        try {
            $data = Purify::clean($request->all());

            $rules = [
                'TanggalTrans' => 'required|string',
                'KodeManual' => 'required|string|max:50',
                'IDPerson' => 'required|string',
                'NoFaktur' => 'required|string|max:100',
                'UmurTempo' => 'required|integer|min:0',
                'IDBarang' => 'required|array|min:1',
                'IDBarang.*' => 'required|string',
                'QtyDebet' => 'required|array',
                'QtyDebet.*' => 'required|numeric|min:0.01',
                'HargaNormal' => 'required|array',
                'HargaNormal.*' => 'required|numeric|min:0',
                'DiskonProsen' => 'array',
                'DiskonProsen.*' => 'nullable|numeric|min:0|max:100',
                'DiskonNominal' => 'array',
                'DiskonNominal.*' => 'nullable|numeric|min:0',
                'Total' => 'required|array',
                'Total.*' => 'required|numeric|min:0',
                'HargaJadi' => 'required|array',
                'HargaJadi.*' => 'required|numeric|min:0',
                'DiskonGlobalPersen' => 'nullable|numeric|min:0|max:100',
                'DiskonGlobalNominal' => 'nullable|numeric|min:0',
                'PPNProsen' => 'nullable|numeric|min:0|max:100',
                'TotalHarga' => 'required|numeric|min:0',
                'TotalSetelahDiskon' => 'required|numeric|min:0',
                'TotalTagihan' => 'required|numeric|min:0',
            ];

            $messages = [
                'required' => ':attribute harus diisi.',
                'string' => ':attribute harus berupa teks.',
                'numeric' => ':attribute harus berupa angka.',
                'integer' => ':attribute harus berupa bilangan bulat.',
                'min' => ':attribute minimal :min.',
                'max' => ':attribute maksimal :max.',
                'array' => ':attribute harus berupa array.',
                'IDBarang.min' => 'Minimal harus ada 1 item barang.',
                'QtyDebet.*.min' => 'Qty harus lebih dari 0.',
                'HargaNormal.*.min' => 'Harga harus 0 atau lebih.',
                'DiskonProsen.*.max' => 'Diskon persentase maksimal 100%.',
                'DiskonGlobalPersen.max' => 'Diskon global persentase maksimal 100%.',
                'PPNProsen.max' => 'PPN maksimal 100%.',
            ];

            $validator = Validator::make($data, $rules, $messages);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal.',
                    'errors' => $validator->errors(),
                ], 422);
            }

            // Custom validation for discount mutual exclusivity
            $hasItemDiscount = false;
            $hasGlobalDiscount = false;

            // Check if any item has discount
            if (isset($data['DiskonProsen'])) {
                foreach ($data['DiskonProsen'] as $diskonPersen) {
                    if (! empty($diskonPersen) && $diskonPersen > 0) {
                        $hasItemDiscount = true;
                        break;
                    }
                }
            }

            if (! $hasItemDiscount && isset($data['DiskonNominal'])) {
                foreach ($data['DiskonNominal'] as $diskonNominal) {
                    if (! empty($diskonNominal) && $diskonNominal > 0) {
                        $hasItemDiscount = true;
                        break;
                    }
                }
            }

            // Check if global discount is used
            $globalDiskonPersen = $data['DiskonGlobalPersen'] ?? 0;
            $globalDiskonNominal = $data['DiskonGlobalNominal'] ?? 0;
            if ($globalDiskonPersen > 0 || $globalDiskonNominal > 0) {
                $hasGlobalDiscount = true;
            }

            // Validate mutual exclusivity between item and global discounts
            if ($hasItemDiscount && $hasGlobalDiscount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menggunakan diskon item dan diskon global secara bersamaan. Pilih salah satu jenis diskon.',
                ], 422);
            }

            // Validate mutual exclusivity within each item (percentage vs nominal)
            if (isset($data['DiskonProsen']) && isset($data['DiskonNominal'])) {
                $itemCount = count($data['IDBarang']);
                for ($i = 0; $i < $itemCount; $i++) {
                    $diskonPersen = $data['DiskonProsen'][$i] ?? 0;
                    $diskonNominal = $data['DiskonNominal'][$i] ?? 0;

                    if ($diskonPersen > 0 && $diskonNominal > 0) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Pada item ke-'.($i + 1).', tidak dapat menggunakan diskon persentase dan nominal secara bersamaan. Pilih salah satu jenis diskon.',
                        ], 422);
                    }
                }
            }

            // Validate global discount mutual exclusivity (percentage vs nominal)
            if ($globalDiskonPersen > 0 && $globalDiskonNominal > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menggunakan diskon global persentase dan nominal secara bersamaan. Pilih salah satu jenis diskon.',
                ], 422);
            }

            DB::beginTransaction();

            $isEdit = ! empty($data['NoTrans']);
            $noTrans = $isEdit ? $data['NoTrans'] : $this->transaksi->getKodeTrans();

            $tanggalTrans = \DateTime::createFromFormat('d/m/Y', $data['TanggalTrans']);
            if (! $tanggalTrans) {
                throw new \Exception('Format tanggal tidak valid.');
            }

            $tglJatuhTempo = clone $tanggalTrans;
            $tglJatuhTempo->add(new \DateInterval('P'.$data['UmurTempo'].'D'));

            $kodeManual = $data['KodeManual'];
            if (! $isEdit && empty($kodeManual)) {
                $kodeManual = $this->transaksi->getKodePembelian();
            }

            // Calculate totals according to business rules
            $totalHarga = 0; // SUM(HargaJadi[])
            $totalItemDiskonNominal = 0; // SUM(DiskonNominal[])
            $itemCount = count($data['IDBarang']);

            // Calculate item totals first
            for ($i = 0; $i < $itemCount; $i++) {
                $qty = $data['QtyDebet'][$i];
                $harga = $data['HargaNormal'][$i];

                // HargaJadi[] = QtyDebet * HargaNormal[]
                $hargaJadi = $qty * $harga;
                $totalHarga += $hargaJadi;

                // Calculate discount for this item
                $diskonPersen = $data['DiskonProsen'][$i] ?? 0;
                $diskonNominal = $data['DiskonNominal'][$i] ?? 0;

                if ($diskonPersen > 0) {
                    // DiskonNominal[] = HargaJadi[] * (DiskonProsen[]/100)
                    $diskonNominal = ($hargaJadi * $diskonPersen) / 100;
                    // Update the DiskonNominal in data for storage
                    $data['DiskonNominal'][$i] = $diskonNominal;
                }

                $totalItemDiskonNominal += $diskonNominal;

                // Total[] = HargaJadi[] - DiskonNominal[]
                $data['Total'][$i] = $hargaJadi - $diskonNominal;
                $data['HargaJadi'][$i] = $hargaJadi;
            }

            // Calculate TotalSetelahDiskon
            // TotalSetelahDiskon = TotalHarga
            $totalSetelahDiskon = $totalHarga;

            if ($hasItemDiscount) {
                // TotalSetelahDiskon = TotalSetelahDiskon - SUM(DiskonNominal[])
                $totalSetelahDiskon = $totalSetelahDiskon - $totalItemDiskonNominal;
            } elseif ($hasGlobalDiscount) {
                // Apply global discounts
                if ($globalDiskonPersen > 0) {
                    // TotalSetelahDiskon = TotalSetelahDiskon - (TotalSetelahDiskon * (DiskonGlobalPersen/100))
                    $totalSetelahDiskon = $totalSetelahDiskon - ($totalSetelahDiskon * ($globalDiskonPersen / 100));
                }

                if ($globalDiskonNominal > 0) {
                    // TotalSetelahDiskon = TotalSetelahDiskon - DiskonGlobalNominal
                    $totalSetelahDiskon = $totalSetelahDiskon - $globalDiskonNominal;
                }
            }

            // Calculate PPN
            $ppnProsen = $data['PPNProsen'] ?? 0;
            $ppnNominal = ($ppnProsen * $totalSetelahDiskon) / 100;

            // TotalTagihan = TotalSetelahDiskon + PPNNominal
            $totalTagihan = $totalSetelahDiskon + $ppnNominal;

            $transactionData = [
                'NoTrans' => $noTrans,
                'KodeManual' => $kodeManual,
                'TanggalTrans' => $tanggalTrans->format('Y-m-d'),
                'IDPerson' => $data['IDPerson'],
                'NoFaktur' => $data['NoFaktur'],
                'UmurTempo' => $data['UmurTempo'],
                'TglJatuhTempo' => $tglJatuhTempo->format('Y-m-d'),
                'DiskonProsen' => $globalDiskonPersen,
                'DiskonNominal' => $globalDiskonNominal,
                'PPNProsen' => $ppnProsen,
                'PPNNominal' => $ppnNominal,
                'TotalHarga' => $totalHarga,
                'TotalSetelahDiskon' => $totalSetelahDiskon,
                'TotalTagihan' => $totalTagihan,
                'NominalKredit' => $totalTagihan,
                'JenisTrans' => 'PEMBELIAN',
                'JenisBayar' => 'TUNAI',
                'MetodeBayar' => 'KREDIT',
                'StatusTrans' => 'SELESAI',
                'StatusFaktur' => 'BELUM LUNAS',
                'IsBayar' => 0,
                'TipeTrans' => 'OFFLINE',
            ];

            if ($isEdit) {
                $this->transaksi->updateData($transactionData, ['NoTrans' => $noTrans]);
                $this->item->deleteData(['NoTrans' => $noTrans]);
            } else {
                $this->transaksi->insertData($transactionData);
            }

            // Insert item transactions
            for ($i = 0; $i < $itemCount; $i++) {
                $expDate = null;
                if (! empty($data['TglExp'][$i])) {
                    $expDateTime = \DateTime::createFromFormat('d/m/Y', $data['TglExp'][$i]);
                    if ($expDateTime) {
                        $expDate = $expDateTime->format('Y-m-d');
                    }
                }

                $itemData = [
                    'NoUrut' => $i + 1,
                    'NoTrans' => $noTrans,
                    'IDBarang' => $data['IDBarang'][$i],
                    'IDSatuan' => $data['IDSatuan'][$i] ?? '',
                    'Konversi' => $data['Konversi'][$i] ?? 1,
                    'QtyDebet' => $data['QtyDebet'][$i],
                    'HargaNormal' => $data['HargaNormal'][$i],
                    'DiskonProsen' => $data['DiskonProsen'][$i] ?? 0,
                    'DiskonNominal' => $data['DiskonNominal'][$i] ?? 0,
                    'Total' => $data['Total'][$i],
                    'HargaJadi' => $data['HargaJadi'][$i],
                    'KodeBatch' => $data['KodeBatch'][$i] ?? '',
                    'TglExp' => $expDate,
                    'NilaiHPP' => $data['HargaNormal'][$i],
                ];

                $this->item->insertData($itemData);

                // Update item price
                $this->harga->updateData(['HargaBeli' => $data['HargaNormal'][$i]], [
                    'IDBarang' => $data['IDBarang'][$i],
                    'IDSatuan' => $data['IDSatuan'][$i],
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $isEdit ? 'Data transaksi pembelian berhasil diperbarui!' : 'Data transaksi pembelian berhasil disimpan!',
                'data' => [
                    'NoTrans' => $noTrans,
                    'KodeManual' => $kodeManual,
                    'calculations' => [
                        'TotalHarga' => $totalHarga,
                        'TotalSetelahDiskon' => $totalSetelahDiskon,
                        'PPNNominal' => $ppnNominal,
                        'TotalTagihan' => $totalTagihan,
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ], 500);
        }
    }

    public function getGenerateKode()
    {
        try {
            $kode = $this->transaksi->getKodePembelian();

            return response()->json([
                'success' => true,
                'kode' => $kode,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate kode: '.$e->getMessage(),
            ], 500);
        }
    }

    public function postDelete(Request $request)
    {
        DB::beginTransaction();
        try {
            $deleteParams = Purify::clean($request->all());

            // # tuliskan param yang ada pada deleteButton
            $NoTrans = isset($deleteParams['id']) ? Purify::clean(my_decrypt($deleteParams['id'])) : null;

            if (! $NoTrans) {
                return response()->json([
                    'status' => false,
                    'message' => 'Mohon maaf data tidak ditemukan.',
                ]);
            }
            if ($this->item->deleteData(['NoTrans' => $NoTrans])) {
                $result = $this->transaksi->deleteData(['NoTrans' => $NoTrans]);
                if ($result) {
                    DB::commit();

                    return response()->json([
                        'status' => true,
                        'message' => 'Berhasil menghapus data.',
                    ]);
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'Mohon maaf gagal menghapus data.',
                    ]);
                }
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Mohon maaf gagal menghapus data.',
                ]);
            }
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ]);
        }
    }
}
