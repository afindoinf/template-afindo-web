<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faktur Penjualan</title>
    <style>
        @page {
            size: A5 portrait;
            margin: 10mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 9px;
            line-height: 1.2;
            color: #000;
            padding: 15px;
        }

        .header {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }

        .logo-section {
            display: table-cell;
            width: 60px;
            vertical-align: top;
        }

        .logo {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .company-info {
            display: table-cell;
            padding-left: 10px;
            vertical-align: top;
        }

        .company-name {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 2px;
        }

        .company-address {
            font-size: 8px;
            line-height: 1.3;
        }

        .date-section {
            display: table-cell;
            text-align: right;
            vertical-align: top;
            width: 120px;
            font-size: 8px;
        }

        .invoice-details {
            margin-bottom: 15px;
            border: 1px solid #333;
            padding: 10px;
        }

        .detail-row {
            display: table;
            width: 100%;
            margin-bottom: 2px;
        }

        .detail-row.title {
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 15px;
            text-align: center;
        }

        .detail-left {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .detail-right {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-left: 20px;
        }

        .detail-item {
            display: flex;
            margin-bottom: 1px;
        }

        .detail-label {
            width: 80px;
            flex-shrink: 0;
        }

        .detail-colon {
            width: 15px;
            flex-shrink: 0;
            text-align: center;
        }

        .detail-value {
            flex-grow: 1;
        }

        .customer-section {
            background-color: #f0f0f0;
            padding: 5px;
            margin-bottom: 10px;
            border: 1px solid #000;
        }

        .customer-row {
            display: flex;
            margin-bottom: 1px;
        }

        .customer-label {
            width: 100px;
            flex-shrink: 0;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 8px;
        }

        .items-table th,
        .items-table td {
            border: 1px solid #000;
            padding: 3px;
            text-align: center;
        }

        .items-table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        .items-table .text-left {
            text-align: left;
        }

        .items-table .text-right {
            text-align: right;
        }

        .bottom-section {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .left-info {
            display: table-cell;
            width: 70%;
            vertical-align: top;
            border: 1px solid #000;
            border-right: none;
        }

        .summary-section {
            display: table-cell;
            width: 30%;
            vertical-align: top;
            border: 1px solid #000;
            padding: 10px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
            font-size: 8px;
        }

        .summary-row.total {
            font-weight: bold;
            border-top: 1px solid #000;
            padding-top: 2px;
        }

        .payment-info {
            font-size: 8px;
            margin-bottom: 0;
            text-align: center;
            border-bottom: 1px solid #000;
            padding: 10px;
        }

        .bank-info {
            font-weight: bold;
            margin-bottom: 0;
            text-align: center;
            padding: 10px;
        }

        .signatures {
            display: table;
            width: 100%;
            margin-top: 30px;
        }

        .signature-left,
        .signature-right {
            display: table-cell;
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        .signature-space {
            height: 50px;
            margin: 10px 20px;
        }

        .page-break {
            page-break-after: always;
        }

        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }

        .invoice-details {
            margin-bottom: 15px;
            border: 1px solid #333;
            padding: 10px;
        }

        .detail-row.title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 15px;
            text-align: center;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }

        .invoice-table td {
            padding: 2px 0;
            vertical-align: top;
        }

        .invoice-table .label-col {
            width: 12%;
            padding-right: 5px;
        }

        .invoice-table .colon-col {
            width: 2%;
            text-align: center;
        }

        .invoice-table .value-col {
            width: 23%;
            padding-right: 20px;
        }

        .text-hidden {
            color: #fff;
        }
    </style>
</head>

<body>
    @foreach ($transactions as $index => $transaction)
        <div class="invoice-container">
            <!-- Header -->
            <div class="header">
                <div class="logo-section">
                    <div class="logo">
                        <img src="{{ public_path('assets/img/logo/logo-mini.png') }}" alt="Logo">
                    </div>
                </div>
                <div class="company-info">
                    <div class="company-name {{ empty($transaction->NAMA_PERUSAHAAN) || $transaction->NAMA_PERUSAHAAN == '-' ? 'text-hidden' : '' }}">
                        {{ $transaction->NAMA_PERUSAHAAN ?? '-' }}
                    </div>
                    <div class="company-address">
                        <span class="{{ empty($transaction->ALAMAT_PERUSAHAAN) || $transaction->ALAMAT_PERUSAHAAN == '-' ? 'text-hidden' : '' }}">
                            {{ $transaction->ALAMAT_PERUSAHAAN ?? '-' }}
                        </span><br>
                        <span class="{{ empty($transaction->NO_NPWP_PERUSAHAAN) || $transaction->NO_NPWP_PERUSAHAAN == '-' ? 'text-hidden' : '' }}">
                            {{ $transaction->NO_NPWP_PERUSAHAAN ? 'N P W P : ' . $transaction->NO_NPWP_PERUSAHAAN : '-' }}
                        </span><br>
                        <span class="{{ empty($transaction->NO_IZIN_PBF_PERUSAHAAN) || $transaction->NO_IZIN_PBF_PERUSAHAAN == '-' ? 'text-hidden' : '' }}">
                            {{ $transaction->NO_IZIN_PBF_PERUSAHAAN ? 'IZIN PBF : ' . $transaction->NO_IZIN_PBF_PERUSAHAAN : '-' }}
                        </span>
                    </div>
                </div>
                <div class="date-section">
                    Tgl Cetak: {{ date('d/m/Y H:i') }}
                </div>
            </div>

            <!-- Invoice Details -->
            <div class="invoice-details">
                <div class="detail-row title">FAKTUR PENJUALAN</div>

                <table class="invoice-table">
                    <tr>
                        <td class="label-col">No. Faktur</td>
                        <td class="colon-col">:</td>
                        <td class="value-col">{{ $transaction->NoTrans ?? '-' }}</td>
                        <td class="label-col">Kode Pelanggan</td>
                        <td class="colon-col">:</td>
                        <td class="value-col">{{ $transaction->IDPerson ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label-col">Tanggal Faktur</td>
                        <td class="colon-col">:</td>
                        <td class="value-col">{{ date('d M Y', strtotime($transaction->TanggalTrans ?? now())) }}</td>
                        <td class="label-col">Nama Pelanggan</td>
                        <td class="colon-col">:</td>
                        <td class="value-col">{{ $transaction->NamaUsaha ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label-col">Tgl. Jatuh Tempo</td>
                        <td class="colon-col">:</td>
                        <td class="value-col">{{ date('d M Y', strtotime($transaction->TglJatuhTempo ?? now())) }}</td>
                        <td class="label-col">Alamat</td>
                        <td class="colon-col">:</td>
                        <td class="value-col">{{ $transaction->Alamat ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label-col">TOP</td>
                        <td class="colon-col">:</td>
                        <td class="value-col">{{ $transaction->UmurTempo ?? '30' }}</td>
                        <td class="label-col">NPWP</td>
                        <td class="colon-col">:</td>
                        <td class="value-col">{{ $transaction->NPWP ?? '-' }}</td>
                    </tr>
                </table>
            </div>

            <!-- Items Table -->
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width: 5%">No</th>
                        <th style="width: 35%">Nama Barang</th>
                        <th style="width: 10%">Batch No</th>
                        <th style="width: 8%">ED</th>
                        <th style="width: 8%">QTY</th>
                        {{-- <th style="width: 6%">Unit</th> --}}
                        <th style="width: 10%">Harga/<br>Unit</th>
                        <th style="width: 10%">Jumlah/<br>Rp</th>
                        <th style="width: 8%">Discount %</th>
                        <th style="width: 10%">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @if (isset($transaction['items']) && count($transaction['items']) > 0)
                        @foreach ($transaction['items'] as $itemIndex => $item)
                            <tr>
                                <td>{{ $itemIndex + 1 }}</td>
                                <td class="text-left">{{ $item->NamaBarang ?? '-' }}</td>
                                <td>{{ $item->KodeBatch ?? '-' }}</td>
                                <td>{{ $item->TglExp ? date('d/m/y', strtotime($item->TglExp)) : '-' }}</td>
                                <td class="text-right">{{ displayNominal($item->QtyKredit ?? 0, '') }}</td>
                                {{-- <td>{{ $item->NamaSatuan ?? '-' }}</td> --}}
                                <td class="text-right">{{ displayNominal($item->HargaNormal ?? 0, '') }}</td>
                                <td class="text-right">{{ displayNominal($item->HargaJadi ?? 0, '') }}</td>
                                <td class="text-right">{{ number_format($item->DiskonProsen ?? 0, 2) }}</td>
                                <td class="text-right">{{ displayNominal($item->Total ?? 0, '') }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="9" class="text-center">Tidak ada item</td>
                        </tr>
                    @endif
                </tbody>
            </table>

            <!-- Bottom Section with Left Info and Summary -->
            <div class="bottom-section">
                <div class="left-info">
                    <!-- Payment Info -->
                    <div class="payment-info">
                        Terbilang : {{ terbilangRupiah(displayNominal($transaction->TotalTagihan ?? 0, '')) }}
                    </div>

                    <!-- Bank Info -->
                    <div class="bank-info">
                        @if ($transaction->JenisBayar == 'TRANSFER')
                            <strong>Transfer Ke Rekening :</strong><br>
                            <strong>Bank {{ $transaction->NamaBank }} - {{ $transaction->NoRekBank }} A/N
                                {{ $transaction->AtasNamaBank }}</strong>
                        @else
                            <strong>TUNAI</strong>
                        @endif
                    </div>
                </div>

                <!-- Summary Section -->
                <div class="summary-section">
                    <div class="summary-row">
                        <span>Jumlah Nilai Jual</span>
                        <span>:</span>
                        <span>{{ displayNominal($transaction->TotalHarga ?? 0, '') }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Potongan Harga</span>
                        <span>:</span>
                        <span>{{ displayNominal($transaction->TotalHarga - $transaction->TotalSetelahDiskon ?? 0, '') }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Jumlah Nilai Bersih</span>
                        <span>:</span>
                        <span>{{ displayNominal($transaction->TotalSetelahDiskon ?? 0, '') }}</span>
                    </div>
                    <div class="summary-row">
                        <span>PPN {{ $transaction->PPNProsen }}%</span>
                        <span>:</span>
                        <span>{{ displayNominal($transaction->PPNNominal ?? 0, '') }}</span>
                    </div>
                    <div class="summary-row total">
                        <span>Jumlah Harus DiBayar</span>
                        <span>:</span>
                        <span>{{ displayNominal($transaction->TotalTagihan ?? 0, '') }}</span>
                    </div>
                </div>
            </div>

            <!-- Signatures -->
            <div class="signatures">
                <div class="signature-left">
                    <div>Tanda Terima</div>
                    <div class="signature-space"></div>
                    <div>(.....................................................)</div>
                    <div>Tanggal :</div>
                </div>
                <div class="signature-right">
                    <div>Penanggung Jawab</div>
                    <div class="signature-space"></div>
                    <div>(.....................................................)</div>
                    <div>Tanggal :</div>
                </div>
            </div>
        </div>

        @if ($index < count($transactions) - 1)
            <div class="page-break"></div>
        @endif
    @endforeach
</body>

</html>
