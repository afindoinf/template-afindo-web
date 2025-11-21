<?php

namespace App\Http\Controllers\Manajemen;

use App\Http\Controllers\Controller;
use App\Models\MstProdukTipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;

class TipeProdukController extends Controller
{
    private $menu = 'Manajemen Tipe Produk';

    private $tipeProduk;

    private $akses;

    public function __construct()
    {
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->tipeProduk = new MstProdukTipe;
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
                'data' => 'NamaProdukTipe',
                'name' => 'Nama Tipe Produk',
                'cetak' => true,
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
                'url' => url('manajemen-tipe-produk/create'),
            ];
        }
        if ($this->akses->DeleteData) {
            $buttons[] = [
                'type' => 'delete',
                'param' => ['id'],
                'url' => url('manajemen-tipe-produk/delete'),
            ];
        }

        $config = [
            'ajaxUrl' => url('manajemen-tipe-produk/listdata'),
            'columns' => $columns,
            'buttons' => $buttons,
            'title' => 'Manajemen Tipe Produk',
        ];

        return view('manajemen.tipe-produk.index', [
            'config' => $config,
            'title' => 'Manajemen Tipe Produk',
        ]);
    }

    public function xgetListdata(Request $request)
    {
        $params = $request->all();

        $cari = Purify::clean($params['cari']) ?? '';
        unset($params['cari']);
        if ($cari != '') {
            $params['orLike'] = [
                ['NamaProdukTipe', $cari],
            ];
        }

        $params['where'][] = ['IsAktif', '=', 1];

        $params['pre_datatable'] = function ($datatable) {
            return $datatable->addColumn('action', function ($row) {
                $button = '';
                if ($this->akses->EditData) {
                    $button .= '<a style="padding:5px;" class="text-primary" href="'.url('manajemen-tipe-produk/create/'.my_encrypt($row->IDProdukTipe)).'"><i class="bx bx-edit"></i> </a>';
                }

                return $button;
            })
                ->setRowData([
                    'data-id' => function ($row) {
                        return my_encrypt($row->IDProdukTipe);
                    },
                ])
                ->rawColumns(['action']);
        };

        return $this->tipeProduk->getRows($params);
    }

    public function getCreate(Request $request, ?string $kode = null)
    {
        $x = [];
        if (isset($kode)) {
            $IDProdukTipe = Purify::clean(my_decrypt($kode));
            $x['data'] = $this->tipeProduk->getRow([
                'where' => [
                    'IDProdukTipe' => $IDProdukTipe,
                ],
            ])['data'];
        }

        return view('manajemen.tipe-produk.create', $x);
    }

    public function postStore(Request $request)
    {
        $insertdata = request()->except(['_token']);
        DB::beginTransaction();
        try {
            $IDProdukTipe = my_decrypt(Purify::clean($request->IDProdukTipe));
            $edit = true;
            if ($IDProdukTipe == '') {
                $edit = false;
                $IDProdukTipe = $this->tipeProduk->getKode();
            }

            if (! $edit) {
                $pesan = 'menambah data';
                $insertdata['IDProdukTipe'] = $IDProdukTipe;
                $insertdata['IsAktif'] = 1;
                $result = $this->tipeProduk->insertData($insertdata);
            } else {
                $pesan = 'mengubah data';
                unset($insertdata['IDProdukTipe']);
                $result = $this->tipeProduk->updateData($insertdata, ['IDProdukTipe' => $IDProdukTipe]);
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
            $IDProdukTipe = isset($deleteParams['id']) ? Purify::clean(my_decrypt($deleteParams['id'])) : null;

            if (! $IDProdukTipe) {
                return response()->json([
                    'status' => false,
                    'message' => 'Mohon maaf data tidak ditemukan.',
                ]);
            }

            $result = $this->tipeProduk->updateData(['IsAktif' => 0], ['IDProdukTipe' => $IDProdukTipe]);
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
