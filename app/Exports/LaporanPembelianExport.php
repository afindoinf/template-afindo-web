<?php

namespace App\Exports;

use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Stevebauman\Purify\Facades\Purify;

class LaporanPembelianExport implements FromCollection, WithColumnWidths, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $data;
    
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function collection()
    {
        return collect($this->data);
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal Transaksi',
            'No. Transaksi',
            'No. Faktur Supplier',
            'Nama Supplier',
            'Umur Tempo (Hari)',
            'Tanggal Jatuh Tempo',
            'Tanggal Bayar',
            'Total Belanja',
            'Status Faktur',
        ];
    }

    public function map($row): array
    {
        static $no = 1;

        return [
            $no++,
            date('d-m-Y', strtotime($row['TanggalTrans'])),
            $row['KodeManual'],
            $row['NoFaktur'],
            $row['NamaUsaha'],
            $row['UmurTempo'],
            date('d-m-Y', strtotime($row['TglJatuhTempo'])),
            $row['TglBayar'] ? date('d-m-Y', strtotime($row['TglBayar'])) : '',
            displayNominal($row['TotalTagihan']),
            $row['StatusFaktur'],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,   // No
            'B' => 18,  // Tanggal Transaksi
            'C' => 20,  // No. Transaksi
            'D' => 25,  // No. Faktur Supplier
            'E' => 30,  // Nama Supplier
            'F' => 18,  // Umur Tempo (Hari)
            'G' => 18,  // Tanggal Jatuh Tempo
            'H' => 15,  // Tanggal Bayar
            'I' => 18,  // Total Belanja
            'J' => 15,  // Status Faktur
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style untuk header
            1 => [
                'font' => ['bold' => true],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E2E8F0'],
                ],
            ],
            // Style untuk kolom angka (Total Belanja)
            'I:I' => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
                ],
            ],
            // Style untuk kolom No
            'A:A' => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ],
            // Style untuk kolom Status
            'J:J' => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Laporan Pembelian';
    }
}
