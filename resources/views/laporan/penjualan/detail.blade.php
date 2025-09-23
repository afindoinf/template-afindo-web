@extends('layouts.app')

@section('title')
    Detail Transaksi Penjualan
@endsection

@push('styles')
    <style>
        .detail-table tbody td {
            padding: 0.375rem 0.5rem;
        }

        .detail-table th:nth-child(2),
        .detail-table td:nth-child(2) {
            min-width: 250px;
        }

        .detail-table th:nth-child(4),
        .detail-table td:nth-child(4) {
            min-width: 150px;
        }

        .detail-card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: 1px solid rgba(0, 0, 0, 0.125);
        }

        .info-label {
            font-weight: 600;
            color: #495057;
        }

        .info-value {
            color: #212529;
        }

        .status-badge {
            font-size: 0.75rem;
        }

        .readonly-input {
            color: var(--bs-heading-color);
            cursor: default;
        }

        .readonly-select {
            color: var(--bs-heading-color);
            cursor: default;
            pointer-events: none;
        }
        
        /* Hide Total + PPN column */
        .detail-table th:nth-child(8),
        .detail-table td:nth-child(8) {
            display: none;
        }
    </style>
@endpush

@section('content')
    <section>
        <div class="row">
            <div class="col-md-12">
                <div class="card detail-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Detail Transaksi Penjualan</h5>
                        <button type="button" class="btn btn-secondary" onclick="history.back()">
                            <i class="bx bx-arrow-back"></i> Kembali
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Tanggal Transaksi</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ isset($data['TanggalTrans']) ? date('d/m/Y', strtotime($data['TanggalTrans'])) : '' }}"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nomor Transaksi</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $data['KodeManual'] ?? '' }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nama Member</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $data['NamaUsaha'] ?? '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nomor Faktur Pajak</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $data['NoFakturPajak'] ?? '' }}" readonly>
                                </div>
                            </div>
                        </div>

                        @if(isset($data['FileFakturPajak']) && $data['FileFakturPajak'])
                        <div class="row">
                            <div class="col-md-6 offset-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">File Faktur Pajak</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control readonly-input"
                                            value="{{ $data['FileFakturPajak'] }}" readonly>
                                        <a href="{{ asset('storage/fakturpajak/' . $data['FileFakturPajak']) }}"
                                            target="_blank" class="btn btn-outline-primary">
                                            <i class="bx bx-cloud-download"></i> Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Item Transaksi -->
                        <div class="form-body mt-4">
                            <div class="row">
                                <div class="col-md-12 mb-2">
                                    <h5 class="mb-1">Item Transaksi</h5>
                                </div>
                                <div class="col-md-12 table-responsive text-nowrap">
                                    <table class="table table-bordered detail-table">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Nama Barang</th>
                                                <th>Kode Batch</th>
                                                <th>Exp</th>
                                                <th>Qty</th>
                                                <th>Harga (@)</th>
                                                <th>Diskon (%)</th>
                                                <th>Total</th>
                                                <th style="display: none;">Total + PPN</th>
                                            </tr>
                                        </thead>
                                        <tbody class="table-border-bottom-0">
                                            @if (isset($itemList) && count($itemList) > 0)
                                                @foreach ($itemList as $i => $item)
                                                <tr>
                                                    <td class="text-center">{{ $i + 1 }}.</td>
                                                    <td>
                                                        <input type="text" class="form-control readonly-input"
                                                            value="{{ $item['NamaBarang'] ?? '' }}" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control readonly-input"
                                                            value="{{ $item['KodeBatch'] ?? '' }}" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control readonly-input"
                                                            value="{{ isset($item['TglExp']) ? date('d/m/Y', strtotime($item['TglExp'])) : '' }}" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control readonly-input"
                                                            value="{{ $item['QtyKredit'] ?? 0 }}" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control readonly-input"
                                                            value="{{ number_format($item['HargaNormal'] ?? 0, 0, '.', '') }}" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control readonly-input"
                                                            value="{{ number_format($item['DiskonProsen'] ?? 0, 0, '.', '') }}" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control readonly-input"
                                                            value="{{ number_format($item['Total'] ?? 0, 0, '.', '') }}" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control readonly-input"
                                                            value="{{ number_format($item['HargaJadi'] ?? 0, 0, '.', '') }}" readonly>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="9" class="text-center">Tidak ada item transaksi</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        @if(isset($data['DiskonGlobalPersen']) && $data['DiskonGlobalPersen'] > 0 || isset($data['DiskonGlobalNominal']) && $data['DiskonGlobalNominal'] > 0)
                        <div class="row mt-4">
                            @if(isset($data['DiskonGlobalPersen']) && $data['DiskonGlobalPersen'] > 0)
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Diskon Global Persentase</label>
                                    <input type="number" class="form-control readonly-input"
                                        value="{{ number_format($data['DiskonGlobalPersen'] ?? 0, 0, '.', '') }}" readonly>
                                </div>
                            </div>
                            @endif
                            @if(isset($data['DiskonGlobalNominal']) && $data['DiskonGlobalNominal'] > 0)
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Diskon Global Nominal</label>
                                    <input type="number" class="form-control readonly-input"
                                        value="{{ number_format($data['DiskonGlobalNominal'] ?? 0, 0, '.', '') }}" readonly>
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Metode Pembayaran</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $data['MetodeBayar'] ?? '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Jenis Bayar</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $data['JenisBayar'] ?? '' }}" readonly>
                                </div>
                            </div>
                        </div>

                        @if(isset($data['DiskonCOD']) && $data['DiskonCOD'] > 0)
                        <div class="row">
                            <div class="col-md-6 offset-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Diskon COD (%)</label>
                                    <input type="number" class="form-control readonly-input"
                                        value="{{ number_format($data['ProsenDiskonCOD'] ?? 0, 0, '.', '') }}" readonly>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">PPN (%)</label>
                                    <input type="number" class="form-control readonly-input"
                                        value="{{ number_format($data['PPNProsen'] ?? 0, 0, '.', '') }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Total Penjualan</label>
                                    <input type="number" class="form-control readonly-input"
                                        value="{{ number_format($data['TotalTagihan'] ?? 0, 0, '.', '') }}" readonly>
                                </div>
                            </div>
                        </div>

                        <!-- Summary Section -->
                        <div class="row mt-4">
                            <div class="col-md-6 offset-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="mb-3">Ringkasan Transaksi</h6>
                                        <table class="table table-borderless table-sm">
                                            @php
                                                $subtotal = 0;
                                                if(isset($itemList)) {
                                                    foreach($itemList as $item) {
                                                        $subtotal += $item['Total'] ?? 0;
                                                    }
                                                }
                                            @endphp
                                            <tr>
                                                <td class="info-label">Subtotal</td>
                                                <td class="text-right info-value">{{ number_format($subtotal, 0, ',', '.') }}</td>
                                            </tr>
                                            @if(isset($data['DiskonGlobalPersen']) && $data['DiskonGlobalPersen'] > 0)
                                            <tr>
                                                <td class="info-label">Diskon Global ({{ $data['DiskonGlobalPersen'] }}%)</td>
                                                <td class="text-right info-value">{{ number_format(($subtotal * $data['DiskonGlobalPersen'] / 100), 0, ',', '.') }}</td>
                                            </tr>
                                            @endif
                                            @if(isset($data['DiskonGlobalNominal']) && $data['DiskonGlobalNominal'] > 0)
                                            <tr>
                                                <td class="info-label">Diskon Global (Nominal)</td>
                                                <td class="text-right info-value">{{ number_format($data['DiskonGlobalNominal'], 0, ',', '.') }}</td>
                                            </tr>
                                            @endif
                                            @if(isset($data['DiskonCOD']) && $data['DiskonCOD'] > 0)
                                            <tr>
                                                <td class="info-label">Diskon COD</td>
                                                <td class="text-right info-value">{{ number_format($data['DiskonCOD'], 0, ',', '.') }}</td>
                                            </tr>
                                            @endif
                                            @if(isset($data['PPNProsen']) && $data['PPNProsen'] > 0)
                                            <tr>
                                                <td class="info-label">PPN ({{ $data['PPNProsen'] }}%)</td>
                                                <td class="text-right info-value">{{ number_format(($data['PPNNominal'] ?? 0), 0, ',', '.') }}</td>
                                            </tr>
                                            @endif
                                            <tr class="table-active">
                                                <th class="info-label">Total Tagihan</th>
                                                <th class="text-right">{{ number_format($data['TotalTagihan'] ?? 0, 0, ',', '.') }}</th>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
