<?php

namespace App\Http\Controllers\Manajemen;

use App\Http\Controllers\Controller;
use App\Services\BarangService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;

class BarangController extends Controller
{
    protected $service;

    protected $menu = 'Manajemen Barang';

    protected $akses;

    public function __construct(BarangService $service)
    {
        $this->service = $service;
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->akses = $this->getAkses();
    }

    protected function getColumns(): array
    {
        return [
            ['data' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false, 'name' => 'No', 'class' => 'text-center', 'width' => '5%'],
            ['data' => 'KodeBarang', 'name' => 'Kode Barang'],
            ['data' => 'NamaBarang', 'name' => 'Nama Barang'],
            ['data' => 'NamaProdukTipe', 'name' => 'Tipe Produk'],
            ['data' => 'Brand', 'name' => 'Brand'],
            ['data' => 'UOM', 'name' => 'UOM', 'class' => 'text-center'],
            ['data' => 'HargaBeli', 'name' => 'Harga Beli', 'class' => 'text-right'],
            ['data' => 'HargaJual', 'name' => 'Harga Jual', 'class' => 'text-right'],
            ['orderable' => false, 'class' => 'text-center', 'data' => 'action', 'name' => '#', 'width' => '15%'],
        ];
    }

    protected function getButtons(): array
    {
        $buttons = [];
        if ($this->akses->AddData) {
            $buttons[] = ['type' => 'add', 'label' => 'Tambah Data', 'url' => url('manajemen-barang/create')];
        }
        if ($this->akses->DeleteData) {
            $buttons[] = ['type' => 'delete', 'param' => ['id'], 'url' => url('manajemen-barang/delete')];
        }

        return $buttons;
    }

    protected function generateActionButtons($row): string
    {
        if (! $this->akses->EditData) {
            return '';
        }

        return sprintf(
            '<a style="padding:3px;" class="text-primary" href="%s"><i class="bx bx-cog"></i></a>
             <a style="padding:3px;" class="text-primary" href="%s"><i class="bx bx-edit"></i></a>',
            url('manajemen-barang/harga/'.my_encrypt($row->IDBarang)),
            url('manajemen-barang/create/'.my_encrypt($row->IDBarang))
        );
    }

    public function getIndex(Request $request)
    {
        $config = [
            'ajaxUrl' => url('manajemen-barang/listdata'),
            'columns' => $this->getColumns(),
            'buttons' => $this->getButtons(),
            'title' => 'Manajemen Barang',
        ];
        $formData = $this->service->getFormData(null);
        $produkTipeList = $formData['produkTipeList'] ?? [];

        return view('manajemen.barang.index', compact('config', 'produkTipeList'));
    }

    public function xgetListdata(Request $request)
    {
        $params = $request->all();
        $params['cari'] = $request->input('cari', '');
        $params['IDProdukTipe'] = $request->input('IDProdukTipe', '');

        $params['pre_datatable'] = function ($datatable) {
            return $datatable
                ->addColumn('action', fn ($row) => $this->generateActionButtons($row))
                ->setRowData(['data-id' => fn ($row) => my_encrypt($row->IDBarang)])
                ->rawColumns(['action']);
        };

        return $this->service->getDatatableList($params);
    }

    public function getCreate(Request $request, ?string $kode = null)
    {
        $id = $kode ? Purify::clean(my_decrypt($kode)) : null;
        $data = $this->service->getFormData($id);

        return view('manajemen.barang.create', [
            'data' => $data['barang'] ?? null,
            'KodeBarang' => $data['kode'] ?? null,
            'produkTipeList' => $data['produkTipeList'] ?? [],
        ]);
    }

    public function postStore(Request $request)
    {
        $result = $this->service->saveWithFiles($request);

        return response()->json($result, $result['code'] ?? 200);
    }

    public function postDelete(Request $request)
    {
        $id = Purify::clean(my_decrypt($request->input('id')));
        $result = $this->service->delete($id);

        return response()->json($result, $result['code'] ?? 200);
    }

    public function getHarga(Request $request, ?string $kode = null)
    {
        $id = Purify::clean(my_decrypt($kode));
        $info = $this->service->getHargaInfo($id);

        return view('manajemen.barang.harga', [
            'data' => $info['data'],
            'satuan' => $info['satuan'],
            'hargasatuan' => $info['hargasatuan'],
        ]);
    }

    public function postStoreHarga(Request $request)
    {
        $result = $this->service->saveHarga($request);

        return response()->json($result, $result['code'] ?? 200);
    }

    public function getDiskon(Request $request, ?string $kode = null, ?string $kodeSatuan = null)
    {
        $idBarang = my_decrypt(Purify::clean($kode));
        $idSatuan = my_decrypt(Purify::clean($kodeSatuan));
        $info = $this->service->getDiskonInfo($idBarang, $idSatuan);

        return view('manajemen.barang.diskon', [
            'data' => $info['data'],
            'diskon' => $info['diskon'],
        ]);
    }

    public function postStoreDiskon(Request $request)
    {
        $result = $this->service->saveDiskon($request);

        return response()->json($result, $result['code'] ?? 200);
    }
}
