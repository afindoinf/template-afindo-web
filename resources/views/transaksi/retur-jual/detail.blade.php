@extends('layouts.app')

@section('title')
    Detail Retur Jual
@endsection

@push('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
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
        #tabel-item td:nth-child(1) input { /* No. */
            min-width: 40px;
        }

        #tabel-item td:nth-child(3) input, /* Kode Batch */
        #tabel-item td:nth-child(4) input { /* Exp */
            min-width: 120px;
        }

        #tabel-item td:nth-child(5) input, /* Qty Retur */
        #tabel-item td:nth-child(7) input { /* Diskon % */
            min-width: 60px;
        }

        #tabel-item td:nth-child(6) input, /* Harga */
        #tabel-item td:nth-child(8) input, /* Total */
        #tabel-item td:nth-child(9) input { /* Total + PPN */
            min-width: 100px;
        }
    </style>
@endpush

@section('content')
    <section>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Detail Retur Jual</h5>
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
                                        <input type="text" name="NoFakturPajak" class="form-control readonly-input"
                                            value="{{ $data['NoFakturPajak'] }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Status Retur</label>
                                        <input type="text" class="form-control readonly-input"
                                            value="{{ $data['StatusTrans'] ?? 'PENDING' }}" readonly>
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
                                                    <th style="display: none;">Stok</th>
                                                    <th>Qty Retur</th>
                                                    <th>Harga (@)</th>
                                                    <th>Diskon (%)</th>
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
                                                                <input type="text" class="form-control readonly-input"
                                                                    value="{{ $item['KodeBatch'] . ' - ' . $item['NamaBarang'] . ' - ' . $item['IDSatuan'] }}"
                                                                    readonly>
                                                            </td>
                                                            <td><input type="text" name="KodeBatch[]"
                                                                    class="form-control readonly-input"
                                                                    value="{{ $item['KodeBatch'] ?? '' }}" readonly></td>
                                                            <td><input type="text" name="TglExp[]"
                                                                    class="form-control readonly-input"
                                                                    value="{{ $item['TglExp'] ? \Carbon\Carbon::parse($item['TglExp'])->format('d/m/Y') : '' }}"
                                                                    readonly></td>
                                                            <td style="display: none;"><span
                                                                    class="stok-tersedia text-info font-weight-bold">{{ $item['StokTersedia'] ?? 0 }}</span>
                                                            </td>
                                                            <td><input type="number" name="QtyRetur[]"
                                                                    class="form-control readonly-input"
                                                                    value="{{ $item['QtyRetur'] ?? $item['QtyKredit'] }}"
                                                                    readonly></td>
                                                            <td><input type="text" name="HargaNormal[]"
                                                                    class="form-control readonly-input harga-display"
                                                                    value="{{ displayNominal($item['HargaNormal'] ?? 0) }}" readonly></td>
                                                            <td><input type="number" name="DiskonProsen[]"
                                                                    class="form-control readonly-input"
                                                                    value="{{ $item['DiskonProsen'] ?? 0 }}" readonly>
                                                            </td>
                                                            <td><input type="text" name="Total[]"
                                                                    class="form-control readonly-input total-display"
                                                                    value="{{ displayNominal($item['Total'] ?? 0) }}" readonly></td>
                                                            <td><input type="text" name="HargaJadi[]"
                                                                    class="form-control readonly-input total-ppn-display"
                                                                    value="{{ displayNominal($item['HargaJadi'] ?? 0) }}" readonly></td>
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

                            @if (isset($dataPenjualan['DiskonCOD']) && $dataPenjualan['DiskonCOD'] > 0)
                                <div class="row">
                                    <div class="col-md-6 offset-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Diskon COD (Nominal)</label>
                                            <input type="text" class="form-control readonly-input"
                                                value="{{ displayNominal($dataPenjualan['DiskonCOD'] ?? 0) }}" readonly>
                                        </div>
                                    </div>
                                </div>
                            @endif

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
                                        <input type="text" class="form-control readonly-input"
                                            value="{{ displayNominal($dataPenjualan['TotalTagihan'] ?? 0) }}" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nominal Retur</label>
                                        <input type="text" class="form-control readonly-input"
                                            value="{{ displayNominal($data['NominalRetur'] ?? 0) }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Tagihan Setelah Retur</label>
                                        <input type="text" class="form-control readonly-input"
                                            value="{{ displayNominal($data['TagihanSetelahRetur'] ?? 0) }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions right mt-4" style="text-align: right;">
                                <button type="button" class="btn btn-secondary"
                                    onclick="history.back()">Kembali</button>

                                @if ($data['IsVerifRetur'] == 0)
                                    <button type="button" class="btn btn-primary" id="btn-proses">
                                        <i class="bx bx-check"></i> Verif Retur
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

            $('#btn-proses').on('click', function() {
                Swal.fire({
                    title: 'Konfirmasi Proses Retur',
                    text: 'Apakah Anda yakin ingin memproses retur ini?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Proses!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ url('verifikasi-retur-jual/proses') }}',
                            type: 'POST',
                            data: {
                                NoTrans: '{{ $data['NoTrans'] }}',
                                _token: '{{ csrf_token() }}'
                            },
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
