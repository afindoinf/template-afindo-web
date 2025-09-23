<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Cetak Surat Pesanan' }}</title>
    <style>
        @page {
            margin: 40px;
            size: A4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #000;
            padding: 40px;
        }

        .document-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 25px;
            text-decoration: underline;
        }

        .info-table {
            width: 100%;
            margin-bottom: 15px;
        }

        .info-table td {
            padding: 2px 0;
            vertical-align: top;
        }

        .info-table .label {
            width: 120px;
            font-weight: normal;
        }

        .info-table .colon {
            width: 15px;
            text-align: center;
        }

        .info-table .value {
            font-weight: normal;
        }

        .supplier-section {
            margin-bottom: 20px;
        }

        .supplier-title {
            margin-bottom: 8px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            border: 1px solid #000;
        }

        .items-table th {
            padding: 8px 5px;
            text-align: center;
            font-weight: bold;
            border: 1px solid #000;
            font-size: 11px;
        }

        .items-table td {
            padding: 8px 5px;
            border: 1px solid #000;
            vertical-align: top;
            font-size: 11px;
        }

        .items-table td.text-left {
            text-align: left;
        }

        .items-table td.text-center {
            text-align: center;
        }

        .usage-section {
            margin-bottom: 15px;
        }

        .usage-title {
            margin-bottom: 8px;
        }

        .facility-table {
            width: 100%;
            margin-bottom: 40px;
        }

        .facility-table td {
            padding: 2px 0;
            vertical-align: top;
        }

        .facility-table .label {
            width: 120px;
        }

        .facility-table .colon {
            width: 15px;
            text-align: center;
        }

        .location-date {
            text-align: right;
            margin-top: 30px;
        }

        .page-break {
            page-break-before: always;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>
    @foreach ($transactions as $index => $transaction)
        @if ($index > 0)
            <div class="page-break"></div>
        @endif

        <div class="document-title">SURAT PESANAN</div>

        <table class="info-table">
            <tr>
                <td class="label">Nomor Faktur</td>
                <td class="colon">:</td>
                <td class="value">{{ $transaction['KodeManual'] }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Faktur</td>
                <td class="colon">:</td>
                <td class="value">{{ date('d F Y', strtotime($transaction['TanggalTrans'])) }}</td>
            </tr>
        </table>

        <div class="supplier-section">
            <div class="supplier-title">Mengajukan pesanan kepada:</div>

            <table class="info-table">
                <tr>
                    <td class="label">Nama Distributor</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $transaction['NAMA_PERUSAHAAN'] ?? 'PT. Teknologi Medika Pratama Surabaya' }}
                    </td>
                </tr>
                <tr>
                    <td class="label">Alamat</td>
                    <td class="colon">:</td>
                    <td class="value">
                        {{ $transaction['ALAMAT_PERUSAHAAN'] ?? 'Jl. Rungkut Industri III Nomor 12 SIER, Kota Surabaya, Jawa Timur' }}
                    </td>
                </tr>
                <tr>
                    <td class="label">Nomor Telepon</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $transaction['TELP_PERUSAHAAN'] ?? '0215095992' }}</td>
                </tr>
            </table>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 35%;">Nama Produk</th>
                    <th style="width: 10%;">Satuan</th>
                    <th style="width: 8%;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaction['items'] as $itemIndex => $item)
                    <tr>
                        <td class="text-center">{{ $itemIndex + 1 }}</td>
                        <td class="text-left">{{ $item['NamaBarang'] }}</td>
                        <td class="text-center">{{ $item['IDSatuan'] ?? '' }}</td>
                        <td class="text-center">{{ number_format($item['QtyKredit'], 0) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="usage-section">
            <div class="usage-title">Produk tersebut akan dipergunakan untuk:</div>

            <table class="facility-table">
                <tr>
                    <td class="label">Nama Sarana</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $transaction['NamaUsaha'] ?? 'Apotek Merdeka Sumerta Denpasar Timur' }}</td>
                </tr>
                <tr>
                    <td class="label">Alamat Sarana</td>
                    <td class="colon">:</td>
                    <td class="value">
                        {{ $transaction['Alamat'] ?? 'Jl. Kembang Matahari I No. 115,Desa/Kelurahan Sumerta,Kecamatan Denpasar Timur,Kota Denpasar,Bali,80235' }}
                    </td>
                </tr>
                <tr>
                    <td class="label">No Izin Sarana</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $transaction['SIA'] ?? '02140101104970001' }}</td>
                </tr>
            </table>
        </div>

        <div class="location-date">
            {{ $transaction['KotaApotek'] ?? 'Kota Denpasar' }},
            {{ date('Y', strtotime($transaction['TanggalTrans'])) }}
            <div style="height: 60px; margin: 15px 0;"></div>
            <div style="margin-top: 5px;">.....................................................</div>
            <div style="text-align: right;">
                <div style="display: inline-block; text-align: left;">
                    <div style="margin-bottom: 3px;">
                        <span style="display: inline-block; width: 60px;">Nama</span>
                        <span style="display: inline-block; width: 15px; text-align: center;">:</span>
                        <span>{{ $transaction['NamaPIC'] ?? 'PT. Teknologi Medika Pratama Surabaya' }}</span>
                    </div>
                    <div>
                        <span style="display: inline-block; width: 60px;">SIPA</span>
                        <span style="display: inline-block; width: 15px; text-align: center;">:</span>
                        <span>{{ $transaction['SIPA'] ?? '' }}</span>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</body>

</html>
