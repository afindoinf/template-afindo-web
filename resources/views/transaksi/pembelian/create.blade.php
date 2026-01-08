@extends('layouts.app')

@section('title')
    Transaksi Pembelian
@endsection

@push('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <style>
        #tabel-item tbody td {
            padding: 0.375rem 0.5rem;
            width: auto;
        }

        #tabel-item th:nth-child(2),
        #tabel-item td:nth-child(2) {
            min-width: 250px;
        }

        #tabel-item th:nth-child(4),
        #tabel-item td:nth-child(4) {
            min-width: 150px;
        }

        #tabel-item th:nth-child(7),
        #tabel-item td:nth-child(7) {
            min-width: 120px;
        }

        #tabel-item .select2-container,
        #tabel-item .flatpickr-exp {
            width: 100% !important;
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

        #tabel-item td:nth-child(5) input,
        /* Qty */
        #tabel-item td:nth-child(8) input,
        /* Diskon % */
        #tabel-item td:nth-child(12) {
            /* Aksi */
            min-width: 60px;
        }

        #tabel-item td:nth-child(6) input,
        /* Harga */
        #tabel-item td:nth-child(7) input,
        /* Harga Jadi */
        #tabel-item td:nth-child(9) input,
        /* Diskon Nominal */
        #tabel-item td:nth-child(10) input,
        /* Total */
        #tabel-item td:nth-child(11) input {
            /* Total + PPN */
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
                        <h5 class="mb-0">{{ isset($data) ? 'Edit' : 'Tambah' }} Transaksi Pembelian</h5>
                    </div>
                    <div class="card-body">
                        <form class="form" id="form-input" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="NoTrans" value="{{ @$data['NoTrans'] }}" />
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Tanggal Transaksi</label>
                                        <input type="text" name="TanggalTrans" id="tanggal-transaksi"
                                            class="form-control" value="{{ formatDate(@$data['TanggalTrans'] ?? date('Y-m-d'), 'd/m/Y') }}"
                                            placeholder="dd/mm/yyyy" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nomor Transaksi</label>
                                        <input type="text" name="KodeManual" class="form-control"
                                            value="{{ @$data['KodeManual'] }}" required readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nama Supplier</label>
                                        <select name="IDPerson" class="form-control select2" data-allow-clear="true"
                                            required>
                                            <option value="">-- Pilih Supplier --</option>
                                            @foreach ($personList as $person)
                                                <option value="{{ $person['IDPerson'] }}"
                                                    {{ @$data['IDPerson'] == $person['IDPerson'] ? 'selected' : '' }}>
                                                    {{ $person['NamaUsaha'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nomor Faktur Supplier</label>
                                        <input type="text" name="NoFaktur" class="form-control"
                                            value="{{ @$data['NoFaktur'] }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Umur Tempo Kredit</label>
                                        <input type="number" name="UmurTempo" class="form-control"
                                            value="{{ @$data['UmurTempo'] ?? (@$UmurTempo ?? 0) }}" required>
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
                                                    <th>Harga Jadi</th>
                                                    <th>Diskon (%)</th>
                                                    <th>Diskon Nominal</th>
                                                    <th>Total</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-border-bottom-0">
                                                @if (isset($itemList))
                                                    @foreach ($itemList as $i => $item)
                                                        <tr>
                                                            <td class="text-center">{{ $i + 1 }}.</td>
                                                            <td>
                                                                <select name="IDBarang[]" class="form-control select-barang"
                                                                    required>
                                                                    <option value="">--Pilih Barang--</option>
                                                                    @foreach ($barangList as $barang)
                                                                        <option value="{{ $barang['IDBarang'] }}"
                                                                            {{ $item['IDBarang'] == $barang['IDBarang'] && $item['IDSatuan'] == $barang['IDSatuan'] ? 'selected' : '' }}
                                                                            data-konversi="{{ $barang['Konversi'] }}"
                                                                            data-harga="{{ $barang['HargaBeli'] }}"
                                                                            data-satuan="{{ $barang['IDSatuan'] }}">
                                                                            {{ $barang['NamaBarang'] . ' - ' . $barang['IDSatuan'] }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                <input type="hidden" name="IDSatuan[]" class="form-satuan"
                                                                    value="{{ $item['IDSatuan'] }}">
                                                                <input type="hidden" name="Konversi[]"
                                                                    class="form-konversi" value="{{ $item['Konversi'] }}">
                                                                <input type="hidden" name="RowIdentity[]"
                                                                    class="row-identity"
                                                                    value="{{ $item['IDBarang'] }}-{{ $item['IDSatuan'] }}">
                                                            </td>
                                                            <td>
                                                                <input type="text" name="KodeBatch[]"
                                                                    class="form-control" value="{{ $item['KodeBatch'] }}"
                                                                    placeholder="Kode Batch">
                                                            </td>
                                                            <td>
                                                                <input type="text" name="TglExp[]"
                                                                    class="form-control flatpickr-exp"
                                                                    value="{{ $item['TglExp'] }}" placeholder="Exp">
                                                            </td>
                                                            <td>
                                                                <input type="number" name="QtyDebet[]"
                                                                    value="{{ $item['QtyDebet'] }}"
                                                                    class="form-control qty-input" step="1"
                                                                    min="1" value="1" required>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="HargaNormal[]"
                                                                    value="{{ formatRupiah($item['HargaNormal'], 2) }}"
                                                                    class="form-control currency-input harga-input"
                                                                    data-decimal="true" data-decimals="2" readonly>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="HargaJadi[]"
                                                                    value="{{ formatRupiah($item['HargaJadi'] ?? $item['QtyDebet'] * $item['HargaNormal'], 2) }}"
                                                                    class="form-control currency-input harga-jadi-input"
                                                                    data-decimal="true" data-decimals="2" readonly>
                                                            </td>
                                                            <td>
                                                                <input type="number" name="DiskonProsen[]"
                                                                    value="{{ $item['DiskonProsen'] }}"
                                                                    class="form-control diskon-persen" step="0.01"
                                                                    min="0" max="100" value="0">
                                                            </td>
                                                            <td>
                                                                <input type="text" name="DiskonNominal[]"
                                                                    value="{{ formatRupiah($item['DiskonNominal'], 2) }}"
                                                                    class="form-control currency-input diskon-nominal-input"
                                                                    data-decimal="true" data-decimals="2">
                                                            </td>
                                                            <td>
                                                                <input type="text" name="Total[]"
                                                                    value="{{ formatRupiah($item['Total'], 2) }}"
                                                                    class="form-control currency-input total-item"
                                                                    data-decimal="true" data-decimals="2" readonly>
                                                            </td>
                                                            <td class="text-center">
                                                                <a href="#" class="text-danger hapus-row"
                                                                    style="display: none; font-size: 18px;">
                                                                    <i class="bx bx-trash"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td class="text-center">1.</td>
                                                        <td>
                                                            <select name="IDBarang[]" class="form-control select-barang"
                                                                required>
                                                                <option value="">--Pilih Barang--</option>
                                                                @foreach ($barangList as $barang)
                                                                    <option value="{{ $barang['IDBarang'] }}"
                                                                        data-konversi="{{ $barang['Konversi'] }}"
                                                                        data-harga="{{ $barang['HargaBeli'] }}"
                                                                        data-satuan="{{ $barang['IDSatuan'] }}">
                                                                        {{ $barang['NamaBarang'] . ' - ' . $barang['IDSatuan'] }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <input type="hidden" name="IDSatuan[]" class="form-satuan"
                                                                value="">
                                                            <input type="hidden" name="Konversi[]" class="form-konversi"
                                                                value="">
                                                            <input type="hidden" name="RowIdentity[]"
                                                                class="row-identity" value="">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="KodeBatch[]" class="form-control"
                                                                placeholder="Kode Batch">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="TglExp[]"
                                                                class="form-control flatpickr-exp" placeholder="Exp">
                                                        </td>
                                                        <td>
                                                            <input type="number" name="QtyDebet[]"
                                                                class="form-control qty-input" step="1"
                                                                min="1" value="1" required>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="HargaNormal[]"
                                                                class="form-control currency-input harga-input" readonly
                                                                data-decimal="true" data-decimals="2">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="HargaJadi[]"
                                                                class="form-control currency-input harga-jadi-input" readonly
                                                                data-decimal="true" data-decimals="2">
                                                        </td>
                                                        <td>
                                                            <input type="number" name="DiskonProsen[]"
                                                                class="form-control diskon-persen" step="0.01"
                                                                min="0" max="100" value="0">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="DiskonNominal[]"
                                                                class="form-control currency-input diskon-nominal-input"
                                                                data-decimal="true" data-decimals="2">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="Total[]"
                                                                class="form-control currency-input total-item" readonly
                                                                data-decimal="true" data-decimals="2">
                                                        </td>
                                                        <td class="text-center">
                                                            <a href="#" class="text-danger hapus-row"
                                                                style="display: none; font-size: 18px;">
                                                                <i class="bx bx-trash"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="11" class="text-center">
                                                        <button type="button" id="tambah-item" style="width: 100%;"
                                                            class="btn btn-primary">Tambah Item</button>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Hidden fields for total calculations -->
                            <input type="hidden" name="TotalHarga" id="total-harga"
                                value="{{ @$data['TotalHarga'] ?? 0 }}">
                            <input type="hidden" name="TotalSetelahDiskon" id="total-setelah-diskon"
                                value="{{ @$data['TotalSetelahDiskon'] ?? 0 }}">

                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Diskon Global Persentase</label>
                                        <input type="number" name="DiskonGlobalPersen" id="diskon-global-persen"
                                            class="form-control" value="{{ @$data['DiskonGlobalPersen'] ?? 0 }}"
                                            step="0.01" min="0" max="100">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Diskon Global Nominal</label>
                                        <input type="text" name="DiskonGlobalNominal" id="diskon-global-nominal" class="form-control currency-input"
                                            value="{{ formatRupiah(@$data['DiskonGlobalNominal'] ?? 0, 2) }}" placeholder="Masukkan nominal diskon"
                                            data-decimal="true" data-decimals="2">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">PPN (%)
                                            <i class="bx bx-info-circle text-secondary" data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                title="Pajak Pertambahan Nilai yang akan diterapkan pada setiap item. Contoh: 11 untuk PPN 11%"></i>
                                        </label>
                                        <input type="number" name="PPNProsen" id="ppn" class="form-control"
                                            value="{{ @$data['PPNProsen'] ?? (@$PPNProsen ?? 0) }}" step="0.01"
                                            min="0" max="100" placeholder="Masukkan persentase PPN (0-100)"
                                            data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="PPN akan dihitung otomatis untuk setiap item">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Total Belanja</label>
                                        <input type="text" name="TotalTagihan" id="total-belanja" class="form-control currency-input"
                                            value="{{ formatRupiah(@$data['TotalTagihan'] ?? 0, 2) }}" readonly
                                            data-decimal="true" data-decimals="2">
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions right mt-4" style="text-align: right;">
                                <button type="button" class="btn btn-secondary" onclick="history.back()">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script>
        $(document).ready(function() {
            initializeDiscountStates();
            const select2 = $('.select2');
            if (select2.length) {
                select2.each(function() {
                    var $this = $(this);
                    $this.wrap('<div class="position-relative"></div>').select2({
                        placeholder: 'Pilih Supplier',
                        dropdownParent: $this.parent(),
                        allowClear: true
                    });
                });
            }

            @if (isset($data['IDPerson']) && $data['IDPerson'])
                setTimeout(function() {
                    $('select[name="IDPerson"]').val('{{ $data['IDPerson'] }}').trigger('change');
                }, 100);
            @endif

            let rowCounter = 2;

            $('[data-bs-toggle="tooltip"]').each(function() {
                new bootstrap.Tooltip(this);
            });

            $('.flatpickr-exp').flatpickr({
                dateFormat: 'd/m/Y',
                locale: 'id'
            });

            $('#tanggal-transaksi').flatpickr({
                dateFormat: 'd/m/Y',
                locale: 'id',
                defaultDate: 'today'
            });

            const initialPPN = parseFloat($('#ppn').val()) || 0;
            if (initialPPN > 0) {
                $('#ppn').addClass('border-success');
                $('#ppn').after(`<small class="text-success ppn-info">PPN ${initialPPN}% akan diterapkan</small>`);
                $('#ppn').trigger('input');
            }

            @if (!isset($data))
                $.ajax({
                    url: '{{ url('transaksi-pembelian/generate-kode') }}',
                    type: 'GET',
                    success: function(response) {
                        if (response.success) {
                            $('input[name="KodeManual"]').val(response.kode);
                        }
                    },
                    error: function() {
                        console.log('Gagal generate kode otomatis');
                    }
                });
            @endif

            $('.select-barang').select2({
                placeholder: '--Pilih Barang--',
                allowClear: true
            });

            initCurrencyInputs();

            function initializeDiscountMutualExclusivity() {
                $('#tabel-item tbody tr').each(function() {
                    const row = $(this);
                    const diskonPersen = parseFloat(row.find('.diskon-persen').val()) || 0;
                    const diskonNominal = unformatRupiah(row.find('.diskon-nominal-input').val()) || 0;

                    if (diskonPersen > 0 && diskonNominal > 0) {
                        row.find('.diskon-nominal-input').val(formatRupiah(0, 2));
                    }
                });
            }

            initializeDiscountMutualExclusivity();

            function initializeGlobalItemDiscountStatus() {
                const globalPersen = parseFloat($('#diskon-global-persen').val()) || 0;
                const globalNominal = unformatRupiah($('#diskon-global-nominal').val()) || 0;

                if (globalPersen > 0 || globalNominal > 0) {
                    disableItemDiscounts();
                } else {
                    enableItemDiscounts();
                }
            }

            initializeGlobalItemDiscountStatus();

            $(document).on('change', '.select-barang', function() {
                const selectedOption = $(this).find('option:selected');
                const row = $(this).closest('tr');
                const hargaBeli = selectedOption.data('harga') || 0;
                const konversi = selectedOption.data('konversi') || 1;
                const idSatuan = selectedOption.data('satuan') || '';
                const idBarang = selectedOption.val() || '';

                row.find('.harga-input').val(formatRupiah(hargaBeli, 2));
                row.find('.form-konversi').val(konversi);
                row.find('.form-satuan').val(idSatuan);

                const rowIdentity = idBarang && idSatuan ? `${idBarang}-${idSatuan}` : '';
                row.find('.row-identity').val(rowIdentity);

                calculateRowTotal(row);
                calculateGrandTotal();
            });

            $('#form-input').on('submit', function(e) {
                e.preventDefault();
                $(this).find('input:disabled').prop('disabled', false);
                $('.currency-input').each(function() {
                    const raw = unformatRupiah($(this).val());
                    $(this).val(raw);
                });
                const submitBtn = $(this).find('button[type="submit"]');
                const originalText = submitBtn.text();
                submitBtn.prop('disabled', true).html(
                    '<i class="bx bx-loader-alt bx-spin"></i> Menyimpan...');
                const formData = new FormData(this);

                $.ajax({
                    url: '{{ url('transaksi-pembelian/store') }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message ||
                                    'Data transaksi pembelian berhasil disimpan!',
                                confirmButtonText: 'OK'
                            }).then(function() {
                                window.location.href =
                                    '{{ url('transaksi-pembelian') }}';
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.message ||
                                    'Terjadi kesalahan saat menyimpan data.',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Terjadi kesalahan saat menyimpan data.';

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                            const errors = xhr.responseJSON.errors;
                            errorMessage = Object.values(errors).flat().join('\n');
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: errorMessage,
                            confirmButtonText: 'OK'
                        });
                    },
                    complete: function() {
                        submitBtn.prop('disabled', false).text(originalText);
                    }
                });
            });

            function createNewRowTemplate(rowNumber) {
                const template = `
                    <tr>
                        <td class="text-center">${rowNumber}.</td>
                        <td>
                            <select name="IDBarang[]" class="form-control select-barang" required>
                                <option value="">--Pilih Barang--</option>
                                @foreach ($barangList as $barang)
                                    <option value="{{ $barang['IDBarang'] }}"
                                            data-konversi="{{ $barang['Konversi'] }}"
                                            data-harga="{{ $barang['HargaBeli'] }}"
                                            data-satuan="{{ $barang['IDSatuan'] }}">
                                        {{ $barang['NamaBarang'] . ' - ' . $barang['IDSatuan'] }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="IDSatuan[]" class="form-satuan" value="">
                            <input type="hidden" name="Konversi[]" class="form-konversi" value="">
                            <input type="hidden" name="RowIdentity[]" class="row-identity" value="">
                        </td>
                        <td><input type="text" name="KodeBatch[]" class="form-control" placeholder="Kode Batch"></td>
                        <td><input type="text" name="TglExp[]" class="form-control flatpickr-exp" placeholder="Exp"></td>
                        <td><input type="number" name="QtyDebet[]" class="form-control qty-input" step="1" min="1" value="1" required></td>
                        <td>
                            <input type="text" name="HargaNormal[]" class="form-control currency-input harga-input" readonly data-decimal="true" data-decimals="2">
                        </td>
                        <td>
                            <input type="text" name="HargaJadi[]" class="form-control currency-input harga-jadi-input" readonly data-decimal="true" data-decimals="2">
                        </td>
                        <td><input type="number" name="DiskonProsen[]" class="form-control diskon-persen" step="0.01" min="0" max="100" value="0"></td>
                                                        <td>
                                                            <input type="text" name="DiskonNominal[]" class="form-control currency-input diskon-nominal-input"
                                                                data-decimal="true" data-decimals="2">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="Total[]" class="form-control currency-input total-item" readonly
                                                                data-decimal="true" data-decimals="2">
                                                        </td>
                        <td class="text-center">
                            <a href="#" class="text-danger hapus-row" style="font-size: 18px;">
                                <i class="bx bx-trash"></i>
                            </a>
                        </td>
                    </tr>
                `;

                return template;
            }

            function initializeRowComponents(row) {
                row.find('.select-barang').select2({
                    placeholder: '--Pilih Barang--',
                    allowClear: true
                });
                row.find('.flatpickr-exp').flatpickr({
                    dateFormat: 'd/m/Y',
                    locale: 'id'
                });
            }

            $('#tambah-item').click(function() {
                const newRow = $(createNewRowTemplate(rowCounter));
                $('#tabel-item tbody').append(newRow);
                initializeRowComponents(newRow);
                rowCounter++;
                updateRowNumbers();
                toggleDeleteButtons();
            });

            $(document).on('click', '.hapus-row', function(e) {
                e.preventDefault();
                const row = $(this).closest('tr');

                Swal.fire({
                    title: 'Hapus Item?',
                    text: 'Apakah Anda yakin ingin menghapus item ini?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        row.remove();
                        updateRowNumbers();
                        toggleDeleteButtons();
                        calculateGrandTotal();
                        checkGlobalDiscountState();

                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: 'Item berhasil dihapus.',
                            showConfirmButton: false,
                            timer: 1000
                        });
                    }
                });
            });

            function calculateRowTotal(row) {
                const qty = parseFloat(row.find('.qty-input').val()) || 0;
                const harga = unformatRupiah(row.find('.harga-input').val()) || 0;
                const diskonPersen = Math.min(parseFloat(row.find('.diskon-persen').val()) || 0, 100);
                const diskonNominal = unformatRupiah(row.find('.diskon-nominal-input').val()) || 0;

                if (qty < 0 || harga < 0) {
                    row.find('.total-item').val(formatRupiah(0, 2));
                    row.find('.harga-jadi-input').val(formatRupiah(0, 2));
                    return;
                }

                // HargaJadi[] = QtyDebet * HargaNormal[]
                const hargaJadi = qty * harga;

                let total = hargaJadi;
                let calculatedDiskonNominal = 0;

                // Apply discount based on which type is being used
                if (diskonPersen > 0) {
                    calculatedDiskonNominal = (hargaJadi * diskonPersen) / 100;
                    total = hargaJadi - calculatedDiskonNominal;
                    row.find('.diskon-nominal-input').val(formatRupiah(calculatedDiskonNominal, 2));
                } else if (diskonNominal > 0) {
                    total = hargaJadi - diskonNominal;
                    calculatedDiskonNominal = diskonNominal;
                }

                row.find('.total-item').val(formatRupiah(total, 2));
                row.find('.harga-jadi-input').val(formatRupiah(hargaJadi, 2));
            }

            function calculateGrandTotal() {
                let totalHarga = 0;
                let totalItemDiskonNominal = 0;

                // Calculate totals from all items
                $('#tabel-item tbody tr').each(function() {
                    const hargaJadi = unformatRupiah($(this).find('.harga-jadi-input').val()) || 0;
                    const diskonNominal = unformatRupiah($(this).find('.diskon-nominal-input').val()) || 0;

                    totalHarga += hargaJadi;
                    totalItemDiskonNominal += diskonNominal;
                });

                // TotalHarga = SUM(HargaJadi[])
                // TotalSetelahDiskon = TotalHarga
                let totalSetelahDiskon = totalHarga;

                // Check if there are item-level discounts
                const hasItemDiscounts = totalItemDiskonNominal > 0;

                if (hasItemDiscounts) {
                    // TotalSetelahDiskon = TotalSetelahDiskon - SUM(DiskonNominal[])
                    totalSetelahDiskon = totalSetelahDiskon - totalItemDiskonNominal;
                } else {
                    // Apply global discounts only if no item-level discounts
                    const diskonGlobalPersen = parseFloat($('#diskon-global-persen').val()) || 0;
                    const diskonGlobalNominal = unformatRupiah($('#diskon-global-nominal').val()) || 0;

                    // Apply global percentage discount first
                    if (diskonGlobalPersen > 0) {
                        // TotalSetelahDiskon = TotalSetelahDiskon - (TotalSetelahDiskon * (DiskonGlobalPersen/100))
                        totalSetelahDiskon = totalSetelahDiskon - (totalSetelahDiskon * (diskonGlobalPersen / 100));
                    }

                    // Then apply global nominal discount
                    if (diskonGlobalNominal > 0) {
                        // TotalSetelahDiskon = TotalSetelahDiskon - DiskonGlobalNominal
                        totalSetelahDiskon = totalSetelahDiskon - diskonGlobalNominal;
                    }
                }

                // Calculate PPN
                const ppnRate = parseFloat($('#ppn').val()) || 0;
                const ppnNominal = (ppnRate * totalSetelahDiskon) / 100;

                // TotalTagihan = TotalSetelahDiskon + PPNNominal
                const totalTagihan = totalSetelahDiskon + ppnNominal;

                $('#total-harga').val(totalHarga.toFixed(2));
                $('#total-setelah-diskon').val(totalSetelahDiskon.toFixed(2));
                $('#total-belanja').val(formatRupiah(totalTagihan, 2));

                // Update breakdown display
                updateBreakdownDisplay(totalHarga, totalSetelahDiskon, ppnRate, ppnNominal, totalTagihan);
            }

            function updateBreakdownDisplay(totalHarga, totalSetelahDiskon, ppnRate, ppnNominal, totalTagihan) {
                if (ppnRate > 0) {
                    if (!$('#ppn-breakdown').length) {
                        $('#total-belanja').after(`
                            <div id="ppn-breakdown" class="mt-2">
                                <small class="text-muted">
                                    <div>Total Harga: ${formatRupiah(totalHarga, 2)}</div>
                                    <div>Total Setelah Diskon: ${formatRupiah(totalSetelahDiskon, 2)}</div>
                                    <div>PPN ${ppnRate}%: ${formatRupiah(ppnNominal, 2)}</div>
                                    <div class="font-weight-bold">Total Tagihan: ${formatRupiah(totalTagihan, 2)}</div>
                                </small>
                            </div>
                        `);
                    } else {
                        $('#ppn-breakdown').html(`
                            <small class="text-muted">
                                <div>Total Harga: ${formatRupiah(totalHarga, 2)}</div>
                                <div>Total Setelah Diskon: ${formatRupiah(totalSetelahDiskon, 2)}</div>
                                <div>PPN ${ppnRate}%: ${formatRupiah(ppnNominal, 2)}</div>
                                <div class="font-weight-bold">Total Tagihan: ${formatRupiah(totalTagihan, 2)}</div>
                            </small>
                        `);
                    }
                } else {
                    $('#ppn-breakdown').remove();
                }
            }
            // Enhanced mutual exclusivity for discount fields
            function bindDiscountEvents() {
                // Item-level discount percentage input
                $(document).on('input', '.diskon-persen', function() {
                    const row = $(this).closest('tr');
                    const value = parseFloat($(this).val()) || 0;

                    // If percentage is entered, clear and disable nominal discount for this row
                    if (value > 0) {
                        row.find('.diskon-nominal-input').val(formatRupiah(0, 2)).prop('disabled', true);
                        // Disable global discounts when any item discount is used
                        disableGlobalDiscounts();
                    } else {
                        // If percentage is cleared, enable nominal discount for this row
                        row.find('.diskon-nominal-input').prop('disabled', false);
                        // Check if any other rows have discounts
                        checkAndEnableGlobalDiscounts();
                    }

                    calculateRowTotal(row);
                    calculateGrandTotal();
                });

                // Item-level discount nominal input - focus event
                $(document).on('focus', '.diskon-nominal-input', function() {
                    const row = $(this).closest('tr');
                    const currentValue = unformatRupiah(row.find('.diskon-nominal-input').val()) || 0;

                    // If focusing on nominal discount and it's empty, disable percentage discount
                    if (currentValue === 0) {
                        row.find('.diskon-persen').prop('disabled', true);
                    }
                });

                // Item-level discount nominal input - input event
                $(document).on('input', '.diskon-nominal-input', function() {
                    const row = $(this).closest('tr');
                    const numericValue = unformatRupiah($(this).val()) || 0;

                    // If nominal is entered, clear and disable percentage discount
                    if (numericValue > 0) {
                        row.find('.diskon-persen').val(0).prop('disabled', true);
                        disableGlobalDiscounts();
                    } else {
                        // If nominal is cleared, enable percentage discount
                        row.find('.diskon-persen').prop('disabled', false);
                        checkAndEnableGlobalDiscounts();
                    }

                    // Format display value
                    $(this).val(formatRupiah(numericValue, 2));
                    calculateRowTotal(row);
                    calculateGrandTotal();
                });

                // Item-level discount nominal input - blur event
                $(document).on('blur', '.diskon-nominal-input', function() {
                    const row = $(this).closest('tr');
                    const numericValue = unformatRupiah(row.find('.diskon-nominal-input').val()) || 0;

                    // If nominal is empty after blur, re-enable percentage discount
                    if (numericValue === 0) {
                        row.find('.diskon-persen').prop('disabled', false);
                    }
                });

                // Global discount percentage input
                $(document).on('input', '#diskon-global-persen', function() {
                    const value = parseFloat($(this).val()) || 0;
                    const nominalDisplayInput = $('#diskon-global-nominal');

                    // If global percentage is entered, clear and disable global nominal
                    if (value > 0) {
                        nominalDisplayInput.val(formatRupiah(0, 2)).prop('disabled', true);
                        // Disable item-level discounts when global discount is used
                        disableItemDiscounts();
                    } else {
                        // If global percentage is cleared, enable global nominal
                        nominalDisplayInput.prop('disabled', false);
                        // Check if global nominal is also empty
                        const globalNominal = unformatRupiah(nominalDisplayInput.val()) || 0;
                        if (globalNominal === 0) {
                            enableItemDiscounts();
                        }
                    }

                    calculateGrandTotal();
                });

                // Global discount nominal input - focus event
                $(document).on('focus', '#diskon-global-nominal', function() {
                    const currentValue = unformatRupiah($('#diskon-global-nominal').val()) || 0;

                    // If focusing on global nominal and it's empty, disable global percentage
                    if (currentValue === 0) {
                        $('#diskon-global-persen').prop('disabled', true);
                    }
                });

                // Global discount nominal input - input event
                $(document).on('input', '#diskon-global-nominal', function() {
                    const numericValue = unformatRupiah($(this).val()) || 0;
                    const persenInput = $('#diskon-global-persen');

                    // If nominal is entered, clear and disable percentage
                    if (numericValue > 0) {
                        persenInput.val(0).prop('disabled', true);
                        // Disable item-level discounts when global discount is used
                        disableItemDiscounts();
                    } else {
                        // If nominal is cleared, enable percentage
                        persenInput.prop('disabled', false);
                        // Check if global percentage is also empty
                        const globalPersen = parseFloat(persenInput.val()) || 0;
                        if (globalPersen === 0) {
                            enableItemDiscounts();
                        }
                    }

                    // Format display value
                    $(this).val(formatRupiah(numericValue, 2));
                    calculateGrandTotal();
                });

                // Global discount nominal input - blur event
                $(document).on('blur', '#diskon-global-nominal', function() {
                    const numericValue = unformatRupiah($('#diskon-global-nominal').val()) || 0;

                    // If nominal is empty after blur, re-enable percentage
                    if (numericValue === 0) {
                        $('#diskon-global-persen').prop('disabled', false);
                    }
                });
            }
            // Function to initialize discount field states when page loads or new rows are added
            function initializeDiscountStates() {
                // Initialize item-level discount states
                $('#tabel-item tbody tr').each(function() {
                    const row = $(this);
                    const diskonPersen = parseFloat(row.find('.diskon-persen').val()) || 0;
                    const diskonNominal = unformatRupiah(row.find('.diskon-nominal-input').val()) || 0;

                    if (diskonPersen > 0) {
                        // If percentage has value, disable nominal
                        row.find('.diskon-nominal-input').prop('disabled', true);
                    } else if (diskonNominal > 0) {
                        // If nominal has value, disable percentage
                        row.find('.diskon-persen').prop('disabled', true);
                    }
                    // If both are empty, both should be enabled (default state)
                });

                // Initialize global discount states
                const globalPersen = parseFloat($('#diskon-global-persen').val()) || 0;
                const globalNominal = unformatRupiah($('#diskon-global-nominal').val()) || 0;

                if (globalPersen > 0) {
                    // If global percentage has value, disable global nominal
                    $('#diskon-global-nominal').prop('disabled', true);
                } else if (globalNominal > 0) {
                    // If global nominal has value, disable global percentage
                    $('#diskon-global-persen').prop('disabled', true);
                }
            }

            function disableGlobalDiscounts() {
                $('#diskon-global-persen').prop('disabled', true).val(0);
                $('#diskon-global-nominal').prop('disabled', true).val(formatRupiah(0, 2));
            }

            // Enhanced function to disable item discounts when global discounts are used
            function disableItemDiscounts() {
                $('#tabel-item tbody tr').each(function() {
                    // Disable and clear percentage discount
                    $(this).find('.diskon-persen').prop('disabled', true).val(0);

                    // Disable and clear nominal discount
                    $(this).find('.diskon-nominal-input').prop('disabled', true).val(formatRupiah(0, 2));

                    // Recalculate row total
                    calculateRowTotal($(this));
                });
            }

            // Enhanced function to enable item discounts and restore mutual exclusivity
            function enableItemDiscounts() {
                $('#tabel-item tbody tr').each(function() {
                    const row = $(this);

                    // Enable both fields first
                    row.find('.diskon-persen').prop('disabled', false);
                    row.find('.diskon-nominal-input').prop('disabled', false);

                    // Then check current values to maintain mutual exclusivity
                    const diskonPersen = parseFloat(row.find('.diskon-persen').val()) || 0;
                    const diskonNominal = unformatRupiah(row.find('.diskon-nominal-input').val()) || 0;

                    if (diskonPersen > 0) {
                        row.find('.diskon-nominal-input').prop('disabled', true);
                    } else if (diskonNominal > 0) {
                        row.find('.diskon-persen').prop('disabled', true);
                    }
                });
            }

            function checkAndEnableGlobalDiscounts() {
                let hasItemDiscount = false;

                $('#tabel-item tbody tr').each(function() {
                    const diskonPersen = parseFloat($(this).find('.diskon-persen').val()) || 0;
                    const diskonNominal = unformatRupiah($(this).find('.diskon-nominal-input').val()) || 0;

                    if (diskonPersen > 0 || diskonNominal > 0) {
                        hasItemDiscount = true;
                        return false; // break loop
                    }
                });

                if (!hasItemDiscount) {
                    $('#diskon-global-persen').prop('disabled', false);
                    $('#diskon-global-nominal').prop('disabled', false);
                }
            }

            function checkGlobalDiscountState() {
                let hasItemDiscount = false;
                $('#tabel-item tbody tr').each(function() {
                    const diskonPersen = parseFloat($(this).find('.diskon-persen').val()) || 0;
                    const diskonNominal = unformatRupiah($(this).find('.diskon-nominal-input').val()) || 0;
                    if (diskonPersen > 0 || diskonNominal > 0) {
                        hasItemDiscount = true;
                        return false;
                    }
                });

                if (!hasItemDiscount) {
                    $('#diskon-global-persen').prop('disabled', false);
                    $('#diskon-global-nominal').prop('disabled', false);
                }
            }

            function bindCalculationEvents() {
                $(document).on('input', '.qty-input, .harga-input', function() {
                    calculateRowTotal($(this).closest('tr'));
                    calculateGrandTotal();
                });

                $(document).on('input', '#ppn', function() {
                    let ppnValue = Math.max(0, Math.min(100, parseFloat($(this).val()) || 0));
                    $(this).val(ppnValue);

                    $(this).toggleClass('border-success', ppnValue > 0);
                    const ppnInfo = $(this).next('.ppn-info');

                    if (ppnValue > 0) {
                        if (!ppnInfo.length) {
                            $(this).after(
                                `<small class="text-success ppn-info">PPN ${ppnValue}% akan diterapkan</small>`
                            );
                        } else {
                            ppnInfo.text(`PPN ${ppnValue}% akan diterapkan`);
                        }
                    } else {
                        ppnInfo.remove();
                    }

                    calculateGrandTotal();
                });
            }

            function updateRowNumbers() {
                $('#tabel-item tbody tr').each(function(index) {
                    $(this).find('td:first').text((index + 1) + '.');
                });
            }

            function toggleDeleteButtons() {
                const totalRows = $('#tabel-item tbody tr').length;
                if (totalRows > 1) {
                    $('.hapus-row').show();
                } else {
                    $('.hapus-row').hide();
                }
            }

            bindCalculationEvents();
            bindDiscountEvents();
            toggleDeleteButtons();

            // Initialize calculations on page load
            $('#tabel-item tbody tr').each(function() {
                calculateRowTotal($(this));
            });
            calculateGrandTotal();
        });
    </script>
@endsection
