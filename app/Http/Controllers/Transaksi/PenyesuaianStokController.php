<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\ItemTransaksi;
use App\Models\PenyesuaianStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;

class PenyesuaianStokController extends Controller
{
    private $menu = 'Penyesuaian Stok';

    private $penyesuaianStok;

    private $item;

    private $akses;

    public function __construct()
    {
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->penyesuaianStok = new PenyesuaianStok;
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
                'data' => 'NamaBarang',
                'name' => 'Nama Barang',
                'cetak' => true,
            ],
            [
                'data' => 'NamaSatuan',
                'name' => 'Satuan',
                'cetak' => true,
            ],
            [
                'data' => 'KodeBatch',
                'name' => 'Kode Batch',
                'cetak' => true,
            ],
            [
                'data' => 'TglPenyesuaian',
                'name' => 'Tanggal Penyesuaian',
                'cetak' => true,
            ],
            [
                'data' => 'StokLama',
                'name' => 'Stok Lama',
                'cetak' => true,
                'class' => 'text-right',
            ],
            [
                'data' => 'Stok',
                'name' => 'Stok Baru',
                'cetak' => true,
                'class' => 'text-right',
            ],
            [
                'orderable' => false,
                'class' => 'text-center',
                'data' => 'action',
                'name' => '#',
                'cetak' => false,
                'width' => '13%',
            ],
        ];

        $buttons = [];
        if ($this->akses->AddData) {
            $buttons[] = [
                'type' => 'add',
                'label' => 'Tambah Data',
                'url' => url('transaksi-penyesuaian-stok/create'),
            ];
        }
        if ($this->akses->DeleteData) {
            $buttons[] = [
                'type' => 'delete',
                'param' => ['id'],
                'url' => url('transaksi-penyesuaian-stok/delete'),
            ];
        }

        $config = [
            'ajaxUrl' => url('transaksi-penyesuaian-stok/listdata'),
            'columns' => $columns,
            'buttons' => $buttons,
            'title' => 'Penyesuaian Stok',
        ];

        return view('transaksi.penyesuaian-stok.index', [
            'config' => $config,
            'title' => 'Penyesuaian Stok',
        ]);
    }

    public function xgetListdata(Request $request)
    {
        $params = $request->all();

        $cari = Purify::clean($params['cari']) ?? '';
        $tanggal = Purify::clean($params['tanggal']) ?? '';

        unset($params['cari'], $params['tanggal']);

        if ($cari != '') {
            $params['orLike'] = [
                ['NoPenyesuaian', $cari],
                ['KodeBatch', $cari],
            ];
        }

        if ($tanggal != '') {
            $dateRange = explode(' - ', $tanggal);
            if (count($dateRange) == 2) {
                $tanggalDari = trim($dateRange[0]);
                $tanggalSampai = trim($dateRange[1]);

                $tanggalDariFormatted = \DateTime::createFromFormat('d-m-Y', $tanggalDari);
                $tanggalSampaiFormatted = \DateTime::createFromFormat('d-m-Y', $tanggalSampai);

                if ($tanggalDariFormatted && $tanggalSampaiFormatted) {
                    $tanggalDariFormatted = $tanggalDariFormatted->format('Y-m-d');
                    $tanggalSampaiFormatted = $tanggalSampaiFormatted->format('Y-m-d');
                } else {
                    $tanggalDariFormatted = date('Y-m-d');
                    $tanggalSampaiFormatted = date('Y-m-d');
                }

                $params['where'][] = ['TglPenyesuaian', '>=', $tanggalDariFormatted];
                $params['where'][] = ['TglPenyesuaian', '<=', $tanggalSampaiFormatted];
            }
        }

        $params['join'] = [
            [
                'table' => 'mstbarang',
                'on' => ['mstbarang.IDBarang', 'penyesuaianstok.IDBarang'],
                'param' => 'left',
            ],
            [
                'table' => 'mstsatuan',
                'on' => ['mstsatuan.IDSatuan', 'penyesuaianstok.IDSatuan'],
                'param' => 'left',
            ],
        ];

        $params['select'] = [
            'penyesuaianstok.*',
            'mstbarang.NamaBarang',
            'mstsatuan.NamaSatuan',
        ];

        $params['pre_datatable'] = function ($datatable) {
            return $datatable->addColumn('action', function ($row) {
                $button = '';
                if ($this->akses->EditData) {
                    $button .= '<a style="padding:5px;" class="text-primary" href="'.url('transaksi-penyesuaian-stok/create/'.my_encrypt($row->NoPenyesuaian)).'"><i class="bx bx-edit"></i> </a>';
                }

                return $button;
            })
                ->setRowData([
                    'data-id' => function ($row) {
                        return my_encrypt($row->NoPenyesuaian);
                    },
                ])
                ->editColumn('TglPenyesuaian', function ($row) {
                    return date('d/m/Y', strtotime($row->TglPenyesuaian));
                })
                ->editColumn('StokLama', function ($row) {
                    return number_format($row->StokLama, 0, ',', '.');
                })
                ->editColumn('Stok', function ($row) {
                    return number_format($row->Stok, 0, ',', '.');
                })
                ->rawColumns(['action']);
        };

        return $this->penyesuaianStok->getRows($params);
    }

    public function getCreate(Request $request, ?string $kode = null)
    {
        $x = [];
        if (isset($kode)) {
            $NoPenyesuaian = Purify::clean(my_decrypt($kode));
            $x['data'] = $this->penyesuaianStok->getRow([
                'where' => [
                    'NoPenyesuaian' => $NoPenyesuaian,
                ],
                'join' => [
                    [
                        'table' => 'mstbarang',
                        'on' => ['mstbarang.IDBarang', 'penyesuaianstok.IDBarang'],
                        'param' => 'left',
                    ],
                    [
                        'table' => 'mstsatuan',
                        'on' => ['mstsatuan.IDSatuan', 'penyesuaianstok.IDSatuan'],
                        'param' => 'left',
                    ],
                ],
                'select' => [
                    'penyesuaianstok.*',
                    'mstbarang.NamaBarang',
                    'mstsatuan.NamaSatuan',
                ],
            ])['data'];
        }

        $x['barangList'] = $this->item->getRows([
            'select' => 'DISTINCT itemtransaksi.IDBarang, itemtransaksi.IDSatuan, itemtransaksi.KodeBatch, itemtransaksi.TglExp, itemtransaksi.Konversi, mstbarang.NamaBarang, mstsatuan.NamaSatuan',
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
                ['mstbarang.IsAktif', '=', 1],
            ],
        ])['data'];

        return view('transaksi.penyesuaian-stok.create', $x);
    }

    public function postStore(Request $request)
    {
        $request->validate([
            'IDBarang' => 'required|exists:mstbarang,IDBarang',
            'IDSatuan' => 'required|exists:mstsatuan,IDSatuan',
            'TglPenyesuaian' => 'required|date_format:d/m/Y',
            'Stok' => 'required|numeric|min:0',
            'StokLama' => 'nullable|numeric',
            'KodeBatch' => 'nullable|string|max:50',
            'Konversi' => 'nullable|numeric|min:0.01',
            'TglExp' => 'nullable|date_format:d/m/Y',
        ], [
            'IDBarang.required' => 'Barang harus dipilih',
            'IDBarang.exists' => 'Barang yang dipilih tidak valid',
            'IDSatuan.required' => 'Satuan harus dipilih',
            'IDSatuan.exists' => 'Satuan yang dipilih tidak valid',
            'TglPenyesuaian.required' => 'Tanggal penyesuaian harus diisi',
            'TglPenyesuaian.date_format' => 'Format tanggal penyesuaian tidak valid (dd/mm/yyyy)',
            'Stok.required' => 'Stok baru harus diisi',
            'Stok.numeric' => 'Stok baru harus berupa angka',
            'Stok.min' => 'Stok baru tidak boleh negatif',
            'StokLama.numeric' => 'Stok lama harus berupa angka',
            'KodeBatch.max' => 'Kode batch maksimal 50 karakter',
            'Konversi.numeric' => 'Konversi harus berupa angka',
            'Konversi.min' => 'Konversi minimal 0.01',
            'TglExp.date_format' => 'Format tanggal expired tidak valid (dd/mm/yyyy)',
        ]);

        $insertdata = $request->except(['_token', 'NamaSatuan', 'KodeBatch_hidden', 'Konversi_hidden', 'StokLama_hidden', 'TglExp_hidden']);

        DB::beginTransaction();
        try {
            $NoPenyesuaian = my_decrypt(Purify::clean($request->NoPenyesuaian));
            $edit = ! empty($NoPenyesuaian);

            if (! $edit) {
                $NoPenyesuaian = $this->penyesuaianStok->getKodeTrans();
                if (empty($NoPenyesuaian)) {
                    throw new \Exception('Gagal generate nomor penyesuaian');
                }
            }

            if (isset($insertdata['TglPenyesuaian'])) {
                $insertdata['TglPenyesuaian'] = date('Y-m-d', strtotime(str_replace('/', '-', $insertdata['TglPenyesuaian'])));
            }

            if (isset($insertdata['TglExp']) && ! empty($insertdata['TglExp'])) {
                $insertdata['TglExp'] = date('Y-m-d', strtotime(str_replace('/', '-', $insertdata['TglExp'])));
            } else {
                $insertdata['TglExp'] = null;
            }

            $insertdata['Konversi'] = $insertdata['Konversi'] ?? 1;
            $insertdata['KodeBatch'] = $insertdata['KodeBatch'] ?? '';
            $insertdata['StokLama'] = $insertdata['StokLama'] ?? 0;

            if ($insertdata['Stok'] < 0) {
                throw new \Exception('Stok baru tidak boleh negatif');
            }

            if (! $edit) {
                $pesan = 'menambah data';
                $insertdata['NoPenyesuaian'] = $NoPenyesuaian;
                $result = $this->penyesuaianStok->insertData($insertdata);
            } else {
                $pesan = 'mengubah data';
                unset($insertdata['NoPenyesuaian']);
                $result = $this->penyesuaianStok->updateData($insertdata, ['NoPenyesuaian' => $NoPenyesuaian]);
            }

            if ($result !== false) {
                DB::commit();

                return response()->json([
                    'status' => true,
                    'message' => "Berhasil $pesan penyesuaian stok",
                    'data' => ['NoPenyesuaian' => $NoPenyesuaian],
                ], 200);
            } else {
                throw new \Exception("Gagal $pesan ke database");
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Data tidak valid',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in PenyesuaianStokController@postStore: '.$e->getMessage());

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function postDelete(Request $request)
    {
        DB::beginTransaction();
        try {
            $deleteParams = Purify::clean($request->all());

            $NoPenyesuaian = isset($deleteParams['id']) ? Purify::clean(my_decrypt($deleteParams['id'])) : null;

            if (! $NoPenyesuaian) {
                return response()->json([
                    'status' => false,
                    'message' => 'Mohon maaf data tidak ditemukan.',
                ]);
            }

            $result = $this->penyesuaianStok->deleteData(['NoPenyesuaian' => $NoPenyesuaian]);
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
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ]);
        }
    }

    public function postCurrentStock(Request $request)
    {
        try {
            $idBarang = $request->input('IDBarang');
            $idSatuan = $request->input('IDSatuan');
            $kodeBatch = $request->input('KodeBatch', '');

            $currentStock = $this->penyesuaianStok->hitungStok($idBarang, $idSatuan, $kodeBatch);

            return response()->json([
                'status' => true,
                'stok' => $currentStock,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
