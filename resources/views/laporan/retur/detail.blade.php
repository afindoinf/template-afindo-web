@extends('layouts.app')

@section('title')
    Detail Laporan Retur Jual
@endsection

@push('styles')
    <style>
        #tabel-item tbody td {
            padding: 0.375rem 0.5rem;
        }

        #tabel-item th:nth-child(2),
        #tabel-item td:nth-child(2) {
            min-width: 250px;
        }

        #tabel-item th:nth-child(4),
        #tabel-item td:nth-child(4) {
            min-width: 150px;
        }

        .readonly-input {
            cursor: not-allowed;
        }

        .badge-verified {
            background-color: #28a745;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
        }
        
        #tabel-item th:nth-child(8),
        #tabel-item td:nth-child(8) {
            /* Total + PPN */
            display: none;
        }
    </style>
@endpush

@section('content')
    <section>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Detail Laporan Retur Jual</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Tanggal Transaksi</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ date('d/m/Y', strtotime($data['TanggalTrans'])) }}"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nomor Transaksi</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $data['KodeManual'] }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nama Member</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $data['NamaUsaha'] }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nomor Faktur Pajak</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $data['NoFakturPajak'] }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Tanggal Verifikasi</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $data['TglVerifRetur'] ? date('d/m/Y', strtotime($data['TglVerifRetur'])) : '-' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Alasan Retur</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $data['AlasanRetur'] ?? '-' }}" readonly>
                                </div>
                            </div>
                        </div>

                        <!-- Item Transaksi -->
                        <div class="form-body mt-4">
                            <div class="row">
                                <div class="col-md-12 mb-2">
                                    <h5 class="mb-1">Item Retur</h5>
                                </div>
                                <div class="col-md-12 table-responsive text-nowrap">
                                    <table class="table table-bordered" id="tabel-item">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Nama Barang</th>
                                                <th>Kode Batch</th>
                                                <th>Exp</th>
                                                <th>Qty Retur</th>
                                                <th>Harga (@)</th>
                                                <th>Diskon (%)</th>
                                                <th>Total</th>
                                                <th style="display: none;">Total + PPN</th>
                                            </tr>
                                        </thead>
                                        <tbody class="table-border-bottom-0">
                                            @if (isset($itemList))
                                                @foreach ($itemList as $i => $item)
                                                    <tr>
                                                        <td class="text-center">{{ $i + 1 }}.</td>
                                                        <td>
                                                            <input type="text" class="form-control readonly-input"
                                                                value="{{ $item['KodeBatch'] . ' - ' . $item['NamaBarang'] . ' - ' . $item['IDSatuan'] }}"
                                                                readonly>
                                                        </td>
                                                        <td><input type="text" class="form-control readonly-input"
                                                                value="{{ $item['KodeBatch'] ?? '' }}" readonly></td>
                                                        <td><input type="text" class="form-control readonly-input"
                                                                value="{{ $item['TglExp'] ? \Carbon\Carbon::parse($item['TglExp'])->format('d/m/Y') : '' }}"
                                                                readonly></td>
                                                        <td><input type="number" class="form-control readonly-input"
                                                                value="{{ $item['QtyRetur'] ?? $item['QtyKredit'] }}"
                                                                readonly></td>
                                                        <td><input type="number" class="form-control readonly-input"
                                                                value="{{ $item['HargaNormal'] ?? 0 }}" readonly></td>
                                                        <td><input type="number" class="form-control readonly-input"
                                                                value="{{ $item['DiskonProsen'] ?? 0 }}" readonly>
                                                        </td>
                                                        <td><input type="number" class="form-control readonly-input"
                                                                value="{{ $item['Total'] ?? 0 }}" readonly></td>
                                                        <td><input type="number" class="form-control readonly-input"
                                                                value="{{ $item['HargaJadi'] ?? 0 }}" readonly></td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Metode Pembayaran</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $dataPenjualan['MetodeBayar'] }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Jenis Bayar</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $dataPenjualan['JenisBayar'] }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">PPN (%)</label>
                                    <input type="number" class="form-control readonly-input"
                                        value="{{ $dataPenjualan['PPNProsen'] ?? 0 }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nominal Belanja</label>
                                    <input type="number" class="form-control readonly-input"
                                        value="{{ $dataPenjualan['TotalTagihan'] ?? 0 }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nominal Retur</label>
                                    <input type="number" class="form-control readonly-input"
                                        value="{{ $data['NominalRetur'] ?? 0 }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Tagihan Setelah Retur</label>
                                    <input type="number" class="form-control readonly-input"
                                        value="{{ $data['TagihanSetelahRetur'] ?? 0 }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions right mt-4" style="text-align: right;">
                            <button type="button" class="btn btn-secondary"
                                onclick="history.back()">Kembali</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
