<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Stevebauman\Purify\Facades\Purify;

class LaporanPendapatanExport implements FromCollection, WithColumnWidths, WithHeadings, WithMapping, WithStyles
{
    protected $params;

    public function __construct($params = [])
    {
        $this->params = $params;
    }

    public function collection()
    {
        $tgl = isset($this->params['tanggal']) ? Purify::clean($this->params['tanggal']) : '';
        if ($tgl != '') {
            $tgl = explode(' - ', $tgl);
            $tglawal = date('Y-m-d', strtotime($tgl[0]));
            $tglakhir = date('Y-m-d', strtotime($tgl[1]));
        } else {
            $tglawal = date('Y-m-d', strtotime('-1 month'));
            $tglakhir = date('Y-m-d');
        }

        return DB::table('transaksi')
            ->select(
                DB::raw('DATE(TanggalTrans) as TanggalTrans'),
                DB::raw('COUNT(*) as JumlahTransaksi'),
                DB::raw('SUM(NominalDebet) as TotalPendapatan')
            )
            ->where('TanggalTrans', '>=', $tglawal)
            ->where('TanggalTrans', '<=', $tglakhir)
            ->where('JenisTrans', '=', 'PENJUALAN')
            ->where('StatusTrans', '=', 'SELESAI')
            ->where('IsBayar', '=', 1)
            ->groupBy(DB::raw('DATE(TanggalTrans)'))
            ->orderBy('TanggalTrans', 'asc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Jumlah Transaksi',
            'Total Pendapatan',
        ];
    }

    public function map($row): array
    {
        static $no = 1;

        return [
            $no++,
            date('d-m-Y', strtotime($row->TanggalTrans)),
            number_format($row->JumlahTransaksi, 0, ',', '.'),
            displayNominal($row->TotalPendapatan),
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 15,
            'C' => 20,
            'D' => 20,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A:D' => ['alignment' => ['horizontal' => 'center']],
            'D:D' => ['alignment' => ['horizontal' => 'right']],
        ];
    }
}
