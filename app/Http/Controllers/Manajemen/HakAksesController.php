<?php

namespace App\Http\Controllers\Manajemen;

use App\Http\Controllers\Controller;
use App\Models\AksesLevel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;

class HakAksesController extends Controller
{
    private $menu = 'Manajemen Hak Akses';

    private $akseslevel;

    private $akses;

    public function __construct()
    {
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->akseslevel = new AksesLevel;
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
                'width' => '5%',
            ],
            [
                'data' => 'NamaLevel',
                'name' => 'Nama Level',
            ],
            [
                'class' => 'text-center',
                'data' => 'action',
                'name' => '#',
                'width' => '15%',
            ],

        ];

        $buttons = [];
        if ($this->akses->AddData) {
            $buttons[] = [
                'type' => 'add',
                'url' => url('manajemen-hak-akses/create'),
                'text' => 'Tambah Data',
                'class' => 'btn-primary',
            ];
        }

        if ($this->akses->DeleteData) {
            $buttons[] = [
                'type' => 'delete',
                'param' => ['id'],
                'url' => url('manajemen-hak-akses/delete'),
            ];
        }

        $config = [
            'ajaxUrl' => url('manajemen-hak-akses/listdata'),
            'columns' => $columns,
            'title' => 'Data Hak Akses Level',
            'buttons' => $buttons,
        ];

        return view('manajemen.hak-akses.index', [
            'config' => $config,
        ]);
    }

    public function xgetListdata(Request $request)
    {
        $params = $request->all();

        $cari = Purify::clean($params['cari']) ?? '';
        unset($params['cari']);
        if ($cari != '') {
            $params['orLike'] = [
                ['NamaLevel', $cari],
            ];
        }

        $params['where'][] = ['IsAktif', '=', 1];
        $params['pre_datatable'] = function ($datatable) {
            return $datatable->addColumn('action', function ($row) {
                $button = '';
                if ($this->akses->EditData) {
                    $button .= '<a style="padding:5px;" class="text-warning" href="'.url('manajemen-hak-akses/create/'.my_encrypt($row->KodeLevel)).'"><i class="bx bx-edit"></i></a>';
                }

                return $button;
            })->setRowData([
                'data-id' => function ($row) {
                    return my_encrypt($row->KodeLevel);
                },
                'data-name' => function ($row) {
                    return $row->NamaLevel;
                },
            ])->rawColumns(['action']);
        };

        return $this->akseslevel->getRows($params);
    }

    public function getCreate(Request $request, ?string $kode = null)
    {
        $x = [];
        if (isset($kode)) {
            $kodelevel = Purify::clean(my_decrypt($kode));
            $x['data'] = $this->akseslevel->getRow([
                'where' => [
                    'KodeLevel' => $kodelevel,
                ],
            ])['data'];

            $x['fitur'] = $this->akseslevel->getRows([
                'from' => 'serverfitur',
                'join' => [
                    [
                        'table' => 'fiturlevel',
                        'on' => ['serverfitur.KodeFitur', 'fiturlevel.KodeFitur'],
                        'param' => 'left',
                    ],
                ],
                'where' => [
                    'fiturlevel.KodeLevel' => $kodelevel,
                    'serverfitur.IsAktif' => 1,
                ],
            ])['data'];
        } else {
            $x['fitur'] = $this->akseslevel->getRows([
                'from' => 'serverfitur',
                'where' => [
                    'IsAktif' => 1,
                ],
                'select' => "KodeFitur, NamaFitur, '0' as ViewData, '0' as AddData, '0' as EditData, '0' as DeleteData, '0' as PrintData",
            ])['data'];
        }

        return view('manajemen.hak-akses.create', $x);
    }

    public function postStore(Request $request)
    {
        $KodeLevel = my_decrypt($request->KodeLevel);
        $insertdata = Purify::clean(request()->except(['_token']));

        $edit = true;
        if ($KodeLevel == '') {
            $edit = false;
            $KodeLevel = $this->akseslevel->createIdInt('KodeLevel', 'akseslevel');
        }

        // data item fiturlevel
        $fiturlevel = [];
        $kodefitur = $insertdata['KodeFitur'];
        $viewdata = $insertdata['ViewData'];
        $addData = $insertdata['AddData'];
        $editData = $insertdata['EditData'];
        $deleteData = $insertdata['DeleteData'];
        $printData = $insertdata['PrintData'];
        foreach ($kodefitur as $key => $value) {
            $fiturlevel[] = [
                'KodeLevel' => $KodeLevel,
                'KodeFitur' => $value,
                'ViewData' => $viewdata[$key] ?? 0,
                'AddData' => $addData[$key] ?? 0,
                'EditData' => $editData[$key] ?? 0,
                'DeleteData' => $deleteData[$key] ?? 0,
                'PrintData' => $printData[$key] ?? 0,
            ];
        }
        unset($insertdata['KodeFitur']);
        unset($insertdata['ViewData']);
        unset($insertdata['AddData']);
        unset($insertdata['EditData']);
        unset($insertdata['DeleteData']);
        unset($insertdata['PrintData']);

        if (! $edit) {
            // # tambah data
            $pesan = 'tambah data';
            $insertdata['KodeLevel'] = $KodeLevel;
            $insertdata['IsAktif'] = 1;
            $result = $this->akseslevel->insertData($insertdata);
        } else {
            // # update data
            $pesan = 'update data';
            unset($insertdata['KodeLevel']);
            $result = $this->akseslevel->updateData($insertdata, ['KodeLevel' => $KodeLevel]);
        }

        if (count($fiturlevel) > 0) {
            $this->akseslevel->deleteData(['KodeLevel' => $KodeLevel], 'fiturlevel');
            $this->akseslevel->insertData($fiturlevel, 'fiturlevel');
        }

        if ($result !== false) {
            return response()->json(['status' => true, 'message' => "Berhasil $pesan"], 200);
        } else {
            return response()->json(['status' => false, 'message' => "Gagal $pesan"], 200);
        }
    }

    public function postDelete(Request $request)
    {
        try {
            $id = Purify::clean($request->input('id'));

            if (empty($id)) {
                return response()->json(['status' => false, 'message' => 'ID tidak valid'], 400);
            }

            $kodeLevel = my_decrypt($id);

            // Soft delete dengan mengubah status IsAktif menjadi 0
            $result = $this->akseslevel->updateData(
                ['IsAktif' => 0],
                ['KodeLevel' => $kodeLevel]
            );

            if ($result !== false) {
                return response()->json(['status' => true, 'message' => 'Data berhasil dihapus'], 200);
            } else {
                return response()->json(['status' => false, 'message' => 'Gagal menghapus data'], 500);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Terjadi kesalahan: '.$e->getMessage()], 500);
        }
    }
}
