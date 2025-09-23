<!DOCTYPE html>
<html>

<head>
    <title>Laporan Retur Jual</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .company-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .report-title {
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
        }

        .filter-info {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f5f5f5;
            border: 1px solid #ddd;
        }

        .filter-row {
            margin-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
        }

        .summary {
            margin-top: 20px;
            padding: 10px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="company-name">{{ config('app.company.name') }}</div>
        <div class="report-title">LAPORAN RETUR JUAL</div>
    </div>

    <div class="filter-info">
        <div class="filter-row">
            <strong>Periode:</strong> {{ date('d/m/Y', strtotime($tglawal)) }} -
            {{ date('d/m/Y', strtotime($tglakhir)) }}
        </div>
        @if ($memberFilter)
            <div class="filter-row">
                <strong>Member:</strong> {{ $memberFilter }}
            </div>
        @endif
        <div class="filter-row">
            <strong>Total Transaksi:</strong> {{ count($data) }} transaksi
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Tanggal</th>
                <th width="15%">No. Transaksi</th>
                <th width="15%">No. Faktur</th>
                <th width="20%">Nama Usaha</th>
                <th width="15%">Nominal Retur</th>
                <th width="18%">Tagihan Setelah Retur</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalNominalRetur = 0;
                $totalTagihanSetelahRetur = 0;
            @endphp
            @foreach ($data as $index => $item)
                @php
                    $totalNominalRetur += $item->NominalRetur ?? 0;
                    $totalTagihanSetelahRetur += $item->TagihanSetelahRetur ?? 0;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ date('d/m/Y', strtotime($item->TanggalTrans)) }}</td>
                    <td>{{ $item->KodeManual }}</td>
                    <td>{{ $item->NoFakturPajak }}</td>
                    <td>{{ $item->NamaUsaha }}</td>
                    <td class="text-right">{{ displayNominal($item->NominalRetur ?? 0, '') }}</td>
                <td class="text-right">{{ displayNominal($item->TagihanSetelahRetur ?? 0, '') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #e9ecef; font-weight: bold;">
                <td colspan="5" class="text-center">TOTAL</td>
                <td class="text-right">{{ displayNominal($totalNominalRetur, '') }}</td>
                <td class="text-right">{{ displayNominal($totalTagihanSetelahRetur, '') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="summary">
        <strong>Ringkasan:</strong><br>
        - Total Transaksi Retur: {{ count($data) }} transaksi<br>
        - Total Nominal Retur: {{ displayNominal($totalNominalRetur) }}<br>
                - Total Tagihan Setelah Retur: {{ displayNominal($totalTagihanSetelahRetur) }}
    </div>

    <div class="footer">
        Dicetak pada: {{ date('d/m/Y H:i:s') }}
    </div>
</body>

</html>
