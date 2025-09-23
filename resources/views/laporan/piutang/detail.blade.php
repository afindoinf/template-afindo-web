@extends('layouts.app')

@section('title')
    Detail Laporan Piutang
@endsection

@push('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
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

        .form-control[readonly] {
            opacity: 1;
        }

        .readonly-field {
            cursor: not-allowed;
        }
    </style>
@endpush

@section('content')
    <section>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Detail Laporan Piutang</h5>
                    </div>
                    <div class="card-body">
                        <form class="form" id="form-input">
                            <input type="hidden" name="NoTrans" value="{{ @$data['NoTrans'] }}" />
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Tanggal Transaksi</label>
                                        <input type="text" name="TanggalTrans"
                                            class="form-control readonly-field"
                                            value="{{ date('d/m/Y', strtotime($data['TanggalTrans'])) }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nomor Transaksi</label>
                                        <input type="text" name="KodeManual" class="form-control readonly-field"
                                            value="{{ @$data['KodeManual'] }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nama Customer</label>
                                        <input type="text" name="NamaCustomer" class="form-control readonly-field"
                                            value="{{ @$data['NamaUsaha'] ?? 'Customer tidak ditemukan' }}" readonly>
                                        <input type="hidden" name="IDPerson" value="{{ @$data['IDPerson'] }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nomor Faktur Pajak</label>
                                        <input type="text" name="NoFakturPajak" class="form-control readonly-field"
                                            value="{{ @$data['NoFakturPajak'] }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Umur Tempo Kredit</label>
                                        <input type="number" name="UmurTempo" class="form-control readonly-field"
                                            value="{{ @$data['UmurTempo'] }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Status Piutang</label>
                                        <input type="text" name="StatusFaktur" class="form-control readonly-field"
                                            value="{{ @$data['StatusFaktur'] ?? 'BELUM LUNAS' }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <!-- Item Transaksi -->
                            <div class="form-body mt-4">
                                <div class="row">
                                    <div class="col-md-12 mb-2">
                                        <h5 class="mb-1">Item Transaksi</h5>
                                    </div>
                                    <div class="col-md-12 table-responsive text-nowrap">
                                        <table class="table table-bordered" id="tabel-item">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Nama Barang</th>
                                                    <th>Kode Batch</th>
                                                    <th>Exp</th>
                                                    <th>Qty</th>
                                                    <th>Harga (@)</th>
                                                    <th>Diskon (%)</th>
                                                    <th>Diskon Nominal</th>
                                                    <th>Total</th>
                                                    <th>Total + PPN</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-border-bottom-0">
                                                @if (isset($itemList))
                                                    @foreach ($itemList as $i => $item)
                                                        <tr>
                                                            <td class="text-center">{{ $i + 1 }}.</td>
                                                            <td>
                                                                <input type="text" name="NamaBarang[]"
                                                                    class="form-control readonly-field"
                                                                    value="{{ @$item['NamaBarang'] ?? 'Barang tidak ditemukan' }}"
                                                                    readonly>
                                                                <input type="hidden" name="IDBarang[]"
                                                                    value="{{ $item['IDBarang'] }}">
                                                                <input type="hidden" name="IDSatuan[]"
                                                                    value="{{ $item['IDSatuan'] }}">
                                                                <input type="hidden" name="Konversi[]"
                                                                    value="{{ $item['Konversi'] }}">
                                                                <input type="hidden" name="RowIdentity[]"
                                                                    value="{{ $item['IDBarang'] }}-{{ $item['IDSatuan'] }}">
                                                            </td>
                                                            <td>
                                                                <input type="text" name="KodeBatch[]"
                                                                    class="form-control readonly-field"
                                                                    value="{{ $item['KodeBatch'] }}" readonly>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="TglExp[]"
                                                                    class="form-control readonly-field"
                                                                    value="{{ $item['TglExp'] }}" readonly>
                                                            </td>
                                                            <td>
                                                                <input type="number" name="QtyKredit[]"
                                                                    value="{{ $item['QtyKredit'] }}"
                                                                    class="form-control readonly-field" readonly>
                                                            </td>
                                                            <td>
                                                                <input type="number" name="HargaNormal[]"
                                                                    value="{{ $item['HargaNormal'] }}"
                                                                    class="form-control readonly-field" readonly>
                                                            </td>
                                                            <td>
                                                                <input type="number" name="DiskonProsen[]"
                                                                    value="{{ $item['DiskonProsen'] }}"
                                                                    class="form-control readonly-field" readonly>
                                                            </td>
                                                            <td>
                                                                <input type="number" name="DiskonNominal[]"
                                                                    value="{{ $item['DiskonNominal'] }}"
                                                                    class="form-control readonly-field" readonly>
                                                            </td>
                                                            <td>
                                                                <input type="number" name="Total[]"
                                                                    value="{{ $item['Total'] }}"
                                                                    class="form-control readonly-field" readonly>
                                                            </td>
                                                            <td>
                                                                <input type="number" name="HargaJadi[]"
                                                                    value="{{ $item['HargaJadi'] }}"
                                                                    class="form-control readonly-field" readonly>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="10" class="text-center text-muted">
                                                            Tidak ada item transaksi
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Diskon Global Persentase</label>
                                        <input type="number" name="DiskonGlobalPersen" id="diskon-global-persen"
                                            class="form-control readonly-field"
                                            value="{{ @$data['DiskonGlobalPersen'] ?? 0 }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Diskon Global Nominal</label>
                                        <input type="number" name="DiskonGlobalNominal" id="diskon-global-nominal"
                                            class="form-control readonly-field"
                                            value="{{ @$data['DiskonGlobalNominal'] ?? 0 }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">PPN (%)
                                            <i class="bx bx-info-circle text-secondary" data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                title="Pajak Pertambahan Nilai yang diterapkan pada setiap item"></i>
                                        </label>
                                        <input type="number" name="PPNProsen" id="ppn"
                                            class="form-control readonly-field" value="{{ @$data['PPNProsen'] ?? 0 }}"
                                            readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Total Piutang</label>
                                        <input type="number" name="TotalTagihan" id="total-piutang"
                                            class="form-control readonly-field" value="{{ @$data['TotalTagihan'] ?? 0 }}"
                                            readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions right mt-4" style="text-align: right;">
                                <button type="button" class="btn btn-secondary" onclick="history.back()">
                                    <i class="bx bx-arrow-back"></i> Kembali
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Initialize tooltips
            $('[data-bs-toggle="tooltip"]').each(function() {
                new bootstrap.Tooltip(this);
            });

            // Display PPN information if exists
            const ppnValue = parseFloat($('#ppn').val()) || 0;
            if (ppnValue > 0) {
                $('#ppn').addClass('border-success');
                $('#ppn').after(`<small class="text-success">PPN ${ppnValue}% telah diterapkan</small>`);
            }

            // Display breakdown if PPN exists
            displayPPNBreakdown();
        });

        function displayPPNBreakdown() {
            let subtotalSemua = 0;
            let totalPPNSemua = 0;
            let grandTotal = 0;

            $('#tabel-item tbody tr').each(function() {
                const subtotalItem = parseFloat($(this).find('input[name="Total[]"]').val()) || 0;
                const totalPPNItem = parseFloat($(this).find('input[name="HargaJadi[]"]').val()) || 0;

                subtotalSemua += subtotalItem;
                grandTotal += totalPPNItem;
            });

            totalPPNSemua = grandTotal - subtotalSemua;

            const ppnRate = parseFloat($('#ppn').val()) || 0;
            if (ppnRate > 0 && totalPPNSemua > 0) {
                $('#total-piutang').after(`
                    <div id="ppn-breakdown" class="mt-2">
                        <small class="text-muted">
                            <div>Subtotal: Rp ${subtotalSemua.toLocaleString('id-ID', {minimumFractionDigits: 2})}</div>
                            <div>PPN ${ppnRate}%: Rp ${totalPPNSemua.toLocaleString('id-ID', {minimumFractionDigits: 2})}</div>
                            <div class="font-weight-bold">Total + PPN: Rp ${grandTotal.toLocaleString('id-ID', {minimumFractionDigits: 2})}</div>
                        </small>
                    </div>
                `);
            }
        }

        // Prevent form submission
        $('#form-input').on('submit', function(e) {
            e.preventDefault();
        });
    </script>
@endsection
