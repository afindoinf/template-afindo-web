@extends('layouts.app')

@section('title')
    Detail Pelunasan Piutang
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
            /* Total + PPN */
            min-width: 100px;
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
                        <h5 class="mb-0">Detail Transaksi Penjualan</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Tanggal Transaksi</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ date('d/m/Y', strtotime($data['TanggalTrans'])) }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nomor Transaksi</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ @$data['KodeManual'] }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nama Customer</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $data['NamaUsaha'] }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nama PIC</label>
                                    <input type="text" class="form-control readonly-input" value="{{ $data['NamaPIC'] }}"
                                        readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nomor Faktur Pajak</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $data['NoFakturPajak'] }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">File Faktur Pajak</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control readonly-input"
                                            value="{{ $data['FileFakturPajak'] }}" readonly>
                                        <a href="{{ asset('storage/fakturpajak/' . $data['FileFakturPajak']) }}"
                                            target="_blank" class="btn btn-outline-primary" title="Download file">
                                            <i class="bx bx-cloud-download"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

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
                                                        <td>{{ $item['NamaBarang'] }}
                                                        </td>
                                                        <td class="text-center">{{ $item['IDSatuan'] ?? '' }}</td>
                                                        <td class="text-center">{{ $item['KodeBatch'] ?? '' }}</td>
                                                        <td class="text-center">
                                                            {{ $item['TglExp'] ? \Carbon\Carbon::parse($item['TglExp'])->format('d/m/Y') : '' }}
                                                        </td>
                                                        <td class="text-right">{{ $item['QtyKredit'] ?? 1 }}</td>
                                                        <td class="text-right harga-display">{{ displayNominal($item['HargaNormal'] ?? 0) }}</td>
                                                        <td class="text-right">{{ $item['DiskonProsen'] ?? 0 }}</td>
                                                        <td class="text-right total-display">{{ displayNominal($item['Total'] ?? 0) }}</td>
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
                                    <label class="form-label">Metode Pembayaran</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $data['MetodeBayar'] ?? '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                @if ($data['MetodeBayar'] == 'COD')
                                    <div class="form-group mb-3">
                                        <label class="form-label">Diskon COD (%)</label>
                                        <input type="number" class="form-control readonly-input"
                                            value="{{ $data['ProsenDiskonCOD'] ?? 0 }}" readonly>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">PPN (%)</label>
                                    <input type="number" class="form-control readonly-input"
                                        value="{{ $data['PPNProsen'] ?? 0 }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Total Penjualan</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ displayNominal($data['TotalTagihan'] ?? 0) }}" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Detail Pembayaran Piutang</h5>
                    </div>
                    <div class="card-body">
                        <form class="form" id="form-input">
                            <input type="hidden" name="NoTrans" value="{{ @$data['NoTrans'] }}" />
                            <div class="row">
                                @if ($data['MetodeBayar'] == 'COD')
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Tanggal Penagihan</label>
                                            <input type="text" class="form-control readonly-input"
                                                value="{{ date('d/m/Y', strtotime($dataPiutang['TglPenagihan'])) }}"
                                                readonly>
                                        </div>
                                    </div>
                                @else
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Tanggal Pembayaran</label>
                                            <input type="text" class="form-control readonly-input"
                                                value="{{ date('d/m/Y', strtotime($dataPiutang['TanggalTrans'])) }}"
                                                readonly>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nomor Pembayaran</label>
                                        <input type="text" class="form-control readonly-input"
                                            value="{{ @$dataPiutang['KodeManual'] }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Metode Pembayaran</label>
                                        <input type="text" class="form-control readonly-input"
                                            value="{{ $data['MetodeBayar'] }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Jenis Bayar</label>
                                        <input type="text" class="form-control readonly-input"
                                            value="{{ $dataPiutang['JenisBayar'] }}" readonly>
                                    </div>
                                </div>
                            </div>

                            @if ($dataPiutang['JenisBayar'] == 'TRANSFER')
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Bank</label>
                                            <input type="text" class="form-control readonly-input"
                                                value="{{ $dataPiutang['NamaBank'] ?? '-' }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Rekening</label>
                                            <input type="text" class="form-control readonly-input"
                                                value="{{ $dataPiutang['NoRekBank'] ?? '-' }}" readonly>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if (isset($dataPiutang['BuktiBayar']) && $dataPiutang['BuktiBayar'])
                                <div class="row">
                                    <div class="col-md-6 offset-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Bukti Pembayaran</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control readonly-input"
                                                    value="{{ $dataPiutang['BuktiBayar'] }}" readonly>
                                                <a href="{{ asset('storage/buktibayar/' . $dataPiutang['BuktiBayar']) }}"
                                                    target="_blank" class="btn btn-outline-primary"
                                                    title="Download file">
                                                    <i class="bx bx-cloud-download"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="form-actions right mt-4" style="text-align: right;">
                                <button type="button" class="btn btn-secondary"
                                    onclick="history.back()">Kembali</button>

                                @if ($data['IsBayar'] != 1)
                                    <button type="button" class="btn btn-primary" id="btnVerifikasi">
                                        <i class="bx bx-check-circle"></i> Verifikasi Pembayaran
                                    </button>
                                @endif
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

            // Handle verification confirmation
            $('#btnVerifikasi').on('click', function() {
                const button = $(this);
                const originalText = button.html();

                Swal.fire({
                    title: 'Konfirmasi Verifikasi',
                    text: 'Apakah Anda yakin ingin memverifikasi pembayaran piutang ini?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Verifikasi!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        button.prop('disabled', true).html(
                            '<i class="bx bx-loader-alt bx-spin"></i> Memproses...');

                        var formData = {
                            NoTrans: $('input[name="NoTrans"]').val(),
                            _token: $('meta[name="csrf-token"]').attr('content')
                        };

                        $.ajax({
                            url: '{{ url('pelunasan-piutang/verifikasi') }}',
                            type: 'POST',
                            data: formData,
                            success: function(response) {
                                if (response.status) {
                                    Swal.fire({
                                        title: 'Berhasil!',
                                        text: response.message,
                                        icon: 'success'
                                    }).then(() => {
                                        window.location.href =
                                            '{{ url('pelunasan-piutang') }}';
                                    });
                                } else {
                                    Swal.fire({
                                        title: 'Gagal!',
                                        text: response.message,
                                        icon: 'error'
                                    });
                                    button.prop('disabled', false).html(originalText);
                                }
                            },
                            error: function(xhr) {
                                let errorMessage = 'Terjadi kesalahan sistem';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMessage = xhr.responseJSON.message;
                                }

                                Swal.fire({
                                    title: 'Error!',
                                    text: errorMessage,
                                    icon: 'error'
                                });
                                button.prop('disabled', false).html(originalText);
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
