<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pembelian</title>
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
        .footer {
            margin-top: 30px;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PEMBELIAN</h1>
        <p>Periode: {{ $periode }}</p>
        <p>Tanggal Cetak: {{ date('d-m-Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">Tanggal</th>
                <th width="12%">No. Transaksi</th>
                <th width="12%">No. Faktur</th>
                <th width="20%">Supplier</th>
                <th width="8%">Tempo</th>
                <th width="10%">Jatuh Tempo</th>
                <th width="10%">Tgl. Bayar</th>
                <th width="13%">Total Belanja</th>
                <th width="13%">Status Faktur</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalBelanja = 0;
            @endphp
            @foreach($data as $index => $item)
                @php
                    $totalBelanja += $item['TotalTagihan'];
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ date('d-m-Y', strtotime($item['TanggalTrans'])) }}</td>
                    <td>{{ $item['KodeManual'] }}</td>
                    <td>{{ $item['NoFaktur'] }}</td>
                    <td>{{ $item['NamaUsaha'] }}</td>
                    <td class="text-center">{{ $item['UmurTempo'] }} hari</td>
                    <td class="text-center">{{ date('d-m-Y', strtotime($item['TglJatuhTempo'])) }}</td>
                    <td class="text-center">{{ $item['TglBayar'] ? date('d-m-Y', strtotime($item['TglBayar'])) : '-' }}</td>
                    <td class="text-right">{{ displayNominal($item['TotalTagihan'], '') }}</td>
                    <td class="text-center">{{ $item['StatusFaktur'] }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="8" class="text-center">TOTAL</td>
                <td class="text-right">{{ displayNominal($totalBelanja, '') }}</td>
                <td class="text-right"></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>{{ date('d-m-Y') }}</p>
        <br><br><br>
        <p>(_____________________)</p>
        <p>Mengetahui</p>
    </div>
</body>
</html>
