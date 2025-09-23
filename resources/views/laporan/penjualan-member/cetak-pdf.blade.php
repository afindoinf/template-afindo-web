<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan Per Member</title>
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
        .header h2 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .header p {
            margin: 5px 0;
            font-size: 12px;
        }
        .info {
            margin-bottom: 20px;
        }
        .info p {
            margin: 3px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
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
        .footer {
            margin-top: 30px;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PENJUALAN PER MEMBER</h2>
        <p>Periode: {{ $periode }}</p>
        @if($memberFilter)
            <p>Member: {{ $memberFilter }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="40%">Nama Member</th>
                <th width="20%">Jumlah Transaksi</th>
                <th width="35%">Total Penjualan</th>
            </tr>
        </thead>
        <tbody>
            @php
                $no = 1;
                $totalTransaksi = 0;
                $grandTotal = 0;
            @endphp
            @foreach($data as $row)
                @php
                    $totalTransaksi += $row->JumlahTransaksi;
                    $grandTotal += $row->TotalPenjualan;
                @endphp
                <tr>
                    <td class="text-center">{{ $no++ }}</td>
                    <td>{{ $row->NamaUsaha }}</td>
                    <td class="text-center">{{ number_format($row->JumlahTransaksi, 0, ',', '.') }}</td>
                    <td class="text-right">{{ displayNominal($row->TotalPenjualan) }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="2" class="text-center"><strong>TOTAL</strong></td>
                <td class="text-center"><strong>{{ number_format($totalTransaksi, 0, ',', '.') }}</strong></td>
                <td class="text-right"><strong>{{ displayNominal($grandTotal) }}</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ date('d-m-Y H:i:s') }}</p>
    </div>
</body>
</html>
