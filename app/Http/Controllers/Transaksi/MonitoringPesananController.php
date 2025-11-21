<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\ItemTransaksi;
use App\Models\MstPerson;
use App\Models\PenyesuaianStok;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;

class MonitoringPesananController extends Controller
{
    private $menu = 'Monitoring Pesanan';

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
                'data' => 'StatusTrans',
                'name' => 'Status',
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
            'ajaxUrl' => url('monitoring-pesanan/listdata'),
            'columns' => $columns,
            'buttons' => $buttons,
            'title' => 'Monitoring Pesanan',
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

        return view('transaksi.monitoring-pesanan.index', [
            'config' => $config,
            'title' => 'Monitoring Pesanan',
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
            [DB::raw('DATE(TanggalTrans)'), '>=', $tglawal],
            [DB::raw('DATE(TanggalTrans)'), '<=', $tglakhir],
            ['JenisTrans', '=', 'PENJUALAN'],
            ['StatusTrans', '=', 'ORDER'],
        ];

        $member = Purify::clean($params['member']) ?? '';
        unset($params['member']);
        if ($member != '') {
            $params['where'][] = ['transaksi.IDPerson', '=', my_decrypt($member)];
        }

        $status = Purify::clean($params['status']) ?? '';
        unset($params['status']);
        if ($status != '') {
            $params['where'][] = ['transaksi.StatusTrans', '=', $status];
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
                ->editColumn('StatusTrans', function ($row) {
                    $status = $row->StatusTrans ?? 'ORDER';
                    $badgeClass = '';
                    switch ($status) {
                        case 'ORDER':
                            $badgeClass = 'bg-label-warning';
                            break;
                        case 'VERIFIED':
                            $badgeClass = 'bg-label-info';
                            break;
                        case 'DISIAPKAN':
                            $badgeClass = 'bg-label-primary';
                            break;
                        case 'DIKIRIM':
                            $badgeClass = 'bg-label-success';
                            break;
                        default:
                            $badgeClass = 'bg-label-secondary';
                    }

                    return '<span class="badge rounded-pill '.$badgeClass.'">'.$status.'</span>';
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
                        $button .= '<a style="padding:3px;" class="text-info" href="'.url('monitoring-pesanan/detail/'.my_encrypt($row->NoTrans)).'"><i class="bx bx-show"></i> </a>';
                    }

                    return $button;
                })
                ->rawColumns(['action', 'StatusTrans']);
        };

        return $this->transaksi->getRows($params);
    }

    public function getDetail(Request $request, ?string $kode = null)
    {
        if (! isset($kode)) {
            return redirect()->back()->with('error', 'Kode transaksi tidak valid.');
        }

        $barangList = [];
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

        $itemCollection = collect($itemList);
        $itemRealisasi = $itemCollection->filter(function ($harga) {
            return $harga['QtyKredit'] > 0;
        })->values()->toArray();
        // # hapus item realisasi dari itemList
        $itemList = $itemCollection->filter(function ($harga) {
            return $harga['QtyKredit'] <= 0;
        })->values()->toArray();

        // # ambil kode barang dan satuan
        $barangSatuan = $itemCollection
            ->filter(function ($harga) {
                return $harga['QtyOrder'] > 0 && $harga['QtyKredit'] <= 0;
            })
            ->map(function ($harga) {
                return "'".$harga['IDBarang'].'-'.$harga['IDSatuan']."'";
            })
            ->toArray();

        if ($data['StatusTrans'] == 'ORDER') {
            $barangList = $this->item->getRows([
                'select' => 'DISTINCT itemtransaksi.IDBarang, itemtransaksi.IDSatuan, itemtransaksi.KodeBatch, itemtransaksi.TglExp, hargasatuan.*, mstbarang.NamaBarang',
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
                    'CONCAT(itemtransaksi.IDBarang, "-", itemtransaksi.IDSatuan) IN ('.implode(',', $barangSatuan).')',
                ],
            ])['data'];

            foreach ($barangList as $i => $harga) {
                $barangList[$i]['TglExp'] = date('Y-m-d', strtotime($harga['TglExp']));

                // Cari HargaNormal dari $itemList berdasarkan IDBarang dan IDSatuan yang sama
                $hargaNormal = null;
                foreach ($itemList as $item) {
                    if ($item['IDBarang'] == $harga['IDBarang'] && $item['IDSatuan'] == $harga['IDSatuan']) {
                        $hargaNormal = $item['HargaNormal'];
                        break;
                    }
                }
                $barangList[$i]['HargaJual'] = $hargaNormal;

                $penyesuaianStok = new PenyesuaianStok;
                $stokTersedia = $penyesuaianStok->hitungStok(
                    $harga['IDBarang'],
                    $harga['IDSatuan'],
                    $harga['KodeBatch']
                );
                $barangList[$i]['StokTersedia'] = $stokTersedia;
            }
        }

        return view('transaksi.monitoring-pesanan.detail', [
            'data' => $data,
            'itemList' => $itemList,
            'itemRealisasi' => $itemRealisasi,
            'barangList' => $barangList,
        ]);
    }

    public function postVerify(Request $request)
    {
        DB::beginTransaction();

        try {
            $data = Purify::clean($request->all());
            $noTrans = $request->input('NoTrans');

            // # Validasi nomor transaksi
            if (! $noTrans) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nomor transaksi tidak ditemukan',
                ]);
            }

            // # Cari transaksi
            $transaksi = $this->transaksi->where('NoTrans', $noTrans)->first();
            if (! $transaksi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaksi tidak ditemukan',
                ]);
            }

            // # Proses update status selain ORDER (DISIAPKAN/DIKIRIM)
            if (isset($data['StatusTrans']) && ! empty($data['StatusTrans'])) {
                $updateData = $this->prepareStatusUpdateData($data['StatusTrans']);

                if ($updateData) {
                    $result = $this->transaksi->updateData($updateData, ['NoTrans' => $noTrans]);

                    if ($result) {
                        DB::commit();

                        return response()->json([
                            'success' => true,
                            'message' => 'Status pesanan berhasil diperbarui',
                        ]);
                    } else {
                        DB::rollback();

                        return response()->json([
                            'success' => false,
                            'message' => 'Gagal memperbarui status pesanan',
                        ]);
                    }
                }
            }

            // # Validasi status transaksi untuk verifikasi ORDER -> VERIFIED
            if ($transaksi->StatusTrans !== 'ORDER') {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaksi sudah diverifikasi atau dibatalkan',
                ]);
            }

            // # Siapkan data update untuk verifikasi
            $updateData = [
                'IsVerified' => 1,
                'StatusTrans' => 'VERIFIED',
                'TglVerify' => now(),
                'UserVerify' => Auth::user()->IDUser ?? 'System',
            ];

            // # Handle nomor faktur pajak
            if ($request->has('NoFakturPajak')) {
                $updateData['NoFakturPajak'] = $request->input('NoFakturPajak');
            }

            // # Handle file faktur pajak
            if ($request->hasFile('FileFakturPajak')) {
                $fileName = $this->handleFakturPajakFile($request->file('FileFakturPajak'), $transaksi);
                if ($fileName) {
                    $updateData['FileFakturPajak'] = $fileName;
                }
            }

            // # Calculate totals according to new rules
            $totalHarga = 0; // SUM(HargaJadi[])
            $totalDiskonNominal = 0; // SUM(DiskonNominal[])

            $itemCount = count($data['IDBarang']);
            for ($i = 0; $i < $itemCount; $i++) {
                if ($data['QtyKredit'][$i] <= 0) {
                    continue;
                }

                $qtyKredit = $data['QtyKredit'][$i];
                $hargaNormal = $data['HargaNormal'][$i];
                $diskonProsen = $data['DiskonProsen'][$i] ?? 0;

                // HargaJadi[] = QtyKredit * HargaNormal[]
                $hargaJadi = $qtyKredit * $hargaNormal;
                $data['HargaJadi'][$i] = $hargaJadi;

                // DiskonNominal[] = (DiskonProsen[] * HargaJadi[]) / 100
                $diskonNominal = ($diskonProsen * $hargaJadi) / 100;
                $data['DiskonNominal'][$i] = $diskonNominal;

                // Total[] = HargaJadi[] - DiskonNominal[]
                $total = $hargaJadi - $diskonNominal;
                $data['Total'][$i] = $total;

                $totalHarga += $hargaJadi;
                $totalDiskonNominal += $diskonNominal;
            }

            // # Update transaksi
            $result = $this->transaksi->updateData($updateData, ['NoTrans' => $noTrans]);

            if ($result) {
                // # Hapus item dengan QtyKredit > 0
                $this->item->where('NoTrans', $noTrans)->where('QtyKredit', '>', 0)->delete();

                // # Insert item baru
                $this->insertVerifiedItems($data, $noTrans);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Pesanan berhasil diverifikasi',
                ]);
            } else {
                DB::rollback();

                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memverifikasi pesanan',
                ]);
            }

        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ]);
        }
    }

    /**
     * Siapkan data update berdasarkan status
     */
    private function prepareStatusUpdateData($status)
    {
        $currentUser = Auth::user()->IDUser ?? 'System';

        switch ($status) {
            case 'DISIAPKAN':
                return [
                    'IsDisiapkan' => 1,
                    'StatusTrans' => $status,
                    'TglDisiapkan' => now(),
                    'UserDisiapkan' => $currentUser,
                ];

            case 'DIKIRIM':
                return [
                    'IsDikirim' => 1,
                    'StatusTrans' => $status,
                    'TglKirim' => now(),
                    'UserKirim' => $currentUser,
                ];

            default:
                return null;
        }
    }

    /**
     * Handle upload file faktur pajak
     */
    private function handleFakturPajakFile($file, $transaksi)
    {
        if (! $file->isValid()) {
            return null;
        }

        $fileName = time().'_'.$file->getClientOriginalName();
        $filePath = $file->storeAs('fakturpajak', $fileName, 'public');

        // # Hapus file lama jika ada
        if ($transaksi->FileFakturPajak) {
            $oldFilePath = storage_path('app/public/fakturpajak/'.$transaksi->FileFakturPajak);
            if (file_exists($oldFilePath)) {
                unlink($oldFilePath);
            }
        }

        return $fileName;
    }

    /**
     * Insert item yang sudah diverifikasi
     */
    private function insertVerifiedItems($data, $noTrans)
    {
        $lastNoUrut = $this->item->where('NoTrans', $noTrans)->max('NoUrut') ?? 0;
        $itemCount = count($data['IDBarang']);
        $currentNoUrut = $lastNoUrut;

        for ($i = 0; $i < $itemCount; $i++) {
            if ($data['QtyKredit'][$i] <= 0) {
                continue;
            }

            $currentNoUrut++;
            $expDate = $this->parseExpiryDate($data['TglExp'][$i] ?? null);

            // Calculate according to new rules
            $qtyKredit = $data['QtyKredit'][$i];
            $hargaNormal = $data['HargaNormal'][$i];
            $diskonProsen = $data['DiskonProsen'][$i] ?? 0;

            // HargaJadi[] = QtyKredit * HargaNormal[]
            $hargaJadi = $qtyKredit * $hargaNormal;

            // DiskonNominal[] = (DiskonProsen[] * HargaJadi[]) / 100
            $diskonNominal = ($diskonProsen * $hargaJadi) / 100;

            // Total[] = HargaJadi[] - DiskonNominal[]
            $total = $hargaJadi - $diskonNominal;

            $itemData = [
                'NoUrut' => $currentNoUrut,
                'NoTrans' => $noTrans,
                'IDBarang' => $data['IDBarang'][$i],
                'IDSatuan' => $data['IDSatuan'][$i] ?? '',
                'Konversi' => $data['Konversi'][$i] ?? 1,
                'QtyKredit' => $qtyKredit,
                'HargaNormal' => $hargaNormal,
                'DiskonProsen' => $diskonProsen,
                'DiskonNominal' => $diskonNominal,
                'Total' => $total,
                'HargaJadi' => $hargaJadi,
                'KodeBatch' => $data['KodeBatch'][$i] ?? '',
                'TglExp' => $expDate,
                'NilaiHPP' => $data['NilaiHPP'][$i],
            ];

            $this->item->insertData($itemData);
        }
    }

    /**
     * Parse tanggal expired dari berbagai format
     */
    private function parseExpiryDate($dateString)
    {
        if (empty($dateString)) {
            return null;
        }

        $dateString = trim($dateString);
        $formats = ['Y-m-d H:i:s', 'Y-m-d', 'd/m/Y'];

        foreach ($formats as $format) {
            $expDateTime = \DateTime::createFromFormat($format, $dateString);
            if ($expDateTime) {
                return $expDateTime->format('Y-m-d');
            }
        }

        return null;
    }
}
