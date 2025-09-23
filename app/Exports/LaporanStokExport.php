<?php

namespace App\Exports;

use App\Models\ItemTransaksi;
use App\Models\PenyesuaianStok;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Stevebauman\Purify\Facades\Purify;

class LaporanStokExport implements FromCollection, WithHeadings, WithMapping, WithColumnWidths, WithStyles
{
    protected $params;
    protected $cari;
    protected $IDProdukTipe;

    public function __construct($params = [])
    {
        $this->cari = isset($params['cari']) ? $params['cari'] : '';
        $this->IDProdukTipe = isset($params['IDProdukTipe']) ? $params['IDProdukTipe'] : '';
    }

    public function collection()
    {
        $cari = Purify::clean($this->cari);
        $IDProdukTipe = Purify::clean($this->IDProdukTipe);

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

        if ($cari != '') {
            $query->where(function ($q) use ($cari) {
                $q->where('mstbarang.NamaBarang', 'LIKE', "%$cari%")
                  ->orWhere('itemtransaksi.KodeBatch', 'LIKE', "%$cari%")
                  ->orWhere('itemtransaksi.IDSatuan', 'LIKE', "%$cari%");
            });
        }

        if ($IDProdukTipe != '') {
            $query->where('mstbarang.IDProdukTipe', '=', $IDProdukTipe);
        }

        $data = $query->get();

        // Calculate stock for each item
        $penyesuaianStok = new PenyesuaianStok();
        foreach ($data as $item) {
            $stokTersedia = $penyesuaianStok->hitungStok(
                $item->IDBarang,
                $item->IDSatuan,
                $item->KodeBatch
            );
            $item->Stok = $stokTersedia;
        }

        return collect($data);
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Barang',
            'Nama Barang',
            'Tipe Produk',
            'Brand',
            'UOM',
            'Kode Batch',
            'Tgl Expired',
            'Stok',
            'Harga Beli',
            'Harga Jual'
        ];
    }

    public function map($row): array
    {
        static $no = 1;

        return [
            $no++,
            $row->KodeBarang ?? '-',
            $row->NamaBarang,
            $row->NamaProdukTipe ?? '-',
            $row->Brand ?? '-',
            $row->UOM ?? '-',
            $row->KodeBatch ?? '-',
            $row->TglExp ? date('d/m/Y', strtotime($row->TglExp)) : '-',
            number_format($row->Stok, 0, ',', '.'),
            $row->HargaBeli ? number_format($row->HargaBeli, 0, ',', '.') : '-',
            $row->HargaJual ? number_format($row->HargaJual, 0, ',', '.') : '-'
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8,   // No
            'B' => 15,  // Kode Barang
            'C' => 30,  // Nama Barang
            'D' => 20,  // Tipe Produk
            'E' => 15,  // Brand
            'F' => 10,  // UOM
            'G' => 15,  // Kode Batch
            'H' => 12,  // Tgl Expired
            'I' => 12,  // Stok
            'J' => 15,  // Harga Beli
            'K' => 15   // Harga Jual
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A:A' => ['alignment' => ['horizontal' => 'center']],  // No
            'B:B' => ['alignment' => ['horizontal' => 'center']],  // Kode Barang
            'F:F' => ['alignment' => ['horizontal' => 'center']],  // UOM
            'G:G' => ['alignment' => ['horizontal' => 'center']],  // Kode Batch
            'H:H' => ['alignment' => ['horizontal' => 'center']],  // Tgl Expired
            'I:I' => ['alignment' => ['horizontal' => 'center']],  // Stok
            'J:J' => ['alignment' => ['horizontal' => 'right']],   // Harga Beli
            'K:K' => ['alignment' => ['horizontal' => 'right']]    // Harga Jual
        ];
    }
}
