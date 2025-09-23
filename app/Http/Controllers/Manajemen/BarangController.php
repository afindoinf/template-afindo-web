<?php

namespace App\Http\Controllers\Manajemen;

use App\Models\MstBarang;
use App\Models\MstSatuan;
use App\Models\HargaSatuan;
use Illuminate\Http\Request;
use App\Models\MstProdukTipe;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\DiskonBarang;
use App\Models\ItemTransaksi;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;

class BarangController extends Controller
{
    private $menu = 'Manajemen Barang';
    private $barang;
    private $harga;
    private $diskon;
    private $produkTipe;
    private $akses;

    public function __construct()
    {
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->barang = new MstBarang();
        $this->produkTipe = new MstProdukTipe();
        $this->harga = new HargaSatuan();
        $this->diskon = new DiskonBarang();
        $this->akses = $this->getAkses();
    }

    public function getIndex(Request $request)
    {
        $columns = [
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
                "data" => "KodeBarang",
                "name" => "Kode Barang",
                "cetak" => true
            ],
            [
                "data" => "NamaBarang",
                "name" => "Nama Barang",
                "cetak" => true
            ],
            [
                "data" => "NamaProdukTipe",
                "name" => "Tipe Produk",
                "cetak" => true
            ],
            [
                "data" => "Brand",
                "name" => "Brand",
                "cetak" => true
            ],
            [
                "data" => "UOM",
                "name" => "UOM",
                "class" => "text-center",
                "cetak" => true
            ],
            [
                "data" => "HargaBeli",
                "name" => "Harga Beli",
                "class" => "text-right",
                "cetak" => true
            ],
            [
                "data" => "HargaJual",
                "name" => "Harga Jual",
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
        if ($this->akses->AddData) {
            $buttons[] = [
                "type" => "add",
                "label" => "Tambah Data",
                "url" => url('manajemen-barang/create'),
            ];
        }
        if ($this->akses->DeleteData) {
            $buttons[] = [
                "type" => "delete",
                'param' => ['id'],
                'url' => url('manajemen-barang/delete'),
            ];
        }

        $config = [
            "ajaxUrl" => url('manajemen-barang/listdata'),
            "columns" => $columns,
            "buttons" => $buttons,
            "title" => "Manajemen Barang"
        ];

        $produkTipeList = $this->produkTipe->getRows([
            'select' => [
                'IDProdukTipe',
                'NamaProdukTipe'
            ],
            'where' => [
                ['IsAktif', '=', 1]
            ]
        ])['data'];

        return view('manajemen.barang.index', [
            'config' => $config,
            'title' => 'Manajemen Barang',
            'produkTipeList' => $produkTipeList
        ]);
    }

    public function xgetListdata(Request $request)
    {
        $params = $request->all();

        $cari = Purify::clean($params['cari']) ?? '';
        unset($params['cari']);
        if ($cari != '') {
            $params['orLike'] = [
                ['NamaBarang', $cari],
                ['KodeBarang', $cari],
                ['Brand', $cari],
            ];
        }

        $IDProdukTipe = Purify::clean($params['IDProdukTipe']) ?? '';
        unset($params['IDProdukTipe']);
        if ($IDProdukTipe != '') {
            $params['where'][] = ['mstbarang.IDProdukTipe', '=', $IDProdukTipe];
        }

        $params['where'][] = ['mstbarang.IsAktif', '=', 1];
        $params['join'] = [
            [
                'table' => 'mstproduktipe',
                'on' => ['mstbarang.IDProdukTipe', 'mstproduktipe.IDProdukTipe'],
                'param' => 'left'
            ],
            [
                'table' => 'hargasatuan',
                'on' => function ($join) {
                    $join->on('mstbarang.IDBarang', '=', 'hargasatuan.IDBarang')
                        ->where('hargasatuan.IsDefault', '=', 1);
                },
                'param' => 'left'
            ]
        ];
        $params['select'] = [
            'mstbarang.*',
            'mstproduktipe.NamaProdukTipe',
            'hargasatuan.HargaBeli',
            'hargasatuan.HargaJual'
        ];

        $params['pre_datatable'] = function ($datatable) {
            return $datatable->addColumn('action', function ($row) {
                $button = '';
                if ($this->akses->EditData) {
                    $button .= '<a style="padding:3px;" class="text-primary" href="' . url('manajemen-barang/harga/' . my_encrypt($row->IDBarang)) . '"><i class="bx bx-cog"></i> </a>
                    ';
                    $button .= '<a style="padding:3px;" class="text-primary" href="' . url('manajemen-barang/create/' . my_encrypt($row->IDBarang)) . '"><i class="bx bx-edit"></i> </a>';
                }
                return $button;
            })
                ->setRowData([
                    'data-id' => function ($row) {
                        return my_encrypt($row->IDBarang);
                    }
                ])
                ->rawColumns(['action']);
        };

        return $this->barang->getRows($params);
    }
    public function getCreate(Request $request, ?string $kode = null)
    {
        $x = [];
        if (isset($kode)) {
            $IDBarang = Purify::clean(my_decrypt($kode));
            $x['data'] = $this->barang->getRow([
                'where' => [
                    'IDBarang' => $IDBarang
                ]
            ])['data'];
        } else {
            $x['KodeBarang'] = $this->barang->getKode();
        }

        $x['produkTipeList'] = $this->produkTipe->getRows([
            'select' => [
                'IDProdukTipe',
                'NamaProdukTipe'
            ],
            'where' => [
                ['IsAktif', '=', 1]
            ]
        ])['data'];

        return view('manajemen.barang.create', $x);
    }

    public function postStore(Request $request)
    {
        $insertdata = request()->except(['_token']);
        DB::beginTransaction();
        try {
            $IDBarang = my_decrypt(Purify::clean($request->IDBarang));
            $edit = true;
            if ($IDBarang == '') {
                $edit = false;
                $IDBarang = $this->barang->getKode();
            }

            $uploadPath = public_path('storage/barang');

            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $existingData = [];
            if ($edit) {
                $existingData = $this->barang->getRow([
                    'where' => ['IDBarang' => $IDBarang]
                ])['data'];
            }

            for ($i = 1; $i <= 4; $i++) {
                $gambarField = "Gambar{$i}";
                $gambarLamaField = "{$gambarField}Lama";

                if ($request->hasFile($gambarField)) {
                    $file = $request->file($gambarField);

                    $allowedTypes = ['jpeg', 'jpg', 'png', 'gif'];
                    $fileExtension = strtolower($file->getClientOriginalExtension());
                    if (!in_array($fileExtension, $allowedTypes)) {
                        return response()->json([
                            'status' => false,
                            'message' => "Format file {$gambarField} tidak valid. Hanya diperbolehkan: " . implode(', ', $allowedTypes)
                        ]);
                    }

                    if ($file->getSize() > 2048000) {
                        return response()->json([
                            'status' => false,
                            'message' => "Ukuran file {$gambarField} terlalu besar. Maksimal 2MB"
                        ]);
                    }

                    if ($edit && !empty($existingData[$gambarField])) {
                        $oldImagePath = $uploadPath . '/' . $existingData[$gambarField];
                        if (file_exists($oldImagePath)) {
                            unlink($oldImagePath);
                        }
                    }

                    $fileName = time() . '_' . $i . '_' . uniqid() . '.' . $fileExtension;

                    if ($file->move($uploadPath, $fileName)) {
                        $insertdata[$gambarField] = $fileName;
                    } else {
                        return response()->json([
                            'status' => false,
                            'message' => "Gagal mengupload {$gambarField}"
                        ]);
                    }
                } elseif ($request->has($gambarLamaField) && $request->input($gambarLamaField) == '') {
                    if ($edit && !empty($existingData[$gambarField])) {
                        $oldImagePath = $uploadPath . '/' . $existingData[$gambarField];
                        if (file_exists($oldImagePath)) {
                            unlink($oldImagePath);
                        }
                    }
                    $insertdata[$gambarField] = '';
                } elseif ($edit && $request->has($gambarLamaField)) {
                    $insertdata[$gambarField] = $request->input($gambarLamaField);
                }
            }

            unset($insertdata['Gambar1Lama'], $insertdata['Gambar2Lama'], $insertdata['Gambar3Lama'], $insertdata['Gambar4Lama']);

            if (!$edit) {
                $pesan = 'menambah data';
                $insertdata['IDBarang'] = $IDBarang;
                $insertdata['KodeBarang'] = $IDBarang;
                $insertdata['IsAktif'] = 1;
                $result = $this->barang->insertData($insertdata);
            } else {
                $pesan = 'mengubah data';
                unset($insertdata['IDBarang']);
                $result = $this->barang->updateData($insertdata, ['IDBarang' => $IDBarang]);
            }

            if ($result !== false) {
                DB::commit();
                return response()->json(['status' => true, 'message' => "Berhasil $pesan"], 200);
            } else {
                DB::rollBack();
                return response()->json(['status' => false, 'message' => "Mohon maaf gagal $pesan"], 200);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()], 200);
        }
    }

    public function postDelete(Request $request)
    {
        DB::beginTransaction();
        try {
            $deleteParams = Purify::clean($request->all());

            ## tuliskan param yang ada pada deleteButton
            $IDBarang = isset($deleteParams['id']) ? Purify::clean(my_decrypt($deleteParams['id'])) : null;

            if (!$IDBarang) {
                return response()->json([
                    'status' => false,
                    'message' => 'Mohon maaf data tidak ditemukan.'
                ]);
            }

            $result = $this->barang->updateData(['IsAktif' => 0], ['IDBarang' => $IDBarang]);
            if ($result) {
                DB::commit();
                return response()->json([
                    'status' => true,
                    'message' => 'Berhasil menghapus data.'
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Mohon maaf gagal menghapus data.'
                ]);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
    public function getHarga(Request $request, ?string $kode = null)
    {
        $IDBarang = Purify::clean(my_decrypt($kode));
        $IDBarang = Purify::clean(my_decrypt($kode));
        $x['data'] = $this->barang->getRow([
            'select' => [
                'mstbarang.*',
                'mstproduktipe.NamaProdukTipe'
            ],
            'join' => [
                [
                    'table' => 'mstproduktipe',
                    'on' => ['mstbarang.IDProdukTipe', 'mstproduktipe.IDProdukTipe'],
                    'param' => 'left'
                ]
            ],
            'where' => [
                'IDBarang' => $IDBarang
            ]
        ])['data'];
        $x['satuan'] = MstSatuan::where('IsAktif', 1)->get();
        $x['hargasatuan'] = $this->harga->getHargaSatuan($IDBarang);

        foreach ($x['hargasatuan'] as $harga) {
            $harga->transaction_count = ItemTransaksi::where('IDBarang', $IDBarang)
                ->where('IDSatuan', $harga->IDSatuan)
                ->count();
        }

        return view('manajemen.barang.harga', $x);
    }

    public function postStoreHarga(Request $request)
    {
        try {
            DB::beginTransaction();

            $IDBarang = my_decrypt($request->IDBarang);

            $request->validate([
                'IDSatuan' => 'required|array|min:1',
                'IDSatuan.*' => 'required|exists:mstsatuan,IDSatuan',
                'HargaBeli' => 'required|array',
                'HargaBeli.*' => 'required|numeric|min:0',
                'HargaJual' => 'required|array',
                'HargaJual.*' => 'required|numeric|min:0',
                'Konversi' => 'required|array',
                'Konversi.*' => 'required|numeric|min:0.01',
                'IsDefault' => 'required|array',
                'IsDefault.*' => 'required|in:0,1',
                'ProsenMargin' => 'nullable|array',
                'ProsenMargin.*' => 'nullable|numeric|min:0'
            ], [
                'IDSatuan.required' => 'Minimal satu satuan harus dipilih.',
                'IDSatuan.*.required' => 'Satuan harus dipilih.',
                'IDSatuan.*.exists' => 'Satuan yang dipilih tidak valid.',
                'HargaBeli.*.required' => 'Harga beli harus diisi.',
                'HargaBeli.*.numeric' => 'Harga beli harus berupa angka.',
                'HargaJual.*.required' => 'Harga jual harus diisi.',
                'HargaJual.*.numeric' => 'Harga jual harus berupa angka.',
                'Konversi.*.required' => 'Konversi harus diisi.',
                'Konversi.*.numeric' => 'Konversi harus berupa angka.',
                'ProsenMargin.*.numeric' => 'Prosen Margin harus berupa angka.',
            ]);

            $satuanCount = count($request->IDSatuan);
            if (
                count($request->HargaBeli) !== $satuanCount ||
                count($request->HargaJual) !== $satuanCount ||
                count($request->Konversi) !== $satuanCount ||
                count($request->IsDefault) !== $satuanCount ||
                ($request->ProsenMargin && count($request->ProsenMargin) !== $satuanCount)
            ) {
                throw new \Exception('Data tidak konsisten. Silakan coba lagi.');
            }

            $defaultCount = array_sum($request->IsDefault);
            if ($defaultCount !== 1) {
                throw new \Exception('Harus ada tepat satu satuan default.');
            }

            HargaSatuan::where('IDBarang', $IDBarang)->delete();

            $satuanData = $request->IDSatuan;
            $hargaBeliData = $request->HargaBeli;
            $hargaJualData = $request->HargaJual;
            $konversiData = $request->Konversi;
            $isDefaultData = $request->IsDefault;
            $prosenMarginData = $request->ProsenMargin ?? [];

            for ($i = 0; $i < count($satuanData); $i++) {
                if (empty($satuanData[$i]) || empty($hargaBeliData[$i]) || empty($hargaJualData[$i])) {
                    continue;
                }

                if ($isDefaultData[$i] == 1) {
                    MstBarang::where('IDBarang', $IDBarang)->update(['UOM' => $satuanData[$i]]);
                }

                HargaSatuan::create([
                    'IDBarang' => $IDBarang,
                    'IDSatuan' => $satuanData[$i],
                    'NamaSatuan' => $satuanData[$i],
                    'HargaBeli' => $hargaBeliData[$i] ?? 0,
                    'HargaJual' => $hargaJualData[$i] ?? 0,
                    'Konversi' => $konversiData[$i] ?? 1,
                    'IsDefault' => $isDefaultData[$i] ?? 0,
                    'ProsenMargin' => $prosenMarginData[$i] ?? 0
                ]);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Data harga satuan berhasil disimpan!'
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 422);
        }
    }

    public function getDiskon(Request $request, ?string $kode = null, ?string $kodeSatuan = null)
    {
        $IDBarang = my_decrypt(Purify::clean($kode));
        $IDSatuan = my_decrypt(Purify::clean($kodeSatuan));

        $x['data'] = $this->harga->getRow([
            'select' => [
                'mstbarang.NamaBarang',
                'hargasatuan.*'
            ],
            'join' => [
                [
                    'table' => 'mstbarang',
                    'on' => ['mstbarang.IDBarang', 'hargasatuan.IDBarang'],
                    'param' => 'left'
                ]
            ],
            'where' => [
                'hargasatuan.IDBarang' => $IDBarang,
                'hargasatuan.IDSatuan' => $IDSatuan
            ]
        ])['data'];
        $x['diskon'] = $this->diskon->getDiskon($IDBarang, $IDSatuan);
        return view('manajemen.barang.diskon', $x);
    }

    public function postStoreDiskon(Request $request)
    {
        try {
            DB::beginTransaction();

            $IDBarang = my_decrypt($request->IDBarang);
            $IDSatuan = my_decrypt($request->IDSatuan);

            $request->validate([
                'JumlahBawah' => 'required|array',
                'JumlahBawah.*' => 'required|numeric|min:1',
                'JumlahAtas' => 'array',
                'JumlahAtas.*' => 'nullable|numeric|min:1',
                'ProsenDiskon' => 'required|array',
                'ProsenDiskon.*' => 'required|numeric|min:0'
            ]);

            // Hapus data diskon yang sudah ada
            DiskonBarang::where('IDBarang', $IDBarang)
                ->where('IDSatuan', $IDSatuan)
                ->delete();

            $jumlahBawahData = $request->JumlahBawah;
            $jumlahAtasData = $request->JumlahAtas ?? [];
            $prosenDiskonData = $request->ProsenDiskon;

            for ($i = 0; $i < count($jumlahBawahData); $i++) {
                if (empty($jumlahBawahData[$i])) {
                    continue;
                }

                $jumlahAtas = isset($jumlahAtasData[$i]) && !empty($jumlahAtasData[$i]) ? $jumlahAtasData[$i] : null;
                $isSeterusnya = empty($jumlahAtas) ? 1 : 0;

                DiskonBarang::create([
                    'NoUrut' => $i + 1,
                    'IDBarang' => $IDBarang,
                    'IDSatuan' => $IDSatuan,
                    'JumlahBawah' => $jumlahBawahData[$i],
                    'JumlahAtas' => $jumlahAtas,
                    'ProsenDiskon' => $prosenDiskonData[$i] ?? 0,
                    'IsSeterusnya' => $isSeterusnya
                ]);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Data diskon berhasil disimpan!'
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 422);
        }
    }
}
