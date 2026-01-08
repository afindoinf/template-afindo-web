<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\MstPerson;
use App\Services\PembelianService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;

class PembelianController extends Controller
{
    protected $service;

    protected $menu = 'Pembelian Barang';

    protected $akses;

    public function __construct(PembelianService $service)
    {
        $this->service = $service;
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->akses = $this->getAkses();
    }

    protected function getColumns(): array
    {
        return [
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
                'data' => 'TanggalTrans',
                'name' => 'Tanggal Transaksi',
                'class' => 'text-center',
                'cetak' => true,
            ],
            [
                'data' => 'KodeManual',
                'name' => 'No. Transaksi',
                'cetak' => true,
            ],
            [
                'data' => 'NoFaktur',
                'name' => 'No. Faktur Supplier',
                'cetak' => true,
            ],
            [
                'data' => 'NamaUsaha',
                'name' => 'Nama Supplier',
                'cetak' => true,
            ],
            [
                'data' => 'UmurTempo',
                'name' => 'Umur Tempo Kredit',
                'class' => 'text-center',
                'cetak' => true,
            ],
            [
                'data' => 'TglJatuhTempo',
                'name' => 'Tgl. Jatuh Tempo',
                'class' => 'text-center',
                'cetak' => true,
            ],
            [
                'data' => 'TglBayar',
                'name' => 'Tgl. Bayar',
                'class' => 'text-center',
                'cetak' => true,
            ],
            [
                'data' => 'TotalTagihan',
                'name' => 'Total Belanja',
                'class' => 'text-right',
                'cetak' => true,
            ],
            [
                'data' => 'StatusFaktur',
                'name' => 'StatusFaktur',
                'class' => 'text-center',
                'cetak' => true,
            ],
            [
                'orderable' => false,
                'class' => 'text-center',
                'data' => 'action',
                'name' => '#',
                'cetak' => false,
                'width' => '15%',
            ],
        ];
    }

    protected function getButtons(): array
    {
        $buttons = [];

        if ($this->akses->AddData) {
            $buttons[] = [
                'type' => 'add',
                'label' => 'Tambah Data',
                'url' => url('transaksi-pembelian/create'),
            ];
        }

        if ($this->akses->DeleteData) {
            $buttons[] = [
                'type' => 'delete',
                'param' => ['id'],
                'url' => url('transaksi-pembelian/delete'),
            ];
        }

        return $buttons;
    }

    public function getIndex(Request $request)
    {
        $config = [
            'ajaxUrl' => url('transaksi-pembelian/listdata'),
            'columns' => $this->getColumns(),
            'buttons' => $this->getButtons(),
            'title' => 'Pembelian Barang',
        ];

        $personList = MstPerson::select('IDPerson', 'NamaUsaha')
            ->where('IsSupplier', 1)
            ->get();

        return view('transaksi.pembelian.index', [
            'config' => $config,
            'title' => 'Pembelian Barang',
            'personList' => $personList,
        ]);
    }

    public function getListdata(Request $request)
    {
        return $this->service->getListData($request->all());
    }

    public function getCreate(Request $request, ?string $kode = null)
    {
        $noTrans = $kode ? Purify::clean(my_decrypt($kode)) : null;
        $formData = $this->service->getFormData($noTrans);

        return view('transaksi.pembelian.create', $formData);
    }

    public function postStore(Request $request)
    {
        $result = $this->service->store($request->all());
        return response()->json($result, $result['code'] ?? 200);
    }

    public function getGenerateKode()
    {
        $result = $this->service->generateKode();
        return response()->json($result, $result['code'] ?? 200);
    }

    public function postDelete(Request $request)
    {
        $result = $this->service->delete($request->all());
        return response()->json($result, $result['code'] ?? 200);
    }
}
