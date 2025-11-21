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

class LaporanPiutangExport implements FromCollection, WithColumnWidths, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $params;

    protected $tglawal;

    protected $tglakhir;

    protected $customer;

    protected $status;

    public function __construct($params)
    {
        $this->params = $params;

        $tgl = isset($params['tanggal']) ? Purify::clean($params['tanggal']) : '';
        if ($tgl != '') {
            $tgl = explode(' - ', $tgl);
            $this->tglawal = date('Y-m-d', strtotime($tgl[0]));
            $this->tglakhir = date('Y-m-d', strtotime($tgl[1]));
        } else {
            $this->tglawal = date('Y-m-d', strtotime('-1 month'));
            $this->tglakhir = date('Y-m-d');
        }

        $this->customer = isset($params['customer']) ? Purify::clean($params['customer']) : '';
        $this->status = isset($params['status']) ? Purify::clean($params['status']) : '';
    }

    public function collection()
    {
        $where = [
            [DB::raw('DATE(transaksi.TanggalTrans)'), '>=', $this->tglawal],
            [DB::raw('DATE(transaksi.TanggalTrans)'), '<=', $this->tglakhir],
            ['transaksi.JenisTrans', '=', 'PENJUALAN'],
            ['transaksi.StatusTrans', '=', 'SELESAI'],
        ];

        if ($this->customer != '') {
            $where[] = ['transaksi.IDPerson', '=', my_decrypt($this->customer)];
        }

        if ($this->status != '') {
            $where[] = ['transaksi.StatusFaktur', '=', $this->status];
        }

        $transaksi = new Transaksi;

        return collect($transaksi->getRows([
            'where' => $where,
            'join' => [
                [
                    'table' => 'mstperson',
                    'on' => ['mstperson.IDPerson', 'transaksi.IDPerson'],
                    'param' => 'left',
                ],
                [
                    'table' => 'transaksi AS t1',
                    'on' => ['transaksi.NoTrans', 't1.NoReferensi'],
                    'param' => 'left',
                ],
            ],
            'select' => [
                'transaksi.NoTrans',
                'transaksi.KodeManual',
                'transaksi.TanggalTrans',
                'transaksi.IDPerson',
                'transaksi.TotalHarga',
                'transaksi.NominalDebet',
                'transaksi.BuktiBayar',
                'transaksi.IsVerified',
                'transaksi.UserVerify',
                'transaksi.TglVerify',
                'transaksi.IsBayar',
                'transaksi.IsDisiapkan',
                'transaksi.UserDisiapkan',
                'transaksi.TglDisiapkan',
                'transaksi.IsDikirim',
                'transaksi.UserKirim',
                'transaksi.TglKirim',
                'transaksi.UserKurirPengirim',
                'transaksi.IsSerahCust',
                'transaksi.TglSerahCust',
                'transaksi.StatusTrans',
                'IF(transaksi.MetodeBayar = "COD", transaksi.JenisBayar, t1.JenisBayar) AS JenisBayar',
                'transaksi.Ongkir',
                'transaksi.TotalTagihan',
                'transaksi.TipeTrans',
                'transaksi.TipeKirim',
                'transaksi.JenisTrans',
                'transaksi.NoReferensi',
                'transaksi.NominalKredit',
                'transaksi.KetVerify',
                'transaksi.KetCust',
                'transaksi.MetodeBayar',
                'transaksi.NoFaktur',
                'transaksi.StatusFaktur',
                'transaksi.TglPenagihan',
                'transaksi.NominalRetur',
                'transaksi.TagihanSetelahRetur',
                'transaksi.IsVerifRetur',
                'transaksi.TglVerifRetur',
                'transaksi.UserVerifRetur',
                'transaksi.NoFakturPajak',
                'transaksi.UmurTempo',
                'transaksi.TglJatuhTempo',
                'transaksi.DiskonProsen',
                'transaksi.DiskonNominal',
                'transaksi.DiskonCOD',
                'transaksi.PPNProsen',
                'transaksi.PPNNominal',
                'transaksi.FileFakturPajak',
                'transaksi.AlasanRetur',
                'mstperson.NamaUsaha',
                'IF(transaksi.MetodeBayar = "COD", transaksi.TanggalTrans, t1.TanggalTrans) AS TglBayar',
            ],
            'order_by' => 'transaksi.TanggalTrans',
        ])['data']);
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal Transaksi',
            'No. Transaksi',
            'No. Faktur Pajak',
            'Nama Customer',
            'Umur Tempo Kredit',
            'Tgl. Jatuh Tempo',
            'Tgl. Bayar',
            'Total Piutang',
            'Status Piutang',
        ];
    }

    public function map($row): array
    {
        static $no = 1;

        return [
            $no++,
            date('d-m-Y', strtotime($row['TanggalTrans'])),
            $row['KodeManual'],
            $row['NoFakturPajak'] ?? '',
            $row['NamaUsaha'] ?? '',
            $row['UmurTempo'] ?? '',
            date('d-m-Y', strtotime($row['TglJatuhTempo'])),
            $row['TglBayar'] ? date('d-m-Y', strtotime($row['TglBayar'])) : '',
            displayNominal($row['TotalTagihan']),
            $row['StatusFaktur'] ?? 'BELUM LUNAS',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,   // No
            'B' => 15,  // Tanggal Transaksi
            'C' => 20,  // No. Transaksi
            'D' => 20,  // No. Faktur Pajak
            'E' => 25,  // Nama Customer
            'F' => 15,  // Umur Tempo Kredit
            'G' => 15,  // Tgl. Jatuh Tempo
            'H' => 15,  // Tgl. Bayar
            'I' => 18,  // Total Piutang
            'J' => 15,  // Status Piutang
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A1:J1' => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'FFE2E2E2',
                    ],
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Laporan Piutang';
    }
}
