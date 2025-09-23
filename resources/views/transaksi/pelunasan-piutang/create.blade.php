@extends('layouts.app')

@section('title')
    Detail Pelunasan Piutang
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
        #tabel-item td:nth-child(9) input {
            /* Total */
            min-width: 100px;
        }

        #tabel-item td:nth-child(10) {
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
                        <h5 class="mb-0">Detail Transaksi Penjualan</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Tanggal Transaksi</label>
                                    <input type="text" class="form-control readonly-field"
                                        value="{{ date('d/m/Y', strtotime($data['TanggalTrans'])) }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nomor Transaksi</label>
                                    <input type="text" class="form-control readonly-field"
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
                                                <th>Kode Batch</th>
                                                <th>Exp</th>
                                                <th style="display: none;">Stok</th>
                                                <th>Qty</th>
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
                                                        <td style="display: none;"><span
                                                                class="stok-tersedia text-info font-weight-bold">{{ $item['StokTersedia'] ?? 0 }}</span>
                                                        </td>
                                                        <td><input type="number" class="form-control readonly-input"
                                                                value="{{ $item['QtyKredit'] ?? 1 }}" readonly></td>
                                                        <td>
                                                            <input type="text"
                                                                class="form-control harga-display readonly-input" readonly>
                                                            <input type="hidden" class="harga-input"
                                                                value="{{ $item['HargaNormal'] ?? 0 }}">
                                                        </td>
                                                        <td><input type="number" class="form-control readonly-input"
                                                                value="{{ $item['DiskonProsen'] ?? 0 }}" readonly>
                                                        </td>
                                                        <td>
                                                            <input type="text"
                                                                class="form-control total-display readonly-input" readonly>
                                                            <input type="hidden" class="total-input"
                                                                value="{{ $item['Total'] ?? 0 }}">
                                                        </td>
                                                        <td><input type="number" class="form-control readonly-input"
                                                                value="{{ $item['HargaJadi'] ?? 0 }}" readonly></td>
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
                                        <input type="hidden" class="form-control readonly-input"
                                            value="{{ $data['DiskonCOD'] ?? 0 }}" readonly>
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
                                    <input type="text" id="TotalTagihan-display" class="form-control readonly-input"
                                        readonly>
                                    <input type="hidden" id="TotalTagihan" value="{{ $data['TotalTagihan'] ?? 0 }}">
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
                        <h5 class="mb-0">Transaksi Bayar Piutang</h5>
                    </div>
                    <div class="card-body">
                        <form class="form" id="form-input">
                            <input type="hidden" name="NoTrans" value="{{ @$dataPiutang['NoTrans'] }}" />
                            <input type="hidden" name="NoReferensi"
                                value="{{ isset($dataPiutang) ? $dataPiutang['NoReferensi'] : @$data['NoTrans'] }}" />
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label
                                            class="form-label">{{ $data['MetodeBayar'] == 'COD' ? 'Tanggal Penagihan' : 'Tanggal Pembayaran' }}</label>
                                        <input type="text" name="TanggalTrans" class="form-control"
                                            id="tanggal-transaksi"
                                            value="{{ @$dataPiutang['TanggalTrans'] ?? date('Y-m-d') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nomor Transaksi</label>
                                        <input type="text" name="KodeManual" class="form-control readonly-field"
                                            value="{{ @$dataPiutang['KodeManual'] }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Jenis Bayar</label>
                                        <select name="JenisBayar" class="form-control select2" data-allow-clear="true"
                                            required>
                                            <option value="">Pilih Jenis Bayar</option>
                                            <option value="TUNAI"
                                                {{ @$dataPiutang['JenisBayar'] == 'TUNAI' ? 'selected' : '' }}>
                                                TUNAI
                                            </option>
                                            <option value="TRANSFER"
                                                {{ @$dataPiutang['JenisBayar'] == 'TRANSFER' ? 'selected' : '' }}>
                                                TRANSFER
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6" id="bukti-bayar-section"
                                    style="display: {{ @$dataPiutang['JenisBayar'] == 'TRANSFER' ? 'block' : 'none' }};">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Bukti Bayar <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="file" name="BuktiBayar" class="form-control"
                                                id="bukti-bayar-input" accept=".pdf,.jpg,.jpeg,.png"
                                                {{ @$dataPiutang['JenisBayar'] == 'TRANSFER' ? 'required' : '' }}>
                                            @if (isset($dataPiutang['BuktiBayar']) && $dataPiutang['BuktiBayar'])
                                                <a href="{{ asset('storage/buktibayar/' . $dataPiutang['BuktiBayar']) }}"
                                                    target="_blank" class="btn btn-outline-primary">
                                                    <i class="bx bx-cloud-download"></i>
                                                </a>
                                            @endif
                                        </div>
                                        @if (isset($dataPiutang['BuktiBayar']) && $dataPiutang['BuktiBayar'])
                                            <small class="text-muted">File saat ini:
                                                {{ $dataPiutang['BuktiBayar'] }}</small>
                                        @endif
                                        <small class="form-text text-muted">Format yang diizinkan: PDF, JPG, JPEG, PNG.
                                            Maksimal 2MB.</small>
                                    </div>
                                </div>
                            </div>
                            <div class="row" id="bank-section" style="display: none;">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Bank</label>
                                        <select name="NamaBank" class="form-control select2" data-allow-clear="true"
                                            id="bank-select">
                                            <option value="">Pilih Bank</option>
                                            @foreach ($bankList as $item)
                                                <option value="{{ $item['NamaSetting'] }}"
                                                    data-rekening="{{ $item['Value2'] }}"
                                                    {{ @$dataPiutang['NamaBank'] == $item['NamaSetting'] ? 'selected' : '' }}>
                                                    {{ $item['NamaSetting'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Rekening</label>
                                        <input type="text" name="NoRekBank" class="form-control"
                                            value="{{ @$dataPiutang['NoRekBank'] }}" readonly id="rekening-input">
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions right mt-4" style="text-align: right;">
                                <button type="button" class="btn btn-secondary"
                                    onclick="history.back()">Kembali</button>

                                @if ($data['IsBayar'] != 1)
                                    <button type="button" class="btn btn-primary" id="btnVerifikasi">
                                        <i class="bx bx-check-circle"></i> Bayar Piutang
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
                allowClear: true
            });

            flatpickr('#tanggal-transaksi', {
                dateFormat: 'd-m-Y',
                defaultDate: 'today'
            });

            // Function to update nominal display
            function updateNominalDisplay(container = document) {
                // Update harga display
                $(container).find('.harga-input').each(function() {
                    const value = $(this).val();
                    const displayInput = $(this).siblings('.harga-display');
                    if (value && displayInput.length) {
                        displayInput.val(displayNominal(parseFloat(value)));
                    }
                });

                // Update total display
                $(container).find('.total-input').each(function() {
                    const value = $(this).val();
                    const displayInput = $(this).siblings('.total-display');
                    if (value && displayInput.length) {
                        displayInput.val(displayNominal(parseFloat(value)));
                    }
                });

                // Update TotalTagihan display
                const totalTagihan = $('#TotalTagihan').val();
                if (totalTagihan) {
                    $('#TotalTagihan-display').val(displayNominal(parseFloat(totalTagihan)));
                }
            }

            // Initialize nominal display for existing data
            updateNominalDisplay();

            $('select[name="JenisBayar"]').on('change', function() {
                const jenisBayar = $(this).val();
                const buktiBayarSection = $('#bukti-bayar-section');
                const buktiBayarInput = $('#bukti-bayar-input');
                const bankSection = $('#bank-section');
                const bankSelect = $('#bank-select');
                const rekeningInput = $('#rekening-input');

                if (jenisBayar === 'TRANSFER') {
                    buktiBayarSection.show();
                    buktiBayarInput.attr('required', true);
                    bankSection.show();
                    bankSelect.attr('required', true);
                } else {
                    buktiBayarSection.hide();
                    buktiBayarInput.removeAttr('required');
                    bankSection.hide();
                    bankSelect.removeAttr('required');
                    bankSelect.val('').trigger('change');
                    rekeningInput.val('');
                    buktiBayarInput.val('');
                }
            })
        });

        $('select[name="NamaBank"]').on('change', function() {
            const selectedOption = $(this).find('option:selected');
            const rekening = selectedOption.data('rekening');
            $('#rekening-input').val(rekening || '');
        });

        @if (!isset($dataPiutang))
            $.ajax({
                url: '{{ url('pelunasan-piutang/generate-kode') }}',
                type: 'GET',
                success: function(response) {
                    if (response.status) {
                        $('input[name="KodeManual"]').val(response.kode);
                    }
                },
                error: function() {
                    console.log('Gagal generate kode otomatis');
                }
            });
        @endif

        $('#btnVerifikasi').on('click', function(e) {
            e.preventDefault();

            const form = $('#form-input')[0];
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah Anda yakin ingin menyimpan data pembayaran piutang ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Simpan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    submitForm();
                }
            });
        });

        function submitForm() {
            const formData = new FormData($('#form-input')[0]);

            Swal.fire({
                title: 'Menyimpan...',
                text: 'Mohon tunggu, sedang memproses data.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: '{{ url('pelunasan-piutang/store') }}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    Swal.close();

                    if (response.status) {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = '{{ url('pelunasan-piutang') }}';
                        });
                    } else {
                        Swal.fire({
                            title: 'Gagal!',
                            text: response.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.close();
                    let errorMessage = 'Terjadi kesalahan saat menyimpan data.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        errorMessage = Object.values(errors).flat().join('\n');
                    }

                    Swal.fire({
                        title: 'Error!',
                        text: errorMessage,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        }
    </script>
@endsection
