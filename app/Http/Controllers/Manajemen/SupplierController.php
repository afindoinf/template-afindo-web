<?php

namespace App\Http\Controllers\Manajemen;

use App\Http\Controllers\Controller;
use App\Models\MstDesa;
use App\Models\MstKabupaten;
use App\Models\MstKecamatan;
use App\Models\MstPerson;
use App\Models\MstProvinsi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;

class SupplierController extends Controller
{
    private $menu = 'Manajemen Supplier';

    private $supplier;

    private $akses;

    public function __construct()
    {
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->supplier = new MstPerson;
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
                'data' => 'NoHP',
                'name' => 'No HP',
                'cetak' => true,
            ],
            [
                'data' => 'Email',
                'name' => 'Email',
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
                'url' => url('manajemen-supplier/create'),
            ];
        }
        if ($this->akses->DeleteData) {
            $buttons[] = [
                'type' => 'delete',
                'param' => ['id'],
                'url' => url('manajemen-supplier/delete'),
            ];
        }

        $config = [
            'ajaxUrl' => url('manajemen-supplier/listdata'),
            'columns' => $columns,
            'buttons' => $buttons,
            'title' => 'Manajemen Supplier',
        ];

        return view('manajemen.supplier.index', [
            'config' => $config,
            'title' => 'Manajemen Supplier',
        ]);
    }

    public function xgetListdata(Request $request)
    {
        $params = $request->all();

        $cari = Purify::clean($params['cari']) ?? '';
        unset($params['cari']);
        if ($cari != '') {
            $params['orLike'] = [
                ['NamaUsaha', $cari],
                ['NamaPIC', $cari],
                ['NoHP', $cari],
                ['Email', $cari],
            ];
        }

        $params['where'][] = ['IsSupplier', '=', 1];

        $params['pre_datatable'] = function ($datatable) {
            return $datatable
                ->addColumn('action', function ($row) {
                    $button = '';
                    if ($this->akses->EditData) {
                        $button .= '<a style="padding:5px;" class="text-primary" href="'.url('manajemen-supplier/create/'.my_encrypt($row->IDPerson)).'"><i class="bx bx-edit"></i> </a>';
                    }

                    return $button;
                })
                ->setRowData([
                    'data-id' => function ($row) {
                        return my_encrypt($row->IDPerson);
                    },
                ])
                ->rawColumns(['action']);
        };

        $params['with'] = ['mstDesa.mstKecamatan.mstKabupaten.mstProvinsi'];

        return $this->supplier->getRows($params);
    }

    public function getCreate(Request $request, ?string $kode = null)
    {
        $x = [];
        if (isset($kode)) {
            $IDPerson = Purify::clean(my_decrypt($kode));
            $x['data'] = $this->supplier->getRow([
                'where' => [
                    'IDPerson' => $IDPerson,
                ],
            ])['data'];
        }

        $x['provinsi'] = MstProvinsi::all();

        return view('manajemen.supplier.create', $x);
    }

    public function postStore(Request $request)
    {
        $insertdata = request()->except(['_token']);
        DB::beginTransaction();
        try {
            $IDPerson = my_decrypt(Purify::clean($request->IDPerson));
            $edit = true;
            if ($IDPerson == '') {
                $edit = false;
                $IDPerson = $this->supplier->getKodeSupplier();
            }

            // Handle TglRegistrasi field
            if (isset($insertdata['TglRegistrasi']) && ! empty($insertdata['TglRegistrasi'])) {
                // Convert date format if needed (from Y-m-d to database format)
                $insertdata['TglRegistrasi'] = date('Y-m-d', strtotime($insertdata['TglRegistrasi']));
            }

            if (! $edit) {
                $pesan = 'menambah data';
                $insertdata['IDPerson'] = $IDPerson;
                $insertdata['IsSupplier'] = 1;
                // Use form date if provided, otherwise use current date
                if (! isset($insertdata['TglRegistrasi']) || empty($insertdata['TglRegistrasi'])) {
                    $insertdata['TglRegistrasi'] = now();
                }
                $result = $this->supplier->insertData($insertdata);
            } else {
                $pesan = 'mengubah data';
                unset($insertdata['IDPerson']);
                $result = $this->supplier->updateData($insertdata, ['IDPerson' => $IDPerson]);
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

            $IDPerson = isset($deleteParams['id']) ? Purify::clean(my_decrypt($deleteParams['id'])) : null;

            if (! $IDPerson) {
                return response()->json([
                    'status' => false,
                    'message' => 'Mohon maaf data tidak ditemukan.',
                ]);
            }

            $result = $this->supplier->deleteData(['IDPerson' => $IDPerson]);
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

    public function getKabupaten(Request $request)
    {
        $idProv = $request->id_prov;
        $kabupaten = MstKabupaten::where('IDProv', $idProv)->get();

        return response()->json($kabupaten);
    }

    public function getKecamatan(Request $request)
    {
        $idKab = $request->id_kab;
        $idProv = $request->id_prov;
        $kecamatan = MstKecamatan::where('IDKab', $idKab)->where('IDProv', $idProv)->get();

        return response()->json($kecamatan);
    }

    public function getDesa(Request $request)
    {
        $idKec = $request->id_kec;
        $idKab = $request->id_kab;
        $idProv = $request->id_prov;
        $desa = MstDesa::where('IDKec', $idKec)->where('IDKab', $idKab)->where('IDProv', $idProv)->get();

        return response()->json($desa);
    }
}
