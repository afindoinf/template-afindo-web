<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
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
        .header h2 {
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
            color: orange;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PENJUALAN</h2>
        <p>Periode: {{ $periode }}</p>
        <p>Tanggal Cetak: {{ date('d-m-Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 10%;">Tanggal</th>
                <th style="width: 12%;">No. Transaksi</th>
                <th style="width: 12%;">No. Faktur</th>
                <th style="width: 20%;">Nama Member</th>
                <th style="width: 8%;">Metode</th>
                <th style="width: 8%;">Jenis</th>
                <th style="width: 6%;">Tempo</th>
                <th style="width: 10%;">Jatuh Tempo</th>
                <th style="width: 10%;">Tgl Bayar</th>
                <th style="width: 12%;">Total</th>
                <th style="width: 8%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalKeseluruhan = 0;
                $totalLunas = 0;
                $totalBelumLunas = 0;
            @endphp
            @foreach($data as $index => $item)
                @php
                    $totalKeseluruhan += $item['TotalTagihan'];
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
                    <td>{{ $item['NoFakturPajak'] ?? '-' }}</td>
                    <td>{{ $item['NamaUsaha'] ?? '-' }}</td>
                    <td class="text-center">{{ $item['MetodeBayar'] ?? '-' }}</td>
                    <td class="text-center">{{ $item['JenisBayar'] ?? '-' }}</td>
                    <td class="text-center">{{ $item['UmurTempo'] }}</td>
                    <td class="text-center">{{ date('d-m-Y', strtotime($item['TglJatuhTempo'])) }}</td>
                    <td class="text-center">{{ $item['TglBayar'] ? date('d-m-Y', strtotime($item['TglBayar'])) : '-' }}</td>
                    <td class="text-right">{{ displayNominal($item['TotalTagihan'], '') }}</td>
                    <td class="text-center {{ $item['StatusFaktur'] == 'LUNAS' ? 'status-lunas' : 'status-belum' }}">
                        {{ $item['StatusFaktur'] }}
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="10" class="text-right">TOTAL KESELURUHAN:</td>
                <td class="text-right">{{ displayNominal($totalKeseluruhan, '') }}</td>
                <td></td>
            </tr>
            <tr>
                <td colspan="10" class="text-right">Total Lunas:</td>
                <td class="text-right status-lunas">{{ displayNominal($totalLunas, '') }}</td>
                <td></td>
            </tr>
            <tr>
                <td colspan="10" class="text-right">Total Belum Lunas:</td>
                <td class="text-right status-belum">{{ displayNominal($totalBelumLunas, '') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 30px; font-size: 10px;">
        <p><strong>Keterangan:</strong></p>
        <ul>
            <li>Laporan ini menampilkan data penjualan yang telah selesai</li>
            <li>Total penjualan sudah termasuk PPN dan diskon yang berlaku</li>
            <li>Status LUNAS menunjukkan transaksi yang sudah dibayar penuh</li>
        </ul>
    </div>
</body>
</html>
