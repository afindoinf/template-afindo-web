@extends('layouts.app')

@section('title')
    Detail Pengiriman Pesanan
@endsection

@push('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <style>
        .readonly-input {
            border: var(--bs-border-width) solid #546990;
            background-color: #36445d !important;
            color: #dce0e4 !important;
            cursor: not-allowed;
            border-color: #6c757d !important;
            opacity: 0.8;
        }

        .readonly-input:focus {
            background-color: #36445d !important;
            border-color: #6c757d !important;
            box-shadow: none !important;
            outline: none !important;
        }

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

        #tabel-item .select2-container,
        #tabel-item .flatpickr-exp {
            width: 100% !important;
        }

        .readonly-input {
            cursor: not-allowed;
        }

        /* Membuat width td mengikuti width input */
        #tabel-item td {
            width: 1%;
            white-space: nowrap;
        }

        #tabel-item td input[type="text"],
        #tabel-item td input[type="number"] {
            min-width: 80px;
            width: auto;
        }

        /* Kolom khusus dengan width yang lebih spesifik */
        #tabel-item td:nth-child(3) input,
        /* Kode Batch */
        #tabel-item td:nth-child(4) input {
            /* Exp */
            min-width: 120px;
        }

        #tabel-item td:nth-child(6) input,
        /* Qty */
        #tabel-item td:nth-child(8) input {
            /* Diskon % */
            min-width: 60px;
        }

        #tabel-item td:nth-child(7) input,
        /* Harga */
        #tabel-item td:nth-child(9) input,
        /* Total */
        #tabel-item td:nth-child(10) input {
            min-width: 100px;
        }

        /* Total + PPN - Hide column */
        #tabel-detail th:nth-child(10),
        #tabel-detail td:nth-child(10) {
            display: none;
        }

        .text-right {
            text-align: right !important;
        }
    </style>
@endpush

@section('content')
    <section>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Detail Pengiriman Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <form class="form" id="form-detail">
                            @csrf
                            <input type="hidden" name="NoTrans" value="{{ $data['NoTrans'] }}" />

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Tanggal Transaksi</label>
                                        <input type="text" name="TanggalTrans" id="tanggal-transaksi"
                                            class="form-control readonly-input"
                                            value="{{ date('d/m/Y', strtotime($data['TanggalTrans'])) }}"
                                            placeholder="dd/mm/yyyy" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nomor Transaksi</label>
                                        <input type="text" name="KodeManual" class="form-control readonly-input"
                                            value="{{ $data['KodeManual'] }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nama Member</label>
                                        <input type="text" name="NamaUsaha" class="form-control readonly-input"
                                            value="{{ $data['NamaUsaha'] }}" readonly>
                                        <input type="hidden" name="IDPerson" value="{{ $data['IDPerson'] }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nomor Faktur Pajak</label>
                                        <input type="text" name="NoFakturPajak" class="form-control"
                                            value="{{ $data['NoFakturPajak'] }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Status Pesanan</label>
                                        <input type="text" class="form-control readonly-input"
                                            value="{{ $data['StatusTrans'] ?? 'DISIAPKAN' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Upload Faktur Pajak</label>
                                        <div class="input-group">
                                            <input type="file" name="FileFakturPajak" class="form-control"
                                                accept=".pdf,.jpg,.jpeg,.png">
                                            @if (isset($data['FileFakturPajak']) && $data['FileFakturPajak'])
                                                <a href="{{ asset('storage/fakturpajak/' . $data['FileFakturPajak']) }}"
                                                    target="_blank" class="btn btn-outline-primary"
                                                    title="Download file saat ini">
                                                    <i class="bx bx-cloud-download"></i>
                                                </a>
                                            @endif
                                        </div>
                                        @if (isset($data['FileFakturPajak']) && $data['FileFakturPajak'])
                                            <small class="text-muted">File saat ini: {{ $data['FileFakturPajak'] }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Item Transaksi -->
                            <div class="form-body mt-4">
                                <div class="row">
                                    <div class="col-md-12 mb-2">
                                        <h5 class="mb-1">Item
                                            @php
                                                $statusSteps = getOrderStatusSteps();
                                                $currentIndex = array_search($data['StatusTrans'], $statusSteps);
                                                $nextStatus =
                                                    $currentIndex !== false && $currentIndex < count($statusSteps) - 1
                                                        ? $statusSteps[$currentIndex + 1]
                                                        : $data['StatusTrans'];
                                                echo ucwords(strtolower($nextStatus));
                                            @endphp
                                        </h5>
                                    </div>
                                    <div class="col-md-12 table-responsive text-nowrap">
                                        <table class="table table-bordered" id="tabel-detail">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Nama Barang</th>
                                                    <th>Satuan</th>
                                                    <th>Kode Batch</th>
                                                    <th>Exp</th>
                                                    <th>Qty</th>
                                                    <th>Harga (@)</th>
                                                    <th>Diskon (%)</th>
                                                    <th>Total</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-border-bottom-0">
                                                @if (isset($itemList))
                                                    @foreach ($itemList as $i => $item)
                                                        <tr>
                                                            <td class="text-center">{{ $i + 1 }}.</td>
                                                            <td>{{ $item['NamaBarang'] }}</td>
                                                            <td class="text-center">{{ $item['IDSatuan'] }}</td>
                                                            <td class="text-center">{{ $item['KodeBatch'] ?? '' }}
                                                            </td>
                                                            <td class="text-center">
                                                                {{ $item['TglExp'] ? \Carbon\Carbon::parse($item['TglExp'])->format('d/m/Y') : '' }}
                                                            </td>
                                                            <td class="text-right">{{ $item['QtyKredit'] ?? 0 }}</td>
                                                            <td class="text-right harga-display">{{ displayNominal($item['HargaNormal'] ?? 0) }}
                                                            </td>
                                                            <td class="text-right">{{ $item['DiskonProsen'] ?? 0 }}
                                                            </td>
                                                            <td class="text-right total-display">{{ displayNominal($item['Total'] ?? 0) }}</td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>


                            @if ($data['MetodeBayar'] == 'COD')
                                <div class="row mt-4">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Diskon COD (%)</label>
                                            <input type="number" name="ProsenDiskonCOD" class="form-control readonly-input"
                                                value="{{ $data['ProsenDiskonCOD'] ?? 0 }}" step="0.01" min="0"
                                                max="100" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Nominal Diskon COD</label>
                                            <input type="text" name="DiskonCOD" class="form-control readonly-input"
                                                value="{{ displayNominal($data['DiskonCOD'] ?? 0) }}" readonly required>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <div class="row {{ $data['MetodeBayar'] != 'COD' ? 'mt-4' : '' }}">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">PPN (%)
                                            <i class="bx bx-info-circle text-secondary" data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                title="Pajak Pertambahan Nilai yang akan diterapkan pada setiap item. Contoh: 11 untuk PPN 11%"></i>
                                        </label>
                                        <input type="number" name="PPNProsen" id="ppn"
                                            class="form-control readonly-input" value="{{ $data['PPNProsen'] ?? 0 }}"
                                            step="0.01" min="0" max="100"
                                            placeholder="Masukkan persentase PPN (0-100)" data-bs-toggle="tooltip"
                                            data-bs-placement="bottom"
                                            title="PPN akan dihitung otomatis untuk setiap item" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Total Penjualan</label>
                                        <input type="text" name="TotalTagihan" id="total-belanja"
                                            class="form-control readonly-input" value="{{ displayNominal($data['TotalTagihan'] ?? 0) }}"
                                            readonly required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions right mt-4" style="text-align: right;">
                                <button type="button" class="btn btn-secondary"
                                    onclick="history.back()">Kembali</button>

                                <button type="button" class="btn btn-primary" id="btn-update-faktur">
                                    <i class="bx bx-save"></i> Update Faktur Pajak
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
    <script src="{{ asset('assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: 'Pilih Opsi',
                allowClear: false
            });

            $('#btn-update-faktur').on('click', function() {
                Swal.fire({
                    title: 'Konfirmasi Update',
                    text: 'Apakah Anda yakin ingin mengupdate faktur pajak?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Update!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        var formData = new FormData($('#form-detail')[0]);
                        formData.append('NoTrans', '{{ $data['NoTrans'] }}');
                        formData.append('_token', '{{ csrf_token() }}');

                        $.ajax({
                            url: '{{ url('pengiriman-pesanan/faktur-pajak') }}',
                            type: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        title: 'Berhasil!',
                                        text: response.message,
                                        icon: 'success'
                                    }).then(() => {
                                        window.location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        title: 'Gagal!',
                                        text: response.message,
                                        icon: 'error'
                                    });
                                }
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    title: 'Error!',
                                    text: 'Terjadi kesalahan sistem',
                                    icon: 'error'
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
