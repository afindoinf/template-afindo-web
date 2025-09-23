<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Stok Barang</title>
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
            padding: 6px;
            text-align: left;
            font-size: 11px;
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
        .stok-minus {
            color: red;
            font-weight: bold;
        }
        .stok-warning {
            color: orange;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN STOK BARANG</h2>
        @if($produkTipeFilter)
            <p>Tipe Produk: {{ $produkTipeFilter }}</p>
        @endif
        @if($cariFilter)
            <p>Pencarian: {{ $cariFilter }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="10%">Kode Barang</th>
                <th width="20%">Nama Barang</th>
                <th width="12%">Tipe Produk</th>
                <th width="10%">Brand</th>
                <th width="6%">UOM</th>
                <th width="10%">Kode Batch</th>
                <th width="8%">Tgl Expired</th>
                <th width="6%">Stok</th>
                <th width="7%">Harga Beli</th>
                <th width="7%">Harga Jual</th>
            </tr>
        </thead>
        <tbody>
            @php
                $no = 1;
                $totalItems = 0;
            @endphp
            @foreach($data as $row)
                @php
                    $totalItems++;
                    $stokClass = '';
                    if($row->Stok < 0) {
                        $stokClass = 'stok-minus';
                    } elseif($row->Stok <= 10) {
                        $stokClass = 'stok-warning';
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $no++ }}</td>
                    <td class="text-center">{{ $row->KodeBarang ?? '-' }}</td>
                    <td>{{ $row->NamaBarang }}</td>
                    <td>{{ $row->NamaProdukTipe ?? '-' }}</td>
                    <td>{{ $row->Brand ?? '-' }}</td>
                    <td class="text-center">{{ $row->UOM ?? '-' }}</td>
                    <td class="text-center">{{ $row->KodeBatch ?? '-' }}</td>
                    <td class="text-center">{{ $row->TglExp ? date('d/m/Y', strtotime($row->TglExp)) : '-' }}</td>
                    <td class="text-center {{ $stokClass }}">{{ number_format($row->Stok, 0, ',', '.') }}</td>
                    <td class="text-right">{{ $row->HargaBeli ? number_format($row->HargaBeli, 0, ',', '.') : '-' }}</td>
                    <td class="text-right">{{ $row->HargaJual ? number_format($row->HargaJual, 0, ',', '.') : '-' }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="11" class="text-center"><strong>TOTAL ITEM: {{ number_format($totalItems, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ date('d-m-Y H:i:s') }}</p>
    </div>
</body>
</html>
