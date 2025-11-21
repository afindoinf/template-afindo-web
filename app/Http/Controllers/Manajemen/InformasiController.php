<?php

namespace App\Http\Controllers\Manajemen;

use App\Http\Controllers\Controller;
use App\Models\MstInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;

class InformasiController extends Controller
{
    private $menu = 'Manajemen Informasi';

    private $informasi;

    private $akses;

    public function __construct()
    {
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->informasi = new MstInfo;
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
                'data' => 'Judul',
                'name' => 'Judul Informasi',
                'cetak' => true,
            ],
            [
                'data' => 'Gambar',
                'name' => 'Gambar',
                'cetak' => true,
                'width' => '20%',
                'class' => 'text-center',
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
                'url' => url('manajemen-informasi/create'),
            ];
        }

        if ($this->akses->DeleteData) {
            $buttons[] = [
                'type' => 'delete',
                'param' => ['id'],
                'url' => url('manajemen-informasi/delete'),
            ];
        }

        $config = [
            'ajaxUrl' => url('manajemen-informasi/listdata'),
            'columns' => $columns,
            'buttons' => $buttons,
            'title' => 'Manajemen Informasi',
        ];

        return view('manajemen.informasi.index', [
            'config' => $config,
            'title' => 'Manajemen Informasi',
        ]);
    }

    public function xgetListdata(Request $request)
    {
        $params = $request->all();

        $cari = Purify::clean($params['cari']) ?? '';
        unset($params['cari']);
        if ($cari != '') {
            $params['orLike'] = [
                ['Judul', $cari],
            ];
        }

        $params['where'][] = ['IsAktif', '=', 1];

        $params['pre_datatable'] = function ($datatable) {
            return $datatable->addColumn('action', function ($row) {
                $button = '';
                if ($this->akses->EditData) {
                    $button .= '<a style="padding:5px;" class="text-primary" href="'.url('manajemen-informasi/create/'.my_encrypt($row->IDInfo)).'"><i class="bx bx-edit"></i> </a>';
                }

                return $button;
            })->editColumn('Gambar', function ($row) {
                if ($row->Gambar) {
                    return '<img src="'.asset('storage/informasi/'.$row->Gambar).'" alt="Gambar" style="max-width: 100px; max-height: 60px; object-fit: cover;" class="img-thumbnail">';
                }

                return '<span class="text-muted">Tidak ada gambar</span>';
            })->setRowData([
                'data-id' => function ($row) {
                    return my_encrypt($row->IDInfo);
                },
            ])->rawColumns(['action', 'Gambar']);
        };

        return $this->informasi->getRows($params);
    }

    public function getCreate(Request $request, ?string $kode = null)
    {
        $x = [];
        if (isset($kode)) {
            $IDInfo = Purify::clean(my_decrypt($kode));
            $x['data'] = $this->informasi->getRow([
                'where' => [
                    'IDInfo' => $IDInfo,
                ],
            ])['data'];
        }

        return view('manajemen.informasi.create', $x);
    }

    public function postStore(Request $request)
    {
        $insertdata = request()->except(['_token']);
        DB::beginTransaction();
        try {
            $IDInfo = my_decrypt(Purify::clean($request->IDInfo));
            $edit = true;
            if ($IDInfo == '') {
                $edit = false;
                $IDInfo = $this->informasi->getKode();
            }

            // Handle file upload dengan logika yang sama seperti BarangController
            if ($request->hasFile('Gambar')) {
                $file = $request->file('Gambar');
                $filename = time().'_'.$file->getClientOriginalName();
                $path = $file->storeAs('informasi', $filename, 'public');
                $insertdata['Gambar'] = $filename;
            } else {
                // Jika tidak ada file baru dan ini adalah edit
                if ($edit) {
                    // Cek apakah ada field GambarLama untuk deteksi perubahan
                    if ($request->has('GambarLama') && $request->GambarLama != '') {
                        // Jika GambarLama ada tapi tidak ada file baru, berarti gambar tidak diubah
                        unset($insertdata['Gambar']);
                    } else {
                        // Jika GambarLama kosong, berarti gambar dihapus
                        $insertdata['Gambar'] = null;
                    }
                }
            }

            // Hapus field yang tidak perlu disimpan
            unset($insertdata['GambarLama']);

            if (! $edit) {
                $pesan = 'menambah data';
                $insertdata['IDInfo'] = $IDInfo;
                $insertdata['IsAktif'] = 1;
                $result = $this->informasi->insertData($insertdata);
            } else {
                $pesan = 'mengubah data';
                unset($insertdata['IDInfo']);
                $result = $this->informasi->updateData($insertdata, ['IDInfo' => $IDInfo]);
            }

            if ($result !== false) {
                DB::commit();

                return response()->json(['status' => true, 'message' => "Berhasil $pesan"], 200);
            } else {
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

            // # tuliskan param yang ada pada deleteButton
            $IDInfo = isset($deleteParams['id']) ? Purify::clean(my_decrypt($deleteParams['id'])) : null;

            if (! $IDInfo) {
                return response()->json([
                    'status' => false,
                    'message' => 'Mohon maaf data tidak ditemukan.',
                ]);
            }

            $result = $this->informasi->updateData(['IsAktif' => 0], ['IDInfo' => $IDInfo]);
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
}
