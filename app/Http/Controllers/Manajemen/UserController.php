<?php

namespace App\Http\Controllers\Manajemen;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;

class UserController extends Controller
{
    private $menu = 'Manajemen User';

    private $userService;

    private $akses;

    public function __construct(UserService $userService)
    {
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->userService = $userService;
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
        return $this->userService->getDatatableList($params);
    }

    public function getCreate(Request $request, ?string $kode = null)
    {
        $IDUser = null;
        if (isset($kode)) {
            $IDUser = Purify::clean(my_decrypt($kode));
        }

        $formData = $this->userService->getFormData($IDUser);

        return view('manajemen.user.create', [
            'level' => $formData['levels'],
            'data' => $formData['user'],
        ]);
    }

    public function postCheckNip(Request $request)
    {
        $nip = Purify::clean($request->nip);
        $excludeId = $request->exclude_id ? Purify::clean(my_decrypt($request->exclude_id)) : null;

        $exists = $this->userService->checkNipExists($nip, $excludeId);

        return response()->json(['exists' => $exists]);
    }

    public function postStore(Request $request)
    {
        $result = $this->userService->saveWithPhoto($request);

        return response()->json([
            'status' => $result['status'],
            'message' => $result['message']
        ], 200);
    }

    public function postDelete(Request $request)
    {
        $deleteParams = Purify::clean($request->all());
        $IDUser = isset($deleteParams['id']) ? Purify::clean(my_decrypt($deleteParams['id'])) : null;

        if (!$IDUser) {
            return response()->json([
                'status' => false,
                'message' => 'Mohon maaf data tidak ditemukan.',
            ]);
        }

        $result = $this->userService->delete($IDUser);

        return response()->json([
            'status' => $result['status'],
            'message' => $result['message']
        ], 200);
    }
}
