<?php

namespace App\Http\Controllers\Manajemen;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHakAksesRequest;
use App\Services\HakAksesService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;

class HakAksesController extends Controller
{
    private $menu = 'Manajemen Hak Akses';
    private $service;

    public function __construct(HakAksesService $service)
    {
        $this->service = $service;
        // In the original code, 'akses' was fetched here for buttons logic.
        // We might need to keep that if it's used globally, but checking permissions should ideally be done differently.
        // For now, I'll keep the view sharing.
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
    }

    public function getIndex(Request $request)
    {
        // Permission check can be added here or via Middleware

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

        // Assuming permission logic is handled via global helper/middleware, 
        // strictly speaking we should query "Show Add Button?" from service or auth helper.
        // For now hardcoded true or keeping original logic if $this->akses was available.
        // I will re-implement getAkses in a private method or assume it's injected in View automatically if needed,
        // but to match previous behavior let's reconstruct it.
        $akses = $this->getAkses();

        $buttons = [];
        if ($akses->AddData) {
            $buttons[] = [
                'type' => 'add',
                'url' => url('manajemen-hak-akses/create'),
                'text' => 'Tambah Data',
                'class' => 'btn-primary',
            ];
        }

        /*
        if ($akses->DeleteData) {
            $buttons[] = [
                'type' => 'delete',
                'param' => ['id'], // Parameter 'id' yang akan diambil dari row data
                'url' => url('manajemen-hak-akses/delete'),
            ];
        }
        */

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

    public function getListdata(Request $request)
    {
        $params = $request->all();
        // Add specific DataTables configuration for actions here since it involves UI generation (HTML)
        // Ideally UI generation moves to Front-End or Transformer, but keeping it here for DataTables compliance.
        $akses = $this->getAkses();

        $params['pre_datatable'] = function ($datatable) use ($akses) {
            return $datatable->addColumn('action', function ($row) use ($akses) {
                $button = '';
                if ($akses->EditData) {
                    $button .= '<a style="padding:5px;" class="text-warning" href="' . url('manajemen-hak-akses/create/' . my_encrypt($row->KodeLevel)) . '"><i class="bx bx-edit"></i></a>';
                }
                if ($akses->DeleteData) {
                    $button .= '<button type="button" style="padding:5px; border:none; background:none;" class="text-danger btn-delete" data-id="' . my_encrypt($row->KodeLevel) . '"><i class="bx bx-trash"></i></button>';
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

        return $this->service->getDatatable($params);
    }

    public function getCreate(Request $request, ?string $kode = null)
    {
        $result = $this->service->getForm($kode);

        if (!$result['status']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return view('manajemen.hak-akses.create', $result['data']);
    }

    public function postStore(StoreHakAksesRequest $request)
    {
        // No manual validation here, StoreHakAksesRequest handles it.
        $result = $this->service->store($request->validated());
        return response()->json($result, $result['code']);
    }

    public function postDelete(Request $request)
    {
        // Basic validation for ID presence
        $id = Purify::clean($request->input('id'));
        $result = $this->service->delete($id);
        return response()->json($result, $result['code']);
    }
}
