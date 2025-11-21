<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\DiskonBarang;
use App\Models\ItemTransaksi;
use App\Models\MstPerson;
use App\Models\PenyesuaianStok;
use App\Models\ServerSistem;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;

class PenjualanController extends Controller
{
    private $menu = 'Penjualan Barang';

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
                'name' => 'No. Faktur',
                'cetak' => true,
            ],
            [
                'data' => 'NamaUsaha',
                'name' => 'Nama Member',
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
                'name' => 'Total Penjualan',
                'class' => 'text-right',
                'cetak' => true,
            ],
            [
                'data' => 'StatusFaktur',
                'name' => 'Status',
                'class' => 'text-center',
                'cetak' => false,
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
                'url' => url('transaksi-penjualan/create'),
            ];
        }

        if ($this->akses->PrintData) {
            $buttons[] = [
                'type' => 'action',
                'label' => 'Cetak Faktur',
                'url' => url('transaksi-penjualan/cetak-faktur'),
                'method' => 'get',
            ];

            $buttons[] = [
                'type' => 'action',
                'label' => 'Cetak Surat Pesanan',
                'url' => url('transaksi-penjualan/cetak-surat-pesanan'),
                'method' => 'get',
            ];
        }

        if ($this->akses->DeleteData) {
            $buttons[] = [
                'type' => 'delete',
                'param' => ['id'],
                'url' => url('transaksi-penjualan/delete'),
            ];
        }

        $config = [
            'ajaxUrl' => url('transaksi-penjualan/listdata'),
            'columns' => $columns,
            'buttons' => $buttons,
            'title' => 'Penjualan Barang',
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

        return view('transaksi.penjualan.index', [
            'config' => $config,
            'title' => 'Penjualan Barang',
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
            ['transaksi.TipeTrans', '=', 'OFFLINE'],
        ];

        $member = Purify::clean($params['member']) ?? '';
        unset($params['member']);
        if ($member != '') {
            $params['where'][] = ['transaksi.IDPerson', '=', my_decrypt($member)];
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
                'on' => ['t1.NoReferensi', 'transaksi.NoTrans'],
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
                ->editColumn('MetodeBayar', function ($row) {
                    return $row->MetodeBayar ?? '-';
                })
                ->editColumn('JenisBayar', function ($row) {
                    return $row->JenisBayar ?? '-';
                })
                ->addColumn('action', function ($row) {
                    $button = '';
                    if ($this->akses->EditData) {
                        $button .= '<a title="Edit Data" style="padding:3px;" class="text-primary" href="'.url('transaksi-penjualan/create/'.my_encrypt($row->NoTrans)).'"><i class="bx bx-edit"></i> </a>';

                        // # jika belum lunas maka bisa bayar piutang
                        if ($row->IsBayar != 1) {
                            $button .= '
                            <a title="Bayar Piutang" style="padding:3px;" class="text-warning" href="'.url('pelunasan-piutang/create/'.my_encrypt($row->NoTrans)).'"><i class="bx bx-money"></i> </a>';
                        }
                    }

                    return $button;
                })
                ->setRowData([
                    'data-id' => function ($row) {
                        return my_encrypt($row->NoTrans);
                    },
                ])
                ->setRowAttr([
                    'data-id' => function ($row) {
                        return my_encrypt_aday($row->NoTrans);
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
        }

        $x['PPNProsen'] = ServerSistem::where('NamaSetting', 'PPN')->value('Value1');
        $x['ProsenDiskonCOD'] = ServerSistem::where('NamaSetting', 'PROSENTASE DISKON COD')->value('Value1');

        $x['personList'] = $this->person->getRows([
            'select' => [
                'IDPerson',
                'NamaUsaha',
            ],
            'where' => [
                ['IsSupplier', '=', 0],
            ],
        ])['data'];

        $barangList = $this->item->getRows([
            'select' => 'DISTINCT itemtransaksi.IDBarang, itemtransaksi.IDSatuan, itemtransaksi.KodeBatch, itemtransaksi.TglExp, hargasatuan.*, mstbarang.NamaBarang, mstbarang.IDProdukTipe',
            'join' => [
                [
                    'param' => 'left',
                    'table' => 'hargasatuan',
                    'on' => function ($join) {
                        $join->on('hargasatuan.IDBarang', '=', 'itemtransaksi.IDBarang')
                            ->on('hargasatuan.IDSatuan', '=', 'itemtransaksi.IDSatuan');
                    },
                ],
                [
                    'table' => 'mstbarang',
                    'on' => ['mstbarang.IDBarang', 'itemtransaksi.IDBarang'],
                    'param' => 'left',
                ],
            ],
            'where' => [
                ['mstbarang.IsAktif', '=', 1],
                ['itemtransaksi.KodeBatch', '!=', null],
            ],
        ])['data'];

        foreach ($barangList as $i => $harga) {
            $barangList[$i]['TglExp'] = date('Y-m-d', strtotime($harga['TglExp']));
            $diskon_list = DiskonBarang::where('IDSatuan', $harga['IDSatuan'])
                ->where('IDBarang', $harga['IDBarang'])
                ->orderBy('JumlahBawah', 'asc')
                ->get();
            $barangList[$i]['diskon_list'] = $diskon_list ? $diskon_list->toArray() : [];

            $penyesuaianStok = new PenyesuaianStok;
            $stokTersedia = $penyesuaianStok->hitungStok(
                $harga['IDBarang'],
                $harga['IDSatuan'],
                $harga['KodeBatch']
            );
            $barangList[$i]['StokTersedia'] = $stokTersedia;
        }
        $x['barangList'] = $barangList;

        return view('transaksi.penjualan.create', $x);
    }

    public function postStore(Request $request)
    {
        try {
            $data = Purify::clean($request->all());
            $rules = [
                'TanggalTrans' => 'required|string',
                'KodeManual' => 'required|string|max:50',
                'IDPerson' => 'required|string',
                'NoFakturPajak' => 'required|string|max:100',
                'MetodeBayar' => 'required|string',
                // 'JenisBayar' => 'required|string',
                'IDBarang' => 'required|array|min:1',
                'IDBarang.*' => 'required|string',
                'QtyKredit' => 'required|array',
                'QtyKredit.*' => 'required|numeric|min:0.01',
                'HargaNormal' => 'required|array',
                'HargaNormal.*' => 'required|numeric|min:0',
                'DiskonProsen' => 'array',
                'DiskonProsen.*' => 'nullable|numeric|min:0|max:100',
                'Total' => 'required|array',
                'Total.*' => 'required|numeric|min:0',
                'HargaJadi' => 'required|array',
                'HargaJadi.*' => 'required|numeric|min:0',
                'DiskonGlobalPersen' => 'nullable|numeric|min:0|max:100',
                'DiskonGlobalNominal' => 'nullable|numeric|min:0',
                'DiskonCOD' => 'nullable|numeric|min:0',
                'ProsenDiskonCOD' => 'nullable|numeric|min:0|max:100',
                'PPNProsen' => 'nullable|numeric|min:0|max:100',
                'TotalHarga' => 'required|numeric|min:0',
                'TotalSetelahDiskon' => 'required|numeric|min:0',
                'TotalTagihan' => 'required|numeric|min:0',
                // 'faktur_pajak' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'IDSatuan' => 'required|array',
                'IDSatuan.*' => 'required|string',
                'Konversi' => 'required|array',
                'Konversi.*' => 'required|numeric|min:0.01',
                'KodeBatch' => 'array',
                'KodeBatch.*' => 'nullable|string',
                'TglExp' => 'array',
                'TglExp.*' => 'nullable|string',
            ];

            $messages = [
                'required' => ':attribute harus diisi.',
                'string' => ':attribute harus berupa teks.',
                'numeric' => ':attribute harus berupa angka.',
                'integer' => ':attribute harus berupa bilangan bulat.',
                'min' => ':attribute minimal :min.',
                'max' => ':attribute maksimal :max.',
                'array' => ':attribute harus berupa array.',
                'file' => ':attribute harus berupa file.',
                'mimes' => ':attribute harus berformat pdf, jpg, jpeg, atau png.',
                'IDBarang.min' => 'Minimal harus ada 1 item barang.',
                'QtyKredit.*.min' => 'Qty harus lebih dari 0.',
                'HargaNormal.*.min' => 'Harga harus 0 atau lebih.',
                'DiskonProsen.*.max' => 'Diskon persentase maksimal 100%.',
                'DiskonGlobalPersen.max' => 'Diskon global persentase maksimal 100%.',
                'ProsenDiskonCOD.max' => 'Persentase diskon COD maksimal 100%.',
                'PPNProsen.max' => 'PPN maksimal 100%.',
                'TotalHarga.required' => 'Total harga harus diisi.',
                'TotalSetelahDiskon.required' => 'Total setelah diskon harus diisi.',
                'faktur_pajak.max' => 'Ukuran file faktur pajak maksimal 2MB.',
            ];

            $validator = Validator::make($data, $rules, $messages);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validasi gagal.',
                    'errors' => $validator->errors(),
                ], 200);
            }
            // # cek stok
            $penyesuaianStok = new PenyesuaianStok;
            $itemCount = count($data['IDBarang']);

            for ($i = 0; $i < $itemCount; $i++) {
                $idBarang = $data['IDBarang'][$i];
                $idSatuan = $data['IDSatuan'][$i] ?? '';
                $kodeBatch = $data['KodeBatch'][$i] ?? '';
                $qtyKredit = $data['QtyKredit'][$i];
                $konversi = $data['Konversi'][$i] ?? 1;

                $stokTersedia = $penyesuaianStok->hitungStok($idBarang, $idSatuan, $kodeBatch);
                $qtyDasar = $qtyKredit; // * $konversi;

                if ($qtyDasar > $stokTersedia) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Stok tidak mencukupi untuk item ke-'.($i + 1).'. Stok tersedia: '.$stokTersedia.', diminta: '.$qtyDasar,
                    ], 200);
                }
            }

            DB::beginTransaction();

            $isEdit = ! empty($data['NoTrans']);
            $noTrans = $isEdit ? $data['NoTrans'] : $this->transaksi->getKodeTrans();

            $tanggalTrans = \DateTime::createFromFormat('d/m/Y', $data['TanggalTrans']);
            if (! $tanggalTrans) {
                throw new \Exception('Format tanggal tidak valid.');
            }

            if ($data['MetodeBayar'] == 'COD') {
                $data['UmurTempo'] = 0;
                $tglJatuhTempo = clone $tanggalTrans;
                if (isset($data['UmurTempo']) && $data['UmurTempo'] > 0) {
                    $tglJatuhTempo->add(new \DateInterval('P'.$data['UmurTempo'].'D'));
                }
            } else {
                $data['UmurTempo'] = ServerSistem::where('NamaSetting', 'TEMPO KREDIT')->value('Value1');
                $tglJatuhTempo = clone $tanggalTrans;
                if (isset($data['UmurTempo']) && $data['UmurTempo'] > 0) {
                    $tglJatuhTempo->add(new \DateInterval('P'.$data['UmurTempo'].'D'));
                }
            }

            $kodeManual = $data['KodeManual'];
            if (! $isEdit && empty($kodeManual)) {
                $kodeManual = $this->transaksi->getKodePenjualan();
            }

            $fakturPajakPath = null;
            if ($request->hasFile('faktur_pajak')) {
                $file = $request->file('faktur_pajak');
                $fileName = time().'_'.$file->getClientOriginalName();
                $fakturPajakPath = $file->storeAs('fakturpajak', $fileName, 'public');
            }

            $transactionData = [
                'NoTrans' => $noTrans,
                'KodeManual' => $kodeManual,
                'TanggalTrans' => $tanggalTrans->format('Y-m-d'),
                'IDPerson' => $data['IDPerson'],
                'UmurTempo' => $data['UmurTempo'] ?? 0,
                'TglJatuhTempo' => $tglJatuhTempo->format('Y-m-d'),
                'DiskonProsen' => $data['DiskonGlobalPersen'] ?? 0,
                'DiskonNominal' => $data['DiskonGlobalNominal'] ?? 0,
                'DiskonCOD' => $data['DiskonCOD'] ?? 0,
                'ProsenDiskonCOD' => $data['ProsenDiskonCOD'] ?? 0,
                'PPNProsen' => $data['PPNProsen'] ?? 0,
                'TotalHarga' => $data['TotalHarga'],
                'TotalSetelahDiskon' => $data['TotalSetelahDiskon'],
                'TotalTagihan' => $data['TotalTagihan'],
                'NominalDebet' => $data['TotalTagihan'],
                'JenisTrans' => 'PENJUALAN',
                // 'JenisBayar' => @$data['JenisBayar'],
                'MetodeBayar' => $data['MetodeBayar'],
                'StatusTrans' => 'SELESAI',
                // 'StatusFaktur' => ($data['MetodeBayar'] == 'COD') ? 'LUNAS' : 'BELUM LUNAS',
                'StatusFaktur' => 'BELUM LUNAS',
                'IsBayar' => 0,
                'TipeTrans' => 'OFFLINE',
                'FileFakturPajak' => $fileName,
                'NoFakturPajak' => $data['NoFakturPajak'],
            ];

            // PPNNominal = TotalSetelahDiskon * (PPNProsen / 100)
            $transactionData['PPNNominal'] = $data['TotalSetelahDiskon'] * (($data['PPNProsen'] ?? 0) / 100);

            if ($isEdit) {
                $this->transaksi->updateData($transactionData, ['NoTrans' => $noTrans]);
                $this->item->deleteData(['NoTrans' => $noTrans]);
            } else {
                $this->transaksi->insertData($transactionData);
            }

            $itemCount = count($data['IDBarang']);
            for ($i = 0; $i < $itemCount; $i++) {
                $expDate = null;
                if (! empty($data['TglExp'][$i])) {
                    $dateString = trim($data['TglExp'][$i]);
                    $expDateTime = \DateTime::createFromFormat('Y-m-d H:i:s', $dateString);
                    if (! $expDateTime) {
                        $expDateTime = \DateTime::createFromFormat('Y-m-d', $dateString);
                    }
                    if (! $expDateTime) {
                        $expDateTime = \DateTime::createFromFormat('d/m/Y', $dateString);
                    }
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
                    'QtyKredit' => $data['QtyKredit'][$i],
                    'HargaNormal' => $data['HargaNormal'][$i],
                    'DiskonProsen' => $data['DiskonProsen'][$i] ?? 0,
                    'DiskonNominal' => $data['DiskonNominal'][$i] ?? 0,
                    'Total' => $data['Total'][$i],
                    'HargaJadi' => $data['HargaJadi'][$i],
                    'KodeBatch' => $data['KodeBatch'][$i] ?? '',
                    'TglExp' => $expDate,
                    'NilaiHPP' => $data['NilaiHPP'][$i],
                ];

                $this->item->insertData($itemData);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => $isEdit ? 'Data transaksi penjualan berhasil diperbarui!' : 'Data transaksi penjualan berhasil disimpan!',
                'data' => [
                    'NoTrans' => $noTrans,
                    'KodeManual' => $kodeManual,
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ], 500);
        }
    }

    public function getGenerateKode()
    {
        try {
            $kode = $this->transaksi->getKodePenjualan();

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

    public function getCetakFaktur(Request $request)
    {
        try {
            $ids = $request->input('ids', []);

            if (empty($ids)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Tidak ada data yang dipilih untuk dicetak.',
                ], 400);
            }

            $transactions = [];

            $kopCetak = ServerSistem::getKopCetak();

            foreach ($ids as $encryptedId) {
                try {
                    $noTrans = my_decrypt_aday($encryptedId);
                    $transaction = $this->transaksi->getRow([
                        'select' => [
                            'transaksi.*',
                            'mstperson.NamaUsaha',
                            'mstperson.Alamat',
                            'mstperson.NoHP',
                            'mstperson.NPWP',
                        ],
                        'join' => [
                            [
                                'table' => 'mstperson',
                                'on' => ['mstperson.IDPerson', 'transaksi.IDPerson'],
                                'param' => 'left',
                            ],
                        ],
                        'where' => [
                            'NoTrans' => $noTrans,
                        ],
                    ])['data'];

                    if ($transaction) {
                        $dataPiutang = $this->transaksi->getRow([
                            'where' => [
                                'NoReferensi' => $noTrans,
                            ],
                        ])['data'];
                        $transaction->NamaBank = $dataPiutang->NamaBank;
                        $transaction->NoRekBank = $dataPiutang->NoRekBank;
                        $transaction->AtasNamaBank = $dataPiutang->AtasNamaBank;
                        $transaction->JenisBayar = $dataPiutang->JenisBayar;

                        // # Menambahkan data kop cetak ke transaction
                        foreach ($kopCetak as $kop) {
                            $key = str_replace(' ', '_', strtoupper($kop['NamaSetting']));
                            $transaction->{$key} = $kop['Value2'] == 1 ? $kop['Value1'] : '-';
                        }

                        $items = $this->item->getRows([
                            'select' => [
                                'itemtransaksi.*',
                                'mstbarang.NamaBarang',
                                'mstsatuan.NamaSatuan',
                            ],
                            'join' => [
                                [
                                    'table' => 'mstbarang',
                                    'on' => ['mstbarang.IDBarang', 'itemtransaksi.IDBarang'],
                                    'param' => 'left',
                                ],
                                [
                                    'table' => 'mstsatuan',
                                    'on' => ['mstsatuan.IDSatuan', 'itemtransaksi.IDSatuan'],
                                    'param' => 'left',
                                ],
                            ],
                            'where' => [
                                ['itemtransaksi.NoTrans', '=', $noTrans],
                            ],
                        ])['data'];

                        $transaction['items'] = $items;
                        $transactions[] = $transaction;
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }

            if (empty($transactions)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Tidak ada data transaksi yang valid ditemukan.',
                ], 404);
            }
            $pdf = Pdf::loadView('transaksi.penjualan.cetak-faktur', [
                'transactions' => $transactions,
                'title' => 'Cetak Faktur Penjualan',
            ]);
            $pdf->setPaper('A5', 'portrait');

            return $pdf->stream('faktur-penjualan-'.date('Y-m-d-H-i-s').'.pdf');
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ], 500);
        }
    }

    public function getCetakSuratPesanan(Request $request)
    {
        try {
            $ids = $request->input('ids', []);

            if (empty($ids)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Tidak ada data yang dipilih untuk dicetak.',
                ], 400);
            }

            $transactions = [];
            $kopCetak = ServerSistem::getKopCetak();

            foreach ($ids as $encryptedId) {
                try {
                    $noTrans = my_decrypt_aday($encryptedId);

                    $transaction = $this->transaksi->getRow([
                        'select' => [
                            'transaksi.*',
                            'mstperson.NamaUsaha',
                            'mstperson.Alamat',
                            'mstperson.NoHP',
                            'mstperson.SIA',
                            'mstperson.NamaPIC',
                            'mstperson.SIPA',
                        ],
                        'join' => [
                            [
                                'table' => 'mstperson',
                                'on' => ['mstperson.IDPerson', 'transaksi.IDPerson'],
                                'param' => 'left',
                            ],
                        ],
                        'where' => [
                            'NoTrans' => $noTrans,
                        ],
                    ])['data'];

                    if ($transaction) {
                        // # Menambahkan data kop cetak ke transaction
                        foreach ($kopCetak as $kop) {
                            $key = str_replace(' ', '_', strtoupper($kop['NamaSetting']));
                            $transaction[$key] = $kop['Value2'] == 1 ? $kop['Value1'] : '-';
                        }
                        $items = $this->item->getRows([
                            'select' => [
                                'itemtransaksi.*',
                                'mstbarang.NamaBarang',
                                'mstsatuan.NamaSatuan',
                            ],
                            'join' => [
                                [
                                    'table' => 'mstbarang',
                                    'on' => ['mstbarang.IDBarang', 'itemtransaksi.IDBarang'],
                                    'param' => 'left',
                                ],
                                [
                                    'table' => 'mstsatuan',
                                    'on' => ['mstsatuan.IDSatuan', 'itemtransaksi.IDSatuan'],
                                    'param' => 'left',
                                ],
                            ],
                            'where' => [
                                ['itemtransaksi.NoTrans', '=', $noTrans],
                            ],
                        ])['data'];

                        $transaction['items'] = $items;
                        $transactions[] = $transaction;
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }

            if (empty($transactions)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Tidak ada data transaksi yang valid ditemukan.',
                ], 404);
            }
            $pdf = Pdf::loadView('transaksi.penjualan.cetak-surat-pesanan', [
                'transactions' => $transactions,
                'title' => 'Cetak Surat Pesanan',
            ]);
            $pdf->setPaper('A4', 'portrait');

            return $pdf->stream('surat-pesanan-'.date('Y-m-d-H-i-s').'.pdf');
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ], 500);
        }
    }
}
