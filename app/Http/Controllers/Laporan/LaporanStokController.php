<?php

namespace App\Http\Controllers\Laporan;

use App\Exports\LaporanStokExport;
use App\Http\Controllers\Controller;
use App\Models\ItemTransaksi;
use App\Models\MstProdukTipe;
use App\Models\PenyesuaianStok;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Maatwebsite\Excel\Facades\Excel;
use Stevebauman\Purify\Facades\Purify;

class LaporanStokController extends Controller
{
    private $menu = 'Laporan Stok Barang';

    private $barang;

    private $produkTipe;

    private $akses;

    public function __construct()
    {
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->barang = new ItemTransaksi;
        $this->produkTipe = new MstProdukTipe;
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
                'data' => 'KodeBarang',
                'name' => 'Kode Barang',
                'cetak' => true,
            ],
            [
                'data' => 'NamaBarang',
                'name' => 'Nama Barang',
                'cetak' => true,
            ],
            [
                'data' => 'NamaProdukTipe',
                'name' => 'Tipe Produk',
                'cetak' => true,
            ],
            [
                'data' => 'Brand',
                'name' => 'Brand',
                'cetak' => true,
            ],
            [
                'data' => 'UOM',
                'name' => 'UOM',
                'class' => 'text-center',
                'cetak' => true,
            ],
            [
                'data' => 'KodeBatch',
                'name' => 'Kode Batch',
                'class' => 'text-center',
                'cetak' => true,
            ],
            [
                'data' => 'TglExp',
                'name' => 'Tgl Expired',
                'class' => 'text-center',
                'cetak' => true,
            ],
            [
                'data' => 'Stok',
                'name' => 'Stok',
                'class' => 'text-center',
                'cetak' => true,
            ],
            [
                'data' => 'HargaBeli',
                'name' => 'Harga Beli',
                'class' => 'text-right',
                'cetak' => true,
            ],
            [
                'data' => 'HargaJual',
                'name' => 'Harga Jual',
                'class' => 'text-right',
                'cetak' => true,
            ],
        ];

        $buttons = [];
        if ($this->akses->PrintData) {
            $buttons[] = [
                'type' => 'pdf',
                'label' => 'Cetak PDF',
                'url' => url('laporan-stok/cetak-pdf'),
            ];
            $buttons[] = [
                'type' => 'excel',
                'label' => 'Export Excel',
                'url' => url('laporan-stok/export-excel'),
            ];
        }

        $config = [
            'ajaxUrl' => url('laporan-stok/listdata'),
            'columns' => $columns,
            'buttons' => $buttons,
            'title' => 'Laporan Stok',
        ];

        $produkTipeList = $this->produkTipe->getRows([
            'select' => [
                'IDProdukTipe',
                'NamaProdukTipe',
            ],
            'where' => [
                ['IsAktif', '=', 1],
            ],
        ])['data'];

        return view('laporan.stok.index', [
            'config' => $config,
            'title' => 'Laporan Stok',
            'produkTipeList' => $produkTipeList,
        ]);
    }

    public function xgetListdata(Request $request)
    {
        $params = $request->all();

        $cari = Purify::clean($params['cari']) ?? '';
        unset($params['cari']);

        $IDProdukTipe = Purify::clean($params['IDProdukTipe']) ?? '';
        unset($params['IDProdukTipe']);

        $subQuery = DB::table('itemtransaksi')
            ->select(DB::raw('DISTINCT itemtransaksi.IDBarang, itemtransaksi.IDSatuan, itemtransaksi.KodeBatch, itemtransaksi.TglExp'))
            ->leftJoin('mstbarang', 'mstbarang.IDBarang', '=', 'itemtransaksi.IDBarang')
            ->where('mstbarang.IsAktif', '=', 1);

        if ($cari != '') {
            $subQuery->where(function ($q) use ($cari) {
                $q->where('mstbarang.NamaBarang', 'LIKE', "%$cari%")
                    ->orWhere('itemtransaksi.KodeBatch', 'LIKE', "%$cari%")
                    ->orWhere('itemtransaksi.IDSatuan', 'LIKE', "%$cari%");
            });
        }

        if ($IDProdukTipe != '') {
            $subQuery->where('mstbarang.IDProdukTipe', '=', $IDProdukTipe);
        }

        $query = DB::table(DB::raw("({$subQuery->toSql()}) as distinct_items"))
            ->mergeBindings($subQuery)
            ->leftJoin('hargasatuan', function ($join) {
                $join->on('hargasatuan.IDBarang', '=', 'distinct_items.IDBarang')
                    ->on('hargasatuan.IDSatuan', '=', 'distinct_items.IDSatuan');
            })
            ->leftJoin('mstbarang', 'mstbarang.IDBarang', '=', 'distinct_items.IDBarang')
            ->leftJoin('mstproduktipe', 'mstbarang.IDProdukTipe', '=', 'mstproduktipe.IDProdukTipe')
            ->select([
                'distinct_items.IDBarang',
                'distinct_items.IDSatuan',
                'distinct_items.KodeBatch',
                'distinct_items.TglExp',
                'hargasatuan.HargaBeli',
                'hargasatuan.HargaJual',
                'mstbarang.NamaBarang',
                'mstbarang.KodeBarang',
                'mstbarang.Brand',
                'mstbarang.UOM',
                'mstproduktipe.NamaProdukTipe',
            ])->whereRaw('distinct_items.KodeBatch IS NOT NULL')->orderBy('mstbarang.NamaBarang', 'asc');

        $datatable = \Yajra\DataTables\Facades\DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('Stok', function ($row) {
                $penyesuaianStok = new PenyesuaianStok;
                $stokTersedia = $penyesuaianStok->hitungStok(
                    $row->IDBarang,
                    $row->IDSatuan,
                    $row->KodeBatch
                );

                return number_format($stokTersedia, 0, ',', '.');
            })
            ->addColumn('TglExp', function ($row) {
                return $row->TglExp ? date('d/m/Y', strtotime($row->TglExp)) : '-';
            })
            ->rawColumns(['Stok']);

        return $datatable->make(true);
    }

    public function getCetakPdf(Request $request)
    {
        $params = $request->all();

        $cari = isset($params['cari']) ? Purify::clean($params['cari']) : '';
        $IDProdukTipe = isset($params['IDProdukTipe']) ? Purify::clean($params['IDProdukTipe']) : '';

        $query = DB::table('itemtransaksi')
            ->select(DB::raw('DISTINCT itemtransaksi.IDBarang, itemtransaksi.IDSatuan, itemtransaksi.KodeBatch, itemtransaksi.TglExp, hargasatuan.*, mstbarang.NamaBarang, mstbarang.KodeBarang, mstbarang.Brand, mstbarang.UOM, mstproduktipe.NamaProdukTipe, mstsatuan.NamaSatuan'))
            ->leftJoin('hargasatuan', function ($join) {
                $join->on('hargasatuan.IDBarang', '=', 'itemtransaksi.IDBarang')
                    ->on('hargasatuan.IDSatuan', '=', 'itemtransaksi.IDSatuan');
            })
            ->leftJoin('mstbarang', 'mstbarang.IDBarang', '=', 'itemtransaksi.IDBarang')
            ->leftJoin('mstproduktipe', 'mstbarang.IDProdukTipe', '=', 'mstproduktipe.IDProdukTipe')
            ->leftJoin('mstsatuan', 'itemtransaksi.IDSatuan', '=', 'mstsatuan.IDSatuan')
            ->where('mstbarang.IsAktif', '=', 1)
            ->whereRaw('itemtransaksi.KodeBatch IS NOT NULL')
            ->orderBy('mstbarang.NamaBarang', 'asc');

        if (! empty($cari)) {
            $query->where(function ($q) use ($cari) {
                $q->where('mstbarang.NamaBarang', 'LIKE', "%$cari%")
                    ->orWhere('itemtransaksi.KodeBatch', 'LIKE', "%$cari%")
                    ->orWhere('itemtransaksi.IDSatuan', 'LIKE', "%$cari%");
            });
        }

        if (! empty($IDProdukTipe)) {
            $query->where('mstbarang.IDProdukTipe', '=', $IDProdukTipe);
        }

        $data = $query->get();

        // Calculate stock for each item
        $penyesuaianStok = new PenyesuaianStok;
        foreach ($data as $item) {
            $stokTersedia = $penyesuaianStok->hitungStok(
                $item->IDBarang,
                $item->IDSatuan,
                $item->KodeBatch
            );
            $item->Stok = $stokTersedia;
        }

        $produkTipeFilter = '';
        if (! empty($IDProdukTipe)) {
            $produkTipe = $this->produkTipe->getRows([
                'where' => [['IDProdukTipe', '=', $IDProdukTipe]],
            ])['data'];
            $produkTipeFilter = $produkTipe->first()->NamaProdukTipe ?? '';
        }

        $pdf = Pdf::loadView('laporan.stok.cetak-pdf', [
            'data' => $data,
            'produkTipeFilter' => $produkTipeFilter,
            'cariFilter' => $cari,
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-stok-'.date('Y-m-d').'.pdf');
    }

    public function getExportExcel(Request $request)
    {
        $params = $request->all();

        $safeParams = [
            'cari' => isset($params['cari']) ? $params['cari'] : '',
            'IDProdukTipe' => isset($params['IDProdukTipe']) ? $params['IDProdukTipe'] : '',
        ];

        return Excel::download(new LaporanStokExport($safeParams), 'laporan-stok-'.date('Y-m-d').'.xlsx');
    }
}
