@extends('layouts.app')

@section('title')
    Detail Monitoring Pesanan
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

        /* Total + PPN - Hide columns */
        #tabel-item th:nth-child(8),
        #tabel-item td:nth-child(8),
        #tabel-realisasi th:nth-child(7),
        #tabel-realisasi td:nth-child(7),
        #tabel-realisasi-readonly th:nth-child(7),
        #tabel-realisasi-readonly td:nth-child(7) {
            display: none;
        }

        /* Custom text alignment classes */
        .text-right {
            text-align: right !important;
        }

        .text-center {
            text-align: center !important;
        }

        .text-left {
            text-align: left !important;
        }
    </style>
@endpush

@section('content')
    <section>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Detail Monitoring Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <form class="form" id="form-monitoring-pesanan" enctype="multipart/form-data">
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
                                        <label class="form-label">Metode Bayar</label>
                                        <input type="text" class="form-control readonly-input"
                                            value="{{ $data['MetodeBayar'] ?? '' }}" readonly>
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

                            {{-- Barang pesanan --}}
                            <div class="form-body mt-4">
                                <div class="row">
                                    <div class="col-md-12 mb-2">
                                        <h5 class="mb-1">Item Pesanan</h5>
                                    </div>
                                    <div class="col-md-12 table-responsive text-nowrap">
                                        <table class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Nama Barang</th>
                                                    <th>Satuan</th>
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
                                                            <td class="text-right">{{ $item['QtyOrder'] }}</td>
                                                            <td class="text-right">
                                                                {{ displayNominal($item['HargaNormal']) }}</td>
                                                            <td class="text-right">{{ $item['DiskonProsen'] }}</td>
                                                            <td class="text-right">{{ displayNominal($item['Total']) }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @if ($data['StatusTrans'] == 'ORDER')
                                <div class="form-body mt-4">
                                    <div class="row">
                                        <div class="col-md-12 mb-2">
                                            <h5 class="mb-1">Item Realisasi</h5>
                                        </div>
                                        <div class="col-md-12 table-responsive text-nowrap">
                                            <table class="table table-bordered" id="tabel-item">
                                                <thead>
                                                    <tr>
                                                        <th>No.</th>
                                                        <th>Nama Barang</th>
                                                        <th>Kode Batch</th>
                                                        <th>Exp</th>
                                                        <th>Stok</th>
                                                        <th>Qty</th>
                                                        <th>Harga (@)</th>
                                                        <th>Diskon (%)</th>
                                                        <th>Total</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table-border-bottom-0">
                                                    @if (isset($itemRealisasi))
                                                        @foreach ($itemRealisasi as $i => $item)
                                                            <tr>
                                                                <td class="text-center">{{ $i + 1 }}.</td>
                                                                <td>
                                                                    <select name="IDBarang[]"
                                                                        class="form-control select-barang" required>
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
                                                                                {{ $item['IDBarang'] == $barang['IDBarang'] && $item['KodeBatch'] == $barang['KodeBatch'] ? 'selected' : '' }}>
                                                                                {{ $barang['KodeBatch'] . ' - ' . $barang['NamaBarang'] . ' - ' . $barang['IDSatuan'] }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                    <input type="hidden" name="IDSatuan[]"
                                                                        class="form-satuan"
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
                                                                        value="{{ $item['KodeBatch'] ?? '' }}" readonly>
                                                                </td>
                                                                <td><input type="text" name="TglExp[]"
                                                                        class="form-control" placeholder="Exp"
                                                                        value="{{ $item['TglExp'] ? \Carbon\Carbon::parse($item['TglExp'])->format('d/m/Y') : '' }}"
                                                                        readonly></td>
                                                                <td class="text-center"><span
                                                                        class="stok-tersedia text-info font-weight-bold">{{ $item['StokTersedia'] ?? 0 }}</span>
                                                                </td>
                                                                <td><input type="number" name="QtyKredit[]"
                                                                        class="form-control qty-input" step="1"
                                                                        min="1"
                                                                        value="{{ $item['QtyKredit'] ?? 1 }}" required>
                                                                </td>
                                                                <td>
                                                                    <input type="text"
                                                                        class="form-control harga-display" readonly>
                                                                    <input type="hidden" name="HargaNormal[]"
                                                                        class="harga-input"
                                                                        value="{{ $item['HargaNormal'] ?? 0 }}">
                                                                </td>
                                                                <td><input type="number" name="DiskonProsen[]"
                                                                        class="form-control diskon-persen" step="0.01"
                                                                        min="0" max="100"
                                                                        value="{{ $item['DiskonProsen'] ?? 0 }}" readonly>
                                                                </td>
                                                                <input type="hidden" name="DiskonNominal[]"
                                                                    class="form-control diskon-nominal"
                                                                    value="{{ $item['DiskonNominal'] ?? 0 }}">
                                                                <td>
                                                                    <input type="text"
                                                                        class="form-control total-display" readonly>
                                                                    <input type="hidden" name="Total[]"
                                                                        class="total-item"
                                                                        value="{{ $item['Total'] ?? 0 }}">
                                                                </td>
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
                            @endif
                            @if ($data['StatusTrans'] != 'ORDER')
                                <div class="form-body mt-4">
                                    <div class="row">
                                        <div class="col-md-12 mb-2">
                                            <h5 class="mb-1">Item
                                                @php
                                                    $statusSteps = getOrderStatusSteps();
                                                    $currentIndex = array_search($data['StatusTrans'], $statusSteps);
                                                    $nextStatus =
                                                        $currentIndex !== false &&
                                                        $currentIndex < count($statusSteps) - 1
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
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if ($data['MetodeBayar'] == 'COD')
                                <div class="row mt-4">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Diskon COD (%)</label>
                                            <input type="number" name="ProsenDiskonCOD"
                                                class="form-control readonly-input"
                                                value="{{ $data['ProsenDiskonCOD'] ?? 0 }}" step="0.01"
                                                min="0" max="100" readonly>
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
                                            class="form-control readonly-input"
                                            value="{{ displayNominal($data['TotalTagihan'] ?? 0) }}" readonly required>
                                    </div>
                                </div>
                            </div>

                            {{-- Hidden fields for calculation --}}
                            <input type="hidden" name="TotalHarga" id="total-harga"
                                value="{{ $data['TotalHarga'] ?? 0 }}">
                            <input type="hidden" name="TotalSetelahDiskon" id="total-setelah-diskon"
                                value="{{ $data['TotalSetelahDiskon'] ?? 0 }}">
                    </div>

                    <div class="form-actions right m-4" style="text-align: right;">
                        <button type="button" class="btn btn-secondary" onclick="history.back()">Kembali</button>

                        @if ($data['StatusTrans'] == 'ORDER')
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-check"></i> Verifikasi Pesanan
                            </button>
                        @endif
                    </div>
                    </form>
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
        let rowCounter = {{ count($itemList) + 1 }};
        const itemListData = @json($itemList ?? []);
        // Buat mapping untuk mudah mengakses QtyOrder berdasarkan IDBarang
        const qtyOrderMapping = {};
        itemListData.forEach(item => {
            qtyOrderMapping[item.IDBarang] = item.QtyOrder;
        });

        $(document).ready(function() {
            @if (!isset($data) || empty($data['KodeManual']))
                $.ajax({
                    url: '{{ url('monitoring-pesanan/generate-kode') }}',
                    type: 'GET',
                    success: function(response) {
                        if (response.success) {
                            $('input[name="KodeManual"]').val(response.kode);
                        }
                    }
                });
            @endif

            // Initialize select2
            $('.select2, .select-barang').select2({
                placeholder: 'Pilih barang',
                allowClear: false,
                width: '100%'
            });

            const metodeBayar = $('select[name="MetodeBayar"]').val() || '{{ $data['MetodeBayar'] ?? '' }}';
            if (metodeBayar === 'COD') {
                $('.diskon-cod-section').show();
            } else {
                $('.diskon-cod-section').hide();
            }

            function createNewRowTemplate(rowNumber) {
                return `
                <tr>
                    <td class="text-center">${rowNumber}.</td>
                    <td>
                        <select name="IDBarang[]" class="form-control select-barang" required>
                            <option value="">--Pilih Barang--</option>
                            @foreach ($barangList as $barang)
                                <option value="{{ $barang['IDBarang'] }}"
                                        data-exp="{{ $barang['TglExp'] }}"
                                        data-batch="{{ $barang['KodeBatch'] }}"
                                        data-konversi="{{ $barang['Konversi'] }}"
                                        data-harga="{{ $barang['HargaJual'] }}"
                                        data-hpp="{{ $barang['NilaiHPP'] }}"
                                        data-satuan="{{ $barang['IDSatuan'] }}"
                                        data-stok="{{ $barang['StokTersedia'] ?? 0 }}">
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
                    <td class="text-center"><span class="stok-tersedia text-info font-weight-bold">0</span></td>
                    <td><input type="number" name="QtyKredit[]" class="form-control qty-input" step="1" min="1" value="1" required></td>
                    <td>
                        <input type="text" class="form-control harga-display" readonly>
                        <input type="hidden" name="HargaNormal[]" class="harga-input" value="0">
                    </td>
                    <td><input type="number" name="DiskonProsen[]" class="form-control diskon-persen" step="0.01" min="0" max="100" value="0" readonly></td>
                    <input type="hidden" name="DiskonNominal[]" class="form-control diskon-nominal" value="0">
                    <td>
                        <input type="text" class="form-control total-display" readonly>
                        <input type="hidden" name="Total[]" class="total-item" value="0">
                    </td>
                    <td class="text-center">
                        <a href="#" class="text-danger hapus-row" style="font-size: 18px;">
                            <i class="bx bx-trash"></i>
                        </a>
                    </td>
                </tr>
            `;
            }

            function initializeRowComponents(row) {
                row.find('.select-barang').select2({
                    placeholder: '--Pilih Barang--',
                    allowClear: false,
                    width: '100%'
                });

                row.find('.flatpickr').flatpickr({
                    dateFormat: 'd/m/Y',
                    allowInput: true
                });
            }

            function updateRowNumbers() {
                $('#tabel-item tbody tr').each(function(index) {
                    $(this).find('td:first').text((index + 1) + '.');
                });
            }

            function toggleDeleteButtons() {
                const rowCount = $('#tabel-item tbody tr').length;
                if (rowCount <= 1) {
                    $('.hapus-row').hide();
                } else {
                    $('.hapus-row').show();
                }
            }
            toggleDeleteButtons();

            // Inisialisasi format tampilan nominal untuk data existing
            $('#tabel-item tbody tr').each(function() {
                updateNominalDisplay($(this));
            });

            $('#tabel-item tbody tr').each(function() {
                const row = $(this);
                const qtyInput = row.find('input[name="QtyKredit[]"]');
                const qty = parseFloat(qtyInput.val()) || 0;
                const stok = parseFloat(row.find('.stok-tersedia').text()) || 0;
                const stokDisplay = row.find('.stok-tersedia');

                // Set max based on QtyOrder
                const selectedBarang = row.find('select[name="IDBarang[]"]');
                const selectedBarangId = selectedBarang.val();
                if (selectedBarangId) {
                    const qtyOrderMax = qtyOrderMapping[selectedBarangId] || 0;
                    qtyInput.attr('max', qtyOrderMax);
                    qtyInput.attr('title', `Maximum quantity yang dapat dipesan: ${qtyOrderMax}`);
                }

                if (qty > stok) {
                    stokDisplay.addClass('text-danger');
                    row.addClass('table-warning');
                    if (stokDisplay.find('i').length === 0) {
                        stokDisplay.append(
                            ' <i class="bx bx-error-circle text-danger" title="Stok tidak mencukupi!"></i>'
                        );
                    }
                } else {
                    stokDisplay.removeClass('text-danger');
                    row.removeClass('table-warning');
                    if (stokDisplay.find('i').length > 0) {
                        stokDisplay.find('i').removeClass('bx-error-circle').addClass('bx-check-circle');
                    }
                }
            });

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
                    cancelButtonText: 'Batal',
                    confirmButtonText: 'Hapus'
                }).then((result) => {
                    if (result.isConfirmed) {
                        row.remove();
                        updateRowNumbers();
                        toggleDeleteButtons();
                    }
                });
            });

            $('.flatpickr').flatpickr({
                dateFormat: 'd/m/Y',
                allowInput: true
            });

            $('.select-barang').select2({
                placeholder: 'Pilih barang...',
                allowClear: true,
                width: '100%'
            });

            $(document).on('change', '.select-barang', function() {
                const selectedOption = $(this).find('option:selected');
                const index = $(this).data('index');
                const row = $(this).closest('tr');
                const qtyInput = row.find('input[name="QtyKredit[]"]');

                if (selectedOption.val()) {
                    const selectedBarangId = selectedOption.val();
                    const qtyOrderMax = qtyOrderMapping[selectedBarangId] || 0;
                    qtyInput.attr('data-max-qty-order', qtyOrderMax);
                    qtyInput.attr('title', `Maximum quantity yang dapat dipesan: ${qtyOrderMax}`);
                    qtyInput.attr('max', qtyOrderMax);

                    row.find('.form-satuan').val(selectedOption.data('satuan'));
                    row.find('.form-konversi').val(selectedOption.data('konversi') || 1);
                    row.find('.form-nilai-hpp').val(selectedOption.data('hpp') || 0);

                    row.find('input[name="KodeBatch[]"]').val(selectedOption.data('batch'));
                    row.find('input[name="TglExp[]"]').val(selectedOption.data('exp') ?
                        new Date(selectedOption.data('exp')).toLocaleDateString('id-ID') : '');
                    row.find('.harga-input').val(selectedOption.data('harga') || 0);

                    // Update display nominal
                    updateNominalDisplay(row);

                    const stokTersedia = selectedOption.data('stok') || 0;
                    const stokDisplay = row.find('.stok-tersedia');

                    stokDisplay.text(stokTersedia);
                    qtyInput.attr('max', stokTersedia);

                    const currentQty = parseInt(qtyInput.val()) || 0;
                    if (currentQty > stokTersedia) {
                        stokDisplay.addClass('text-danger');
                        row.addClass('table-warning');
                        if (stokDisplay.find('i').length === 0) {
                            stokDisplay.append(
                                ' <i class="bx bx-error-circle text-danger" title="Stok tidak mencukupi!"></i>'
                            );
                        } else {
                            stokDisplay.find('i').removeClass('bx-check-circle').addClass(
                                'bx-error-circle');
                        }
                    } else {
                        stokDisplay.removeClass('text-danger');
                        row.removeClass('table-warning');
                        if (stokDisplay.find('i').length > 0) {
                            stokDisplay.find('i').removeClass('bx-error-circle').addClass(
                                'bx-check-circle');
                        }
                    }


                    const matchingItem = itemListData.find(item => item.IDBarang == selectedBarangId);
                    if (matchingItem) {
                        row.find('input[name="DiskonProsen[]"]').val(matchingItem.DiskonProsen || 0);
                        row.find('.harga-input').val(matchingItem.HargaNormal ||
                            selectedOption.data('harga') || 0);

                        // Update display nominal
                        updateNominalDisplay(row);
                    }

                    // Hitung ulang total setelah barang dipilih
                    calculateRowTotal(row);
                }
            });

        });

        /**
         * Update display format untuk nominal
         */
        function updateNominalDisplay(row) {
            // Update harga display
            const hargaValue = parseFloat(row.find('.harga-input').val()) || 0;
            row.find('.harga-display').val(displayNominal(hargaValue));

            // Update total display
            const totalValue = parseFloat(row.find('.total-item').val()) || 0;
            row.find('.total-display').val(displayNominal(totalValue));
        }

        // Fungsi untuk menghitung total per baris (scope global)
        function calculateRowTotal(row) {
            const qty = parseFloat(row.find('input[name="QtyKredit[]"]').val()) || 0;
            const hargaNormal = parseFloat(row.find('.harga-input').val()) || 0;
            const diskonProsen = parseFloat(row.find('input[name="DiskonProsen[]"]').val()) || 0;

            // Hitung HargaJadi = QtyKredit × HargaNormal
            const hargaJadi = qty * hargaNormal;

            // Hitung DiskonNominal = (DiskonProsen × HargaJadi ÷ 100)
            const diskonNominal = (diskonProsen * hargaJadi) / 100;

            // Hitung Total = HargaJadi - DiskonNominal
            const total = hargaJadi - diskonNominal;

            // Update nilai di form
            row.find('input[name="DiskonNominal[]"]').val(diskonNominal.toFixed(2));
            row.find('.total-item').val(total.toFixed(2));

            // Update display format
            updateNominalDisplay(row);
        }

        $(document).on('input', '.qty-input', function() {
            const row = $(this).closest('tr');
            const qty = parseFloat($(this).val()) || 0;
            const maxStok = parseFloat(row.find('.stok-tersedia').text()) || 0;
            const selectedOption = row.find('.select-barang option:selected');

            if (qty > maxStok) {
                $(this).val(maxStok);
                Swal.fire({
                    title: 'Peringatan!',
                    text: `Quantity tidak boleh melebihi stok tersedia (${maxStok})`,
                    icon: 'warning',
                    timer: 2000
                });
            }

            if (selectedOption.length > 0) {
                const selectedBarangId = selectedOption.val();
                const matchingItem = itemListData.find(item => item.IDBarang == selectedBarangId);
                if (matchingItem) {
                    row.find('input[name="DiskonProsen[]"]').val(matchingItem.DiskonProsen || 0);
                }
            }

            // Hitung ulang total setelah qty berubah
            calculateRowTotal(row);
        });

        // Event handler untuk perubahan diskon persen
        $(document).on('input', '.diskon-persen', function() {
            const row = $(this).closest('tr');
            calculateRowTotal(row);
        });

        // Event handler untuk perubahan harga normal
        $(document).on('input', '.harga-input', function() {
            const row = $(this).closest('tr');
            calculateRowTotal(row);
        });

        $('#form-monitoring-pesanan').on('submit', function(e) {
            e.preventDefault();
            let hasStockIssues = false;
            let hasQtyOrderIssues = false;
            let hasQtyMismatch = false;
            let errorMessage = '';

            // Akumulasi QtyKredit berdasarkan IDBarang
            const qtyKreditByBarang = {};
            const barangNames = {};

            $('#tabel-item tbody tr').each(function() {
                const row = $(this);
                const qty = parseFloat(row.find('input[name="QtyKredit[]"]').val()) || 0;
                const stok = parseFloat(row.find('.stok-tersedia').text()) || 0;
                const selectedBarang = row.find('select[name="IDBarang[]"]');
                const selectedBarangId = selectedBarang.val();

                // Cek stok per row
                if (qty > stok) {
                    hasStockIssues = true;
                    return false;
                }

                // Akumulasi qty per IDBarang
                if (selectedBarangId) {
                    qtyKreditByBarang[selectedBarangId] = (qtyKreditByBarang[
                        selectedBarangId] || 0) + qty;
                    barangNames[selectedBarangId] = selectedBarang.find('option:selected')
                        .text();
                }
            });

            // Cek akumulasi qty vs qty order per IDBarang
            if (!hasStockIssues) {
                for (const idBarang in qtyKreditByBarang) {
                    const totalQtyKredit = parseInt(qtyKreditByBarang[idBarang]);
                    const qtyOrderMax = parseInt(qtyOrderMapping[idBarang]) || 0;
                    const barangName = barangNames[idBarang];


                    console.log("selectedBarangId : ", idBarang);
                    console.log("qtyKreditByBarang[idBarang] : ", totalQtyKredit);
                    console.log("qtyOrderMax : ", qtyOrderMax);

                    if (totalQtyKredit > qtyOrderMax) {
                        hasQtyOrderIssues = true;
                        errorMessage =
                            `Total quantity untuk barang ${barangName} (${totalQtyKredit}) melebihi quantity order (${qtyOrderMax})`;
                        break;
                    }

                    if (totalQtyKredit !== qtyOrderMax) {
                        hasQtyMismatch = true;
                        errorMessage =
                            `Total quantity untuk barang ${barangName} (${totalQtyKredit}) harus sama persis dengan quantity order (${qtyOrderMax})`;
                        break;
                    }
                }
            }

            if (hasStockIssues) {
                Swal.fire({
                    title: 'Peringatan!',
                    text: 'Masih ada item dengan quantity melebihi stok. Silakan perbaiki terlebih dahulu.',
                    icon: 'warning'
                });
                return;
            }

            if (hasQtyOrderIssues) {
                Swal.fire({
                    title: 'Peringatan!',
                    text: errorMessage,
                    icon: 'warning'
                });
                return;
            }

            if (hasQtyMismatch) {
                Swal.fire({
                    title: 'Peringatan!',
                    text: errorMessage,
                    icon: 'warning'
                });
                return;
            }
            const formData = new FormData(this);

            $.ajax({
                url: '{{ url('monitoring-pesanan/verify') }}',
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
                            window.location.href = response.redirect ||
                                '{{ url('monitoring-pesanan') }}';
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
                    let errorMessage = 'Terjadi kesalahan sistem';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        title: 'Error!',
                        text: errorMessage,
                        icon: 'error'
                    });
                }
            });
        });
    </script>
@endsection
