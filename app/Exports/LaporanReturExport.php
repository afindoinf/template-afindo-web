<?php

namespace App\Exports;

use App\Models\MstPerson;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanReturExport implements FromCollection, WithColumnWidths, WithHeadings, WithMapping, WithStyles
{
    protected $tanggal;

    protected $member;

    protected $person;

    public function __construct($params = [])
    {
        $this->tanggal = $params['tanggal'] ?? '';
        $this->member = $params['member'] ?? '';
        $this->person = new MstPerson;
    }

    public function collection()
    {
        if ($this->tanggal != '') {
            $tgl = explode(' - ', $this->tanggal);
            $tglawal = date('Y-m-d', strtotime($tgl[0]));
            $tglakhir = date('Y-m-d', strtotime($tgl[1]));
        } else {
            $tglawal = date('Y-m-d', strtotime('-1 month'));
            $tglakhir = date('Y-m-d');
        }

        $query = DB::table('transaksi')
            ->select([
                'transaksi.*',
                'mstperson.NamaUsaha',
                'mstperson.NamaPIC',
            ])
            ->leftJoin('mstperson', 'mstperson.IDPerson', '=', 'transaksi.IDPerson')
            ->where('TanggalTrans', '>=', $tglawal)
            ->where('TanggalTrans', '<=', $tglakhir)
            ->where('JenisTrans', '=', 'RETUR JUAL')
            ->where('IsVerifRetur', '=', 1);

        if (! empty($this->member)) {
            $query->where('transaksi.IDPerson', '=', my_decrypt($this->member));
        }

        return $query->orderBy('TanggalTrans', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal Transaksi',
            'No. Transaksi',
            'No. Faktur Pajak',
            'Nama Usaha',
            'Nama PIC',
            'Nominal Retur',
            'Tagihan Setelah Retur',
            'Tanggal Verifikasi',
            'User Verifikasi',
        ];
    }

    public function map($row): array
    {
        static $no = 1;

        return [
            $no++,
            date('d/m/Y', strtotime($row->TanggalTrans)),
            $row->KodeManual,
            $row->NoFakturPajak,
            $row->NamaUsaha,
            $row->NamaPIC,
            displayNominal($row->NominalRetur ?? 0),
            displayNominal($row->TagihanSetelahRetur ?? 0),
            $row->TglVerifRetur ? date('d/m/Y', strtotime($row->TglVerifRetur)) : '-',
            $row->UserVerifRetur ?? '-',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 15,
            'C' => 20,
            'D' => 20,
            'E' => 25,
            'F' => 20,
            'G' => 15,
            'H' => 20,
            'I' => 15,
            'J' => 15,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E2E8F0'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
            ],
            'A:J' => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
            ],
            'A:A' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'B:B' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'G:H' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]],
            'I:I' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
        ];
    }
}
