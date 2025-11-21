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

class LaporanPenjualanMemberExport implements FromCollection, WithColumnWidths, WithHeadings, WithMapping, WithStyles
{
    protected $params;

    public function __construct($params)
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

        $member = isset($this->params['member']) ? Purify::clean($this->params['member']) : '';

        $query = DB::table('transaksi')
            ->join('mstperson', 'transaksi.IDPerson', '=', 'mstperson.IDPerson')
            ->select(
                'mstperson.IDPerson',
                'mstperson.NamaUsaha',
                DB::raw('COUNT(*) as JumlahTransaksi'),
                DB::raw('SUM(transaksi.TotalTagihan) as TotalPenjualan')
            )
            ->where(DB::raw('DATE(transaksi.TanggalTrans)'), '>=', $tglawal)
            ->where(DB::raw('DATE(transaksi.TanggalTrans)'), '<=', $tglakhir)
            ->where('transaksi.JenisTrans', '=', 'PENJUALAN')
            ->where('transaksi.StatusTrans', '=', 'SELESAI')
            ->where('transaksi.IsBayar', '=', 1)
            ->where('mstperson.IsSupplier', '=', 0);

        if ($member != '') {
            $query->where('mstperson.IDPerson', '=', $member);
        }

        return $query->groupBy('mstperson.IDPerson', 'mstperson.NamaUsaha')
            ->orderBy('mstperson.NamaUsaha', 'asc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Member',
            'Jumlah Transaksi',
            'Total Penjualan',
        ];
    }

    public function map($row): array
    {
        static $no = 1;

        return [
            $no++,
            $row->NamaUsaha,
            number_format($row->JumlahTransaksi, 0, ',', '.'),
            displayNominal($row->TotalPenjualan),
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8,
            'B' => 30,
            'C' => 20,
            'D' => 25,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A:A' => ['alignment' => ['horizontal' => 'center']],
            'C:C' => ['alignment' => ['horizontal' => 'center']],
            'D:D' => ['alignment' => ['horizontal' => 'right']],
        ];
    }
}
