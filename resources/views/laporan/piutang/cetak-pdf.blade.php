<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Piutang</title>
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
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .header p {
            margin: 5px 0;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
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
        .total-row {
            font-weight: bold;
            background-color: #f9f9f9;
        }
        .status-lunas {
            color: green;
            font-weight: bold;
        }
        .status-belum {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PIUTANG</h1>
        <p>Periode: {{ $periode }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Tanggal</th>
                <th width="15%">No. Transaksi</th>
                <th width="15%">No. Faktur</th>
                <th width="20%">Customer</th>
                <th width="8%">Tempo</th>
                <th width="12%">Jatuh Tempo</th>
                <th width="12%">Tgl. Bayar</th>
                <th width="15%">Total Piutang</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalPiutang = 0;
                $totalLunas = 0;
                $totalBelumLunas = 0;
            @endphp
            @foreach($data as $index => $item)
                @php
                    $totalPiutang += $item['TotalTagihan'];
                    if($item['StatusFaktur'] == 'LUNAS') {
                        $totalLunas += $item['TotalTagihan'];
                    } else {
                        $totalBelumLunas += $item['TotalTagihan'];
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ date('d-m-Y', strtotime($item['TanggalTrans'])) }}</td>
                    <td>{{ $item['KodeManual'] }}</td>
                    <td>{{ $item['NoFaktur'] ?? '-' }}</td>
                    <td>{{ $item['NamaUsaha'] ?? '-' }}</td>
                    <td class="text-center">{{ $item['UmurTempo'] ?? '-' }}</td>
                    <td class="text-center">{{ $item['TglJatuhTempo'] ? date('d-m-Y', strtotime($item['TglJatuhTempo'])) : '-' }}</td>
                    <td class="text-center">{{ $item['TglBayar'] ? date('d-m-Y', strtotime($item['TglBayar'])) : '-' }}</td>
                    <td class="text-right">{{ displayNominal($item['TotalTagihan'], '') }}</td>
                    <td class="text-center {{ $item['StatusFaktur'] == 'LUNAS' ? 'status-lunas' : 'status-belum' }}">
                        {{ $item['StatusFaktur'] ?? 'BELUM LUNAS' }}
                    </td>
                </tr>
            @endforeach

            <!-- Summary Rows -->
            <tr class="total-row">
                <td colspan="8" class="text-right"><strong>TOTAL KESELURUHAN:</strong></td>
                <td class="text-right"><strong>{{ displayNominal($totalPiutang, '') }}</strong></td>
                <td></td>
            </tr>
            <tr class="total-row">
                <td colspan="8" class="text-right"><strong>TOTAL LUNAS:</strong></td>
                <td class="text-right"><strong>{{ displayNominal($totalLunas, '') }}</strong></td>
                <td class="text-center status-lunas"><strong>LUNAS</strong></td>
            </tr>
            <tr class="total-row">
                <td colspan="8" class="text-right"><strong>TOTAL BELUM LUNAS:</strong></td>
                <td class="text-right"><strong>{{ displayNominal($totalBelumLunas, '') }}</strong></td>
                <td class="text-center status-belum"><strong>BELUM LUNAS</strong></td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 30px; font-size: 10px; color: #666;">
        <p>Dicetak pada: {{ date('d-m-Y H:i:s') }}</p>
    </div>
</body>
</html>
