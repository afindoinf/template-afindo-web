<?php

namespace App\Http\Controllers\Manajemen;

use App\Http\Controllers\Controller;
use App\Models\AksesLevel;
use App\Models\MstUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;

class UserController extends Controller
{
    private $menu = 'Manajemen User';

    private $user;

    private $akses;

    public function __construct()
    {
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->user = new MstUser;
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
                'data' => 'NamaLengkap',
                'name' => 'Nama User',
                'cetak' => true,
            ],
            [
                'data' => 'NamaLevel',
                'name' => 'Level',
                'cetak' => true,
            ],
            [
                'data' => 'Email',
                'name' => 'Email',
                'cetak' => true,
            ],
            [
                'data' => 'NoHP',
                'name' => 'No HP',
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
                'url' => url('manajemen-user/create'),
            ];
        }
        if ($this->akses->DeleteData) {
            $buttons[] = [
                'type' => 'delete',
                'param' => ['id'],
                'url' => url('manajemen-user/delete'),
            ];
        }

        $config = [
            'ajaxUrl' => url('manajemen-user/listdata'),
            'columns' => $columns,
            'buttons' => $buttons,
            'title' => 'Manajemen User',
        ];

        return view('manajemen.user.index', [
            'config' => $config,
            'title' => 'Manajemen User',
        ]);
    }

    public function xgetListdata(Request $request)
    {
        $params = $request->all();

        $cari = Purify::clean($params['cari']) ?? '';
        unset($params['cari']);
        if ($cari != '') {
            $params['orLike'] = [
                ['NoHP', $cari],
                ['NamaLengkap', $cari],
                ['Email', $cari],
            ];
        }

        $params['join'] = [
            ['table' => 'akseslevel', 'on' => ['akseslevel.KodeLevel', 'mstuser.KodeLevel'], 'param' => 'inner'],
        ];

        $params['where'][] = ['mstuser.IsAktif', '=', 1];

        $params['pre_datatable'] = function ($datatable) {
            return $datatable->addColumn('action', function ($row) {
                $button = '';
                $button .= '<a style="padding:5px;" class="text-primary" href="'.url('manajemen-user/create/'.my_encrypt($row->IDUser)).'"><i class="bx bx-edit"></i> </a>';

                return $button;
            })
                // # tambahkan atribut data sesuai param yang digunakan pada deleteButton
                ->setRowData([
                    'data-id' => function ($row) {
                        return my_encrypt($row->IDUser);
                    },
                ])
                ->rawColumns(['action']);
        };

        return $this->user->getRows($params);
    }

    public function getCreate(Request $request, ?string $kode = null)
    {
        $x = [];
        $x['level'] = AksesLevel::get()->pluck('NamaLevel', 'KodeLevel')->toArray();
        if (isset($kode)) {
            $IDUser = Purify::clean(my_decrypt($kode));
            $x['data'] = $this->user->getRow([
                'where' => [
                    'IDUser' => $IDUser,
                ],
            ])['data'];
        }

        return view('manajemen.user.create', $x);
    }

    public function postCheckNip(Request $request)
    {
        $nip = Purify::clean($request->nip);
        $exists = MstUser::where('NIP', $nip)->where('IsAktif', 1)->count();

        return response()->json(['exists' => $exists]);
    }

    public function postStore(Request $request)
    {
        $insertdata = request()->except(['_token']);
        DB::beginTransaction();
        try {
            $IDUser = my_decrypt(Purify::clean($request->IDUser));
            $edit = true;
            if ($IDUser == '') {
                $edit = false;
                $IDUser = $this->user->getKode();

                // Validasi NIP unik untuk add data
                $nipExists = MstUser::where('NIP', $insertdata['NIP'])->where('IsAktif', 1)->count();
                if ($nipExists > 0) {
                    return response()->json(['status' => false, 'message' => 'NIP sudah digunakan, silakan gunakan NIP lain'], 200);
                }
            }

            if (! $edit) {
                $pesan = 'menambah data';
                $insertdata['IDUser'] = $IDUser;
                $insertdata['IsAktif'] = 1;
                $insertdata['Username'] = $insertdata['NIP'];
                $insertdata['Password'] = Hash::make($insertdata['Password']);
                $result = $this->user->insertData($insertdata);
            } else {
                $pesan = 'mengubah data';
                unset($insertdata['IDUser']);
                // Hapus password dari data update jika kosong atau tidak diubah
                if (empty($insertdata['Password'])) {
                    unset($insertdata['Password']);
                } else {
                    $insertdata['Password'] = Hash::make($insertdata['Password']);
                }
                $result = $this->user->updateData($insertdata, ['IDUser' => $IDUser]);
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
            $IDUser = isset($deleteParams['id']) ? Purify::clean(my_decrypt($deleteParams['id'])) : null;

            if (! $IDUser) {
                return response()->json([
                    'status' => false,
                    'message' => 'Mohon maaf data tidak ditemukan.',
                ]);
            }

            $result = $this->user->updateData(['IsAktif' => 0], ['IDUser' => $IDUser]);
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
