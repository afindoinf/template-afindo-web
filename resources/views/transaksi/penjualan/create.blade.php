@extends('layouts.app')

@section('title')
    Transaksi Penjualan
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

        #tabel-item td:nth-child(6) input,
        /* Qty */
        #tabel-item td:nth-child(8) input,
        /* Diskon % */
        #tabel-item td:nth-child(11) {
            /* Aksi */
            min-width: 60px;
        }

        #tabel-item td:nth-child(7) input,
        /* Harga */
        #tabel-item td:nth-child(9) input {
            /* Total */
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
                        <h5 class="mb-0">{{ isset($data) ? 'Edit' : 'Tambah' }} Transaksi Penjualan</h5>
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
                                            class="form-control" value="{{ @$data['TanggalTrans'] ?? date('Y-m-d') }}"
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
                                        <label class="form-label">Nama Member</label>
                                        <select name="IDPerson" class="form-control select2" data-allow-clear="true"
                                            required>
                                            <option value="">Pilih Member</option>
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
                                        <label class="form-label">Nomor Faktur Pajak</label>
                                        <input type="text" name="NoFakturPajak" class="form-control"
                                            value="{{ @$data['NoFakturPajak'] }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 offset-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Upload Faktur Pajak</label>
                                        <div class="input-group">
                                            <input type="file" name="faktur_pajak" class="form-control"
                                                accept=".pdf,.jpg,.jpeg,.png">
                                            @if (isset($data['FileFakturPajak']) && $data['FileFakturPajak'])
                                                <a href="{{ asset('storage/fakturpajak/' . $data['FileFakturPajak']) }}"
                                                    target="_blank" class="btn btn-outline-primary">
                                                    <i class="bx bx-cloud-download"></i>
                                                </a>
                                            @endif
                                        </div>
                                        @if (isset($data['FileFakturPajak']) && $data['FileFakturPajak'])
                                            <small class="text-muted">File saat ini: {{ $data['FileFakturPajak'] }}</small>
                                        @endif
                                        <small class="form-text text-muted">Format yang diizinkan: PDF, JPG, JPEG, PNG.
                                            Maksimal 2MB.</small>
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
                                                    <th style="display: none;">Stok</th>
                                                    <th>Qty</th>
                                                    <th>Harga (@)</th>
                                                    <th>Diskon (%)</th>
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
                                                                            data-exp="{{ $barang['TglExp'] }}"
                                                                            data-batch="{{ $barang['KodeBatch'] }}"
                                                                            data-konversi="{{ $barang['Konversi'] }}"
                                                                            data-harga="{{ $barang['HargaJual'] }}"
                                                                            data-hpp="{{ $barang['NilaiHPP'] }}"
                                                                            data-satuan="{{ $barang['IDSatuan'] }}"
                                                                            data-stok="{{ $barang['StokTersedia'] ?? 0 }}"
                                                                            data-diskon='@json($barang['diskon_list'] ?? [])'
                                                                            {{ $item['IDBarang'] == $barang['IDBarang'] && $item['KodeBatch'] == $barang['KodeBatch'] ? 'selected' : '' }}>
                                                                            {{ $barang['KodeBatch'] . ' - ' . $barang['NamaBarang'] . ' - ' . $barang['IDSatuan'] }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                <input type="hidden" name="IDSatuan[]" class="form-satuan"
                                                                    value="{{ $item['IDSatuan'] ?? '' }}">
                                                                <input type="hidden" name="Konversi[]"
                                                                    class="form-konversi"
                                                                    value="{{ $item['Konversi'] ?? 1 }}">
                                                                <input type="hidden" name="NilaiHPP[]"
                                                                    class="form-nilai-hpp"
                                                                    value="{{ $item['NilaiHPP'] ?? 0 }}">
                                                            </td>
                                                            <td><input type="text" name="KodeBatch[]"
                                                                    class="form-control" placeholder="Kode Batch"
                                                                    value="{{ $item['KodeBatch'] ?? '' }}" readonly></td>
                                                            <td><input type="text" name="TglExp[]"
                                                                    class="form-control" placeholder="Exp"
                                                                    value="{{ $item['TglExp'] ? \Carbon\Carbon::parse($item['TglExp'])->format('d/m/Y') : '' }}"
                                                                    readonly></td>
                                                            <td style="display: none;"><span
                                                                    class="stok-tersedia text-info font-weight-bold">{{ $item['StokTersedia'] ?? 0 }}</span>
                                                            </td>
                                                            <td><input type="number" name="QtyKredit[]"
                                                                    class="form-control qty-input" step="1"
                                                                    min="1" value="{{ $item['QtyKredit'] ?? 1 }}"
                                                                    required></td>
                                                            <td><input type="number" name="HargaNormal[]"
                                                                    class="form-control harga-input" step="0.01"
                                                                    min="0"
                                                                    value="{{ $item['HargaNormal'] ?? 0 }}" required></td>
                                                            <td><input type="number" name="DiskonProsen[]"
                                                                    class="form-control diskon-persen" step="0.01"
                                                                    min="0" max="100"
                                                                    value="{{ $item['DiskonProsen'] ?? 0 }}" readonly>
                                                                <input type="hidden" name="DiskonNominal[]"
                                                                    class="form-control diskon-nominal"
                                                                    value="{{ $item['DiskonNominal'] ?? 0 }}">
                                                                <input type="hidden" name="HargaJadi[]"
                                                                    class="harga-jadi-hidden"
                                                                    value="{{ ($item['QtyKredit'] ?? 1) * ($item['HargaNormal'] ?? 0) }}">
                                                            </td>
                                                            <td><input type="number" name="Total[]"
                                                                    class="form-control total-item"
                                                                    value="{{ $item['Total'] ?? 0 }}" readonly></td>
                                                            <td class="text-center">
                                                                <a href="#" class="text-danger hapus-row"
                                                                    style="font-size: 18px;">
                                                                    <i class="bx bx-trash"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-md-12 mt-2">
                                        <button type="button" class="btn btn-primary" id="tambah-item"
                                            style="width: 100%;">
                                            <i class="bx bx-plus"></i> Tambah Item
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Hidden diskon global fields -->
                            <div class="row mt-4" style="display: none;">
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
                                        <input type="number" name="DiskonGlobalNominal" id="diskon-global-nominal"
                                            class="form-control" value="{{ @$data['DiskonGlobalNominal'] ?? 0 }}"
                                            step="0.01" min="0" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Metode Pembayaran</label>
                                        <select name="MetodeBayar" class="form-control select2" data-allow-clear="true"
                                            required>
                                            <option value="">-- Pilih Metode Pembayaran --</option>
                                            <option value="COD" {{ @$data['MetodeBayar'] == 'COD' ? 'selected' : '' }}>
                                                COD
                                            </option>
                                            <option value="KREDIT"
                                                {{ @$data['MetodeBayar'] == 'KREDIT' ? 'selected' : '' }}>
                                                KREDIT
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6" id="diskon-cod-section" style="display: none;">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Diskon COD (%)</label>
                                        <input type="number" name="ProsenDiskonCOD" id="prosen-diskon-cod"
                                            class="form-control"
                                            value="{{ @$data['ProsenDiskonCOD'] ?? ($ProsenDiskonCOD ?? 0) }}"
                                            step="0.01" min="0" max="100"
                                            placeholder="Persentase diskon COD">
                                        <small class="form-text text-muted">Persentase diskon untuk pembayaran COD</small>

                                        <!-- Hidden nominal field -->
                                        <input type="hidden" name="DiskonCOD" id="diskon-cod"
                                            value="{{ @$data['DiskonCOD'] ?? 0 }}">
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
                                            value="{{ @$data['PPNProsen'] ?? ($PPNProsen ?? 0) }}" step="0.01"
                                            min="0" max="100" placeholder="Masukkan persentase PPN (0-100)"
                                            data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="PPN akan dihitung otomatis untuk setiap item">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Total Penjualan</label>
                                        <input type="number" name="TotalTagihan" id="total-belanja"
                                            class="form-control" value="{{ @$data['TotalTagihan'] ?? 0 }}"
                                            step="0.01" readonly required>
                                    </div>
                                </div>
                            </div>

                            <!-- Hidden fields untuk perhitungan total -->
                            <input type="hidden" name="TotalHarga" id="total-harga" value="0">
                            <input type="hidden" name="TotalSetelahDiskon" id="total-setelah-diskon" value="0">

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
    <script src="{{ asset('assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Initialize components
            initializeComponents();

            // Initialize data untuk edit mode
            initializeEditData();

            // Auto generate kode untuk tambah data
            autoGenerateKode();

            // Bind event handlers
            bindEventHandlers();

            // Initialize form state
            initializeFormState();
        });

        /**
         * Initialize komponen-komponen form
         */
        function initializeComponents() {
            $('.select2').select2({
                placeholder: 'Pilih Opsi',
                allowClear: true
            });

            flatpickr('#TanggalTrans', {
                dateFormat: 'd-m-Y',
                defaultDate: 'today'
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

            $('.select-barang').select2({
                placeholder: '--Pilih Barang--',
                allowClear: true
            });

            $('[data-bs-toggle="tooltip"]').each(function() {
                new bootstrap.Tooltip(this);
            });

            // Initialize PPN info
            const initialPPN = parseFloat($('#ppn').val()) || 0;
            if (initialPPN > 0) {
                $('#ppn').addClass('border-success');
                $('#ppn').after(`<small class="text-success ppn-info">PPN ${initialPPN}% akan diterapkan</small>`);
                $('#ppn').trigger('input');
            }
        }

        /**
         * Initialize data untuk mode edit
         */
        function initializeEditData() {
            @if (isset($data['IDPerson']) && $data['IDPerson'])
                setTimeout(function() {
                    $('select[name="IDPerson"]').val('{{ $data['IDPerson'] }}').trigger('change');
                }, 100);
            @endif

            // Initialize data untuk edit item
            @if (isset($itemList) && count($itemList) > 0)
                $('#tabel-item tbody tr').each(function() {
                    const row = $(this);
                    const selectBarang = row.find('.select-barang');
                    const selectedOption = selectBarang.find('option:selected');

                    if (selectedOption.length > 0) {
                        const diskonList = selectedOption.data('diskon') || [];
                        const stokTersedia = selectedOption.data('stok') || 0;

                        row.data('diskon-list', diskonList);
                        row.data('stok-tersedia', stokTersedia);

                        updateDiscountBasedOnQuantity(row);
                        calculateRowTotal(row);
                    }
                });
            @endif

            // Initialize metode bayar COD untuk edit
            @if (isset($data['MetodeBayar']) && $data['MetodeBayar'] == 'COD')
                $('#diskon-cod-section').show();
                setTimeout(function() {
                    calculateCODDiscount();
                }, 100);
            @endif
        }

        /**
         * Auto generate kode untuk data baru
         */
        function autoGenerateKode() {
            @if (!isset($data))
                $.ajax({
                    url: '{{ url('transaksi-penjualan/generate-kode') }}',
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
        }

        /**
         * Bind semua event handlers
         */
        function bindEventHandlers() {
            // Event handler untuk metode bayar
            $('select[name="MetodeBayar"]').on('change', function() {
                handleMetodeBayarChange($(this).val());
            });

            // Event handler untuk input qty dan harga
            $(document).on('input', '.qty-input, .harga-input', function() {
                handleItemInputChange($(this));
            });

            // Event handler untuk PPN
            $(document).on('input', 'input[name="PPNProsen"]', function() {
                handlePPNChange();
            });

            // Event handler untuk ProsenDiskonCOD
            $(document).on('input', '#prosen-diskon-cod', function() {
                calculateCODDiscount();
                calculateGrandTotal();
            });

            // Event handler untuk select barang
            $(document).on('change', '.select-barang', function() {
                handleBarangChange($(this));
            });

            // Event handler untuk tombol tambah item
            $('#tambah-item').click(function() {
                addNewRow();
            });

            // Event handler untuk hapus item
            $(document).on('click', '.hapus-row', function(e) {
                handleDeleteRow(e, $(this));
            });

            // Event handler untuk form submit
            $('#form-input').on('submit', function(e) {
                handleFormSubmit(e, $(this));
            });

            // Event handler untuk diskon global (hidden)
            bindDiscountEvents();
        }

        /**
         * Initialize form state
         */
        function initializeFormState() {
            // Tambah row baru jika tidak ada item
            @if (!isset($data) || !$itemList || count($itemList) == 0)
                addNewRow();
            @endif

            checkGlobalDiscountState();
            checkItemDiscountState();
        }

        /**
         * Handle perubahan metode bayar
         */
        function handleMetodeBayarChange(selectedMethod) {
            if (selectedMethod === 'COD') {
                // Tampilkan section diskon COD dan hitung otomatis
                $('#prosen-diskon-cod').val('{{ @$data['ProsenDiskonCOD'] ?? ($ProsenDiskonCOD ?? 0) }}');
                $('#diskon-cod-section').show();
                calculateCODDiscount();
                calculateGrandTotal();
            } else {
                // Sembunyikan section diskon COD dan reset nilai
                $('#diskon-cod-section').hide();
                $('#diskon-cod').val(0);
                $('#prosen-diskon-cod').val(0);
                // Hitung ulang total tanpa diskon COD
                calculateGrandTotal();
            }
        }

        /**
         * Handle perubahan input qty/harga pada item
         */
        function handleItemInputChange(element) {
            const row = element.closest('tr');

            // Validasi qty tidak melebihi stok
            if (element.hasClass('qty-input')) {
                const qty = parseFloat(element.val()) || 0;
                const stokTersedia = parseFloat(row.data('stok-tersedia')) || 0;

                if (qty > stokTersedia) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan!',
                        text: `Qty tidak boleh melebihi stok tersedia (${stokTersedia})`,
                        confirmButtonText: 'OK'
                    });
                    element.val(stokTersedia);
                    element.focus();
                }
            }

            // Update diskon dan total
            updateDiscountBasedOnQuantity(row);
            calculateRowTotal(row);
            
            // Hitung ulang diskon COD jika metode bayar COD
            const metodeBayar = $('select[name="MetodeBayar"]').val();
            if (metodeBayar === 'COD') {
                calculateCODDiscount();
            }
            
            checkGlobalDiscountState();
        }

        /**
         * Handle perubahan PPN
         */
        function handlePPNChange() {
            $('#tabel-item tbody tr').each(function() {
                calculateRowTotal($(this));
            });
            
            // Hitung ulang diskon COD jika metode bayar COD
            const metodeBayar = $('select[name="MetodeBayar"]').val();
            if (metodeBayar === 'COD') {
                calculateCODDiscount();
            }
        }

        /**
         * Handle perubahan pilihan barang
         */
        function handleBarangChange(selectElement) {
            const selectedOption = selectElement.find('option:selected');
            const row = selectElement.closest('tr');

            // Ambil data dari option yang dipilih
            const hargaBeli = selectedOption.data('harga') || 0;
            const konversi = selectedOption.data('konversi') || 1;
            const idSatuan = selectedOption.data('satuan') || '';
            const diskonList = selectedOption.data('diskon') || [];
            const kodeBatch = selectedOption.data('batch') || '';
            const tglExp = selectedOption.data('exp') || '';
            const stokTersedia = selectedOption.data('stok') || 0;
            const nilaiHPP = selectedOption.data('hpp') || 0;

            // Update field-field tersembunyi dan tampilan
            row.find('.harga-input').val(hargaBeli);
            row.find('.form-konversi').val(konversi);
            row.find('.form-satuan').val(idSatuan);
            row.find('.form-nilai-hpp').val(nilaiHPP);
            row.find('input[name="KodeBatch[]"]').val(kodeBatch);
            row.find('input[name="TglExp[]"]').val(tglExp);
            row.find('.stok-tersedia').text(stokTersedia);

            // Set data untuk row
            row.data('diskon-list', diskonList);
            row.data('stok-tersedia', stokTersedia);

            // Update kalkulasi
            updateDiscountBasedOnQuantity(row);
            calculateRowTotal(row);
            calculateGrandTotal();
            
            // Hitung ulang diskon COD jika metode bayar COD
            const metodeBayar = $('select[name="MetodeBayar"]').val();
            if (metodeBayar === 'COD') {
                calculateCODDiscount();
            }
        }

        /**
         * Handle delete row
         */
        function handleDeleteRow(e, element) {
            e.preventDefault();
            const row = element.closest('tr');

            Swal.fire({
                title: 'Hapus Item?',
                text: 'Apakah Anda yakin ingin menghapus item ini?',
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    row.remove();
                    updateRowNumbers();
                    toggleDeleteButtons();
                    calculateGrandTotal();
                    
                    // Hitung ulang diskon COD jika metode bayar COD
                    const metodeBayar = $('select[name="MetodeBayar"]').val();
                    if (metodeBayar === 'COD') {
                        calculateCODDiscount();
                    }
                    
                    checkGlobalDiscountState();
                }
            });
        }

        /**
         * Handle form submit
         */
        function handleFormSubmit(e, form) {
            e.preventDefault();

            // Enable semua input yang disabled
            form.find('input:disabled').prop('disabled', false);

            const submitBtn = form.find('button[type="submit"]');
            const originalText = submitBtn.text();

            // Disable button dan ubah text
            submitBtn.prop('disabled', true).html(
                '<i class="bx bx-loader-alt bx-spin"></i> Menyimpan...'
            );

            const formData = new FormData(form[0]);

            $.ajax({
                url: '{{ url('transaksi-penjualan/store') }}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.status) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: response.message || 'Data transaksi penjualan berhasil disimpan!',
                            confirmButtonText: 'OK'
                        }).then(function() {
                            window.location.href = '{{ url('transaksi-penjualan') }}';
                        });
                    } else {
                        submitBtn.prop('disabled', false).text(originalText);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: response.message || 'Terjadi kesalahan saat menyimpan data'
                        });
                    }
                },
                error: function(xhr) {
                    submitBtn.prop('disabled', false).text(originalText);
                    let message = 'Terjadi kesalahan saat menyimpan data';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;
                        const errorMessages = Object.values(errors).flat();
                        message = errorMessages.join('\n');
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: message
                    });
                }
            });
        }

        /**
         * Membuat template row baru untuk item
         */
        function createNewRowTemplate(rowNumber) {
            return `
                <tr>
                    <td class="text-center">${rowNumber}.</td>
                    <td>
                        <select name="IDBarang[]" class="form-control select-barang" required>
                            <option value="">--Pilih Barang--</option>
                            @foreach ($barangList as $barang)
                                <option value="{{ $barang['IDBarang'] }}"
                                        data-exp="{{ date('Y-m-d', strtotime($barang['TglExp'])) }}"
                                        data-batch="{{ $barang['KodeBatch'] }}"
                                        data-konversi="{{ $barang['Konversi'] }}"
                                        data-harga="{{ $barang['HargaJual'] }}"
                                        data-hpp="{{ $barang['NilaiHPP'] }}"
                                        data-satuan="{{ $barang['IDSatuan'] }}"
                                        data-stok="{{ $barang['StokTersedia'] ?? 0 }}"
                                        data-diskon='@json($barang['diskon_list'] ?? [])'>
                                    {{ $barang['KodeBatch'] . ' - ' . $barang['NamaBarang'] . ' - ' . $barang['IDSatuan'] }}
                                </option>
                            @endforeach
                        </select>
                        <input type="hidden" name="IDSatuan[]" class="form-satuan" value="">
                        <input type="hidden" name="Konversi[]" class="form-konversi" value="">
                        <input type="hidden" name="NilaiHPP[]" class="form-nilai-hpp" value="">
                    </td>
                    <td><input type="text" name="KodeBatch[]" class="form-control" placeholder="Kode Batch" readonly></td>
                    <td><input type="text" name="TglExp[]" class="form-control" placeholder="Exp" readonly></td>
                    <td style="display: none;"><span class="stok-tersedia text-info font-weight-bold">0</span></td>
                    <td><input type="number" name="QtyKredit[]" class="form-control qty-input" step="1" min="1" value="1" required></td>
                    <td><input type="number" name="HargaNormal[]" class="form-control harga-input" step="0.01" min="0" value="0" required></td>
                    <td><input type="number" name="DiskonProsen[]" class="form-control diskon-persen" step="0.01" min="0" max="100" value="0" readonly>
                        <input type="hidden" name="DiskonNominal[]" class="form-control diskon-nominal" value="0">
                        <input type="hidden" name="HargaJadi[]" class="harga-jadi-hidden" value="0">
                    </td>
                    <td><input type="number" name="Total[]" class="form-control total-item" readonly></td>
                    <td class="text-center">
                        <a href="#" class="text-danger hapus-row" style="font-size: 18px;">
                            <i class="bx bx-trash"></i>
                        </a>
                    </td>
                </tr>
            `;
        }

        /**
         * Initialize komponen pada row baru
         */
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

        /**
         * Tambah row baru ke tabel item
         */
        function addNewRow() {
            const newRow = $(createNewRowTemplate(rowCounter));
            $('#tabel-item tbody').append(newRow);
            initializeRowComponents(newRow);
            rowCounter++;
            updateRowNumbers();
            toggleDeleteButtons();
            checkItemDiscountState();
        }

        /**
         * Update nomor urut row
         */
        function updateRowNumbers() {
            $('#tabel-item tbody tr').each(function(index) {
                $(this).find('td:first').text((index + 1) + '.');
            });
        }

        /**
         * Toggle tombol delete berdasarkan jumlah row
         */
        function toggleDeleteButtons() {
            const rowCount = $('#tabel-item tbody tr').length;
            if (rowCount <= 1) {
                $('.hapus-row').hide();
            } else {
                $('.hapus-row').show();
            }
        }

        /**
         * Update diskon berdasarkan quantity
         */
        function updateDiscountBasedOnQuantity(row) {
            const qty = parseFloat(row.find('.qty-input').val()) || 0;
            const diskonList = row.data('diskon-list') || [];
            let diskonPersen = 0;

            // Cari diskon yang sesuai dengan quantity
            for (let i = 0; i < diskonList.length; i++) {
                const diskon = diskonList[i];
                const jumlahBawah = parseInt(diskon.JumlahBawah) || 0;
                const jumlahAtas = diskon.JumlahAtas ? parseInt(diskon.JumlahAtas) : null;
                const isSeterusnya = parseInt(diskon.IsSeterusnya) || 0;

                // Jika adalah diskon seterusnya
                if (jumlahAtas === null && isSeterusnya === 1) {
                    if (qty >= jumlahBawah) {
                        diskonPersen = parseFloat(diskon.ProsenDiskon) || 0;
                    }
                }
                // Jika ada batas atas
                else if (jumlahAtas !== null) {
                    if (qty >= jumlahBawah && qty <= jumlahAtas) {
                        diskonPersen = parseFloat(diskon.ProsenDiskon) || 0;
                        break; // Keluar dari loop karena sudah ketemu
                    }
                }
            }

            row.find('.diskon-persen').val(diskonPersen);
        }

        /**
         * Hitung total per row item
         */
        function calculateRowTotal(row) {
            const qty = parseFloat(row.find('.qty-input').val()) || 0;
            const harga = parseFloat(row.find('.harga-input').val()) || 0;
            const diskonPersen = Math.min(parseFloat(row.find('.diskon-persen').val()) || 0, 100);

            // Validasi input negatif
            if (qty < 0 || harga < 0) {
                row.find('.total-item').val('0.00');
                row.find('.total-ppn').val('0.00');
                row.find('.diskon-nominal').val('0.00');
                return;
            }

            // Aturan perhitungan sesuai permintaan:
            // HargaJadi[] = QtyKredit * HargaNormal[]
            const hargaJadi = qty * harga;

            // DiskonNominal[] = (DiskonProsen[] * HargaJadi[] / 100)
            const diskonNominal = hargaJadi * (diskonPersen / 100);

            // Total[] = HargaJadi[] - DiskonNominal[]
            const total = Math.max(hargaJadi - diskonNominal, 0);

            // Update field-field
            row.find('.total-item').val(total.toFixed(2));
            row.find('.diskon-nominal').val(diskonNominal.toFixed(2));
            row.find('.total-ppn').val(hargaJadi.toFixed(2));

            // Simpan HargaJadi ke field tersembunyi untuk keperluan perhitungan
            if (!row.find('.harga-jadi-hidden').length) {
                row.append('<input type="hidden" name="HargaJadi[]" class="harga-jadi-hidden" value="' + hargaJadi.toFixed(
                    2) + '">');
            } else {
                row.find('.harga-jadi-hidden').val(hargaJadi.toFixed(2));
            }

            // Trigger perhitungan grand total
            calculateGrandTotal();

            return total;
        }

        /**
         * Hitung grand total keseluruhan
         */
        function calculateGrandTotal() {
            let totalHarga = 0; // SUM(HargaJadi[])
            let totalDiskonNominal = 0; // SUM(DiskonNominal[])

            // Hitung total dari semua item
            $('#tabel-item tbody tr').each(function() {
                const hargaJadiItem = parseFloat($(this).find('.harga-jadi-hidden').val()) || 0; // HargaJadi[]
                const diskonNominalItem = parseFloat($(this).find('.diskon-nominal').val()) || 0; // DiskonNominal[]

                totalHarga += hargaJadiItem;
                totalDiskonNominal += diskonNominalItem;
            });

            // Hitung diskon COD jika metode bayar COD
            const metodeBayar = $('select[name="MetodeBayar"]').val();
            let diskonCOD = 0;
            if (metodeBayar === 'COD') {
                calculateCODDiscount();
                diskonCOD = parseFloat($('#diskon-cod').val()) || 0;
            }

            // TotalSetelahDiskon = TotalHarga - (SUM(DiskonNominal[]) + DiskonCOD)
            const totalSetelahDiskon = Math.max(totalHarga - (totalDiskonNominal + diskonCOD), 0);

            // Hitung PPN
            const ppnPersen = parseFloat($('#ppn').val()) || 0;
            const nominalPPN = totalSetelahDiskon * (ppnPersen / 100);

            // TotalTagihan = TotalSetelahDiskon + PPNNominal
            const totalTagihan = totalSetelahDiskon + nominalPPN;

            // Update hidden fields
            $('#total-harga').val(totalHarga.toFixed(2));
            $('#total-setelah-diskon').val(totalSetelahDiskon.toFixed(2));

            // Update field total belanja
            $('#total-belanja').val(totalTagihan.toFixed(2));
        }

        /**
         * Hitung diskon COD otomatis
         */
        function calculateCODDiscount() {
            // Hitung TotalHarga (SUM dari Total[] setelah diskon item)
            let totalHarga = 0;

            $('#tabel-item tbody tr').each(function() {
                const totalItem = parseFloat($(this).find('.total-item').val()) || 0;
                totalHarga += totalItem;
            });

            // Ambil persentase diskon COD dari input field
            const prosenDiskonCOD = parseFloat($('#prosen-diskon-cod').val()) || 0;

            // Hitung nominal diskon COD berdasarkan TotalHarga
            const nominalDiskonCOD = totalHarga * (prosenDiskonCOD / 100);

            // Set nilai ke input diskon COD (hidden)
            $('#diskon-cod').val(nominalDiskonCOD.toFixed(2));
        }

        /**
         * Bind event untuk diskon global (hidden fields)
         */
        function bindDiscountEvents() {
            $(document).on('input', '#diskon-global-persen', function() {
                const value = parseFloat($(this).val()) || 0;
                const nominalInput = $('#diskon-global-nominal');

                nominalInput.prop('disabled', value > 0).val(value > 0 ? 0 : nominalInput.val());
                calculateGrandTotal();
                checkItemDiscountState();
            });

            $(document).on('input', '#diskon-global-nominal', function() {
                const value = parseFloat($(this).val()) || 0;
                const persenInput = $('#diskon-global-persen');

                persenInput.prop('disabled', value > 0).val(value > 0 ? 0 : persenInput.val());
                calculateGrandTotal();
                checkItemDiscountState();
            });
        }

        /**
         * Check status diskon global berdasarkan diskon item
         */
        function checkGlobalDiscountState() {
            let hasItemDiscount = false;

            // Cek apakah ada item yang memiliki diskon
            $('#tabel-item tbody tr').each(function() {
                const diskonPersen = parseFloat($(this).find('.diskon-persen').val()) || 0;
                if (diskonPersen > 0) {
                    hasItemDiscount = true;
                    return false; // Break loop
                }
            });

            // Disable diskon global jika ada diskon item
            if (hasItemDiscount) {
                $('#diskon-global-persen').prop('disabled', true).val(0);
                $('#diskon-global-nominal').prop('disabled', true).val(0);
            } else {
                $('#diskon-global-persen').prop('disabled', false);
                $('#diskon-global-nominal').prop('disabled', false);
            }
        }

        /**
         * Check status diskon item berdasarkan diskon global
         */
        function checkItemDiscountState() {
            const globalPersen = parseFloat($('#diskon-global-persen').val()) || 0;
            const globalNominal = parseFloat($('#diskon-global-nominal').val()) || 0;
            const hasGlobalDiscount = globalPersen > 0 || globalNominal > 0;

            // Reset diskon item jika ada diskon global, atau update berdasarkan qty
            $('#tabel-item tbody tr').each(function() {
                if (hasGlobalDiscount) {
                    $(this).find('.diskon-persen').val(0);
                    calculateRowTotal($(this));
                } else {
                    updateDiscountBasedOnQuantity($(this));
                    calculateRowTotal($(this));
                }
            });
            
            // Hitung ulang diskon COD jika metode bayar COD
            const metodeBayar = $('select[name="MetodeBayar"]').val();
            if (metodeBayar === 'COD') {
                calculateCODDiscount();
            }
        }

        // Variable untuk counter row
        let rowCounter = 1;
    </script>
@endsection
