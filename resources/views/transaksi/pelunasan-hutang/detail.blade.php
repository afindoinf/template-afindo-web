@extends('layouts.app')

@section('title')
    Detail Transaksi Pelunasan Hutang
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
        #tabel-item td:nth-child(3) input, /* Kode Batch */
        #tabel-item td:nth-child(4) input { /* Exp */
            min-width: 120px;
        }

        #tabel-item td:nth-child(5) input, /* Qty */
        #tabel-item td:nth-child(7) input { /* Diskon % */
            min-width: 60px;
        }

        #tabel-item td:nth-child(6) input, /* Harga */
        #tabel-item td:nth-child(8) input, /* Diskon Nominal */
        #tabel-item td:nth-child(9) input { /* Total */
            min-width: 100px;
        }
        
        #tabel-item td:nth-child(10) { /* Total + PPN */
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
                        <h5 class="mb-0">Detail Transaksi Pembelian</h5>
                    </div>
                    <div class="card-body">
                        <form class="form" id="form-input">
                            <input type="hidden" name="NoTrans" value="{{ @$data['NoTrans'] }}" />
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                    <label class="form-label">Tanggal Transaksi</label>
                                    <input type="text" name="TanggalTrans"
                                        class="form-control readonly-input"
                                        value="{{ date('d/m/Y', strtotime($data['TanggalTrans'])) }}" readonly>
                                </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nomor Transaksi</label>
                                        <input type="text" name="KodeManual" class="form-control readonly-input"
                                            value="{{ @$data['KodeManual'] }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                    <label class="form-label">Nama Supplier</label>
                                    <input type="text" name="NamaSupplier" class="form-control readonly-input"
                                        value="{{ @$data['NamaUsaha'] ?? 'Supplier tidak ditemukan' }}" readonly>
                                    <input type="hidden" name="IDPerson" value="{{ @$data['IDPerson'] }}">
                                </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nomor Faktur Supplier</label>
                                        <input type="text" name="NoFaktur" class="form-control readonly-input"
                                            value="{{ @$data['NoFaktur'] }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                    <label class="form-label">Umur Tempo Kredit</label>
                                    <input type="number" name="UmurTempo" class="form-control readonly-input"
                                        value="{{ @$data['UmurTempo'] }}" readonly>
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
                                                    <th>Qty</th>
                                                    <th>Harga (@)</th>
                                                    <th>Diskon (%)</th>
                                                    <th>Diskon Nominal</th>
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
                                                                <input type="text" name="NamaBarang[]"
                                                                class="form-control readonly-input"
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
                                                                    class="form-control readonly-input"
                                                                    value="{{ $item['KodeBatch'] }}" readonly>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="TglExp[]"
                                                                    class="form-control readonly-input"
                                                                    value="{{ $item['TglExp'] }}" readonly>
                                                            </td>
                                                            <td>
                                                                <input type="number" name="QtyDebet[]"
                                                                    value="{{ $item['QtyDebet'] }}"
                                                                    class="form-control readonly-input" readonly>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control harga-display readonly-input" readonly>
                                                                <input type="hidden" name="HargaNormal[]" class="harga-input" value="{{ $item['HargaNormal'] }}">
                                                            </td>
                                                            <td>
                                                                <input type="number" name="DiskonProsen[]"
                                                                    value="{{ $item['DiskonProsen'] }}"
                                                                    class="form-control readonly-input" readonly>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control diskon-nominal-display readonly-input" readonly>
                                                                <input type="hidden" name="DiskonNominal[]" class="diskon-nominal-input" value="{{ $item['DiskonNominal'] }}">
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control total-display readonly-input" readonly>
                                                                <input type="hidden" name="Total[]" class="total-input" value="{{ $item['Total'] }}">
                                                            </td>
                                                            <td>
                                                                <input type="number" name="HargaJadi[]"
                                                                    value="{{ $item['HargaJadi'] }}"
                                                                    class="form-control readonly-input" readonly>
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
                                            class="form-control readonly-input"
                                            value="{{ @$data['DiskonGlobalPersen'] ?? 0 }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Diskon Global Nominal</label>
                                        <input type="number" name="DiskonGlobalNominal" id="diskon-global-nominal"
                                            class="form-control readonly-input"
                                            value="{{ @$data['DiskonGlobalNominal'] ?? 0 }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">PPN (%)</label>
                                        <input type="number" class="form-control readonly-input"
                                            value="{{ $data['PPNProsen'] ?? 0 }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Total Pembelian</label>
                                        <input type="text" id="TotalTagihan-display" class="form-control readonly-input" readonly>
                                        <input type="hidden" name="TotalTagihan" id="TotalTagihan" value="{{ $data['TotalTagihan'] ?? 0 }}">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Transaksi Bayar Hutang</h5>
                    </div>
                    <div class="card-body">
                        <form class="form" id="form-bayar">
                            <input type="hidden" name="NoTrans" value="{{ @$dataHutang['NoTrans'] }}" />
                            <input type="hidden" name="NoReferensi"
                                value="{{ isset($dataHutang) ? $dataHutang['NoReferensi'] : @$data['NoTrans'] }}" />
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Tanggal Bayar Hutang</label>
                                        <input type="text" name="TanggalTrans" class="form-control"
                                            id="tanggal-transaksi"
                                            value="{{ @$dataHutang['TanggalTrans'] ?? date('Y-m-d') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nomor Transaksi</label>
                                        <input type="text" name="KodeManual" class="form-control readonly-field"
                                            value="{{ @$dataHutang['KodeManual'] }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Jenis Bayar</label>
                                        <select name="JenisBayar" class="form-control select2" data-allow-clear="true" required>
                                            <option value="">Pilih Jenis Bayar</option>
                                            <option value="TUNAI"
                                                {{ @$dataHutang['JenisBayar'] == 'TUNAI' ? 'selected' : '' }}>
                                                TUNAI
                                            </option>
                                            <option value="TRANSFER"
                                                {{ @$dataHutang['JenisBayar'] == 'TRANSFER' ? 'selected' : '' }}>
                                                TRANSFER
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6" id="bukti-bayar-section" style="display: {{ @$dataHutang['JenisBayar'] == 'TRANSFER' ? 'block' : 'none' }};">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Bukti Bayar <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="file" name="BuktiBayar" class="form-control" id="bukti-bayar-input"
                                                accept=".pdf,.jpg,.jpeg,.png" {{ @$dataHutang['JenisBayar'] == 'TRANSFER' ? 'required' : '' }}>
                                            @if (isset($dataHutang['BuktiBayar']) && $dataHutang['BuktiBayar'])
                                                <a href="{{ asset('storage/buktibayar/' . $dataHutang['BuktiBayar']) }}"
                                                    target="_blank" class="btn btn-outline-primary">
                                                    <i class="bx bx-cloud-download"></i>
                                                </a>
                                            @endif
                                        </div>
                                        @if (isset($dataHutang['BuktiBayar']) && $dataHutang['BuktiBayar'])
                                            <small class="text-muted">File saat ini:
                                                {{ $dataHutang['BuktiBayar'] }}</small>
                                        @endif
                                        <small class="form-text text-muted">Format yang diizinkan: PDF, JPG, JPEG, PNG.
                                            Maksimal 2MB.</small>
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions right mt-4" style="text-align: right;">
                                <button type="button" class="btn btn-secondary"
                                    onclick="history.back()">Kembali</button>

                                @if ($data['StatusFaktur'] != 'LUNAS')
                                    <button type="button" class="btn btn-primary" id="btnVerifikasi">
                                        <i class="bx bx-check-circle"></i> Bayar Hutang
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

                // Update diskon nominal display
                $(container).find('.diskon-nominal-input').each(function() {
                    const value = $(this).val();
                    const displayInput = $(this).siblings('.diskon-nominal-display');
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

                if (jenisBayar === 'TRANSFER') {
                    buktiBayarSection.show();
                    buktiBayarInput.attr('required', true);
                } else {
                    buktiBayarSection.hide();
                    buktiBayarInput.removeAttr('required');
                    buktiBayarInput.val('');
                }
            });
        });

        @if (!isset($dataHutang))
            $.ajax({
                url: '{{ url('pelunasan-hutang/generate-kode') }}',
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

            const form = $('#form-bayar')[0];
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah Anda yakin ingin menyimpan data pembayaran hutang ini?',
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
            const formData = new FormData($('#form-bayar')[0]);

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
                url: '{{ url('pelunasan-hutang/store') }}',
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
                            window.location.href = '{{ url('pelunasan-hutang') }}';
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
                error: function(xhr) {
                    Swal.close();
                    let errorMessage = 'Terjadi kesalahan sistem.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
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
