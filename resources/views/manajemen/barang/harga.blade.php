@extends('layouts.app')

@section('title')
    {{ $title }}
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        /* Make td width follow select2 content */
        .table td:has(.select2) {
            width: 1%;
            white-space: nowrap;
        }

        .select2-container {
            min-width: 150px;
            width: auto !important;
        }

        .select2-selection {
            width: auto !important;
        }
    </style>
@endpush

@section('content')
    <section>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Setting Harga Barang</h5>
                    </div>
                    <div class="card-body">
                        <form class="form" id="form-input" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="IDBarang" id="IDBarang"
                                value="{{ my_encrypt(@$data['IDBarang']) }}" />
                            <div class="row mb-1">
                                <label class="col-sm-3 col-form-label" style="font-size: 14px"><strong>Nama Tipe
                                        Produk</strong></label>

                                <label class="col-sm-9 col-form-label"
                                    style="font-size: 14px">{{ @$data['NamaProdukTipe'] }}</label>
                            </div>
                            <div class="row mb-5">
                                <label class="col-sm-3 col-form-label" style="font-size: 14px"><strong>Nama
                                        Barang</strong></label>

                                <label class="col-sm-9 col-form-label"
                                    style="font-size: 14px">{{ @$data['NamaBarang'] }}</label>
                            </div>
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="mb-1">Satuan Default</h5>
                                    </div>
                                    <div class="col-md-12 table-responsive text-nowrap">
                                        <table id="tabel-satuan-default" class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Satuan</th>
                                                    <th>Kontroversi</th>
                                                    <th>Harga Beli</th>
                                                    <th>Harga Jual</th>
                                                    <th>Prosen Margin</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-border-bottom-0">
                                                <tr>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center">
                                                        <input type="hidden" name="IsDefault[]" value="1">
                                                        <select name="IDSatuan[]" class="form-select select2" required>
                                                            <option value="">-- Pilih Satuan --</option>
                                                            @foreach ($satuan as $item)
                                                                <option value="{{ $item->IDSatuan }}"
                                                                    {{ isset($hargasatuan[0]) && $hargasatuan[0]->IDSatuan == $item->IDSatuan ? 'selected' : '' }}>
                                                                    {{ $item->NamaSatuan }}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="hidden" name="Konversi[]" value="1">
                                                        <span class="text-muted">1 (Default)</span>
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="text" name="HargaBeli[]"
                                                            class="form-control currency-input" data-decimal="true"
                                                            data-decimals="2"
                                                            value="{{ isset($hargasatuan[0]) ? formatCurrency($hargasatuan[0]->HargaBeli) : '' }}"
                                                            required autocomplete="off">
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="text" name="HargaJual[]"
                                                            class="form-control currency-input" data-decimal="true"
                                                            data-decimals="2"
                                                            value="{{ isset($hargasatuan[0]) ? formatCurrency($hargasatuan[0]->HargaJual) : '' }}"
                                                            required autocomplete="off">
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="number" name="ProsenMargin[]"
                                                            class="form-control prosen-margin"
                                                            value="{{ isset($hargasatuan[0]) ? $hargasatuan[0]->ProsenMargin : '' }}"
                                                            step="0.01" min="0" readonly>
                                                    </td>
                                                    <td class="text-center">
                                                        @if (isset($hargasatuan[0]))
                                                            <a style="padding:3px;" class="text-primary"
                                                                href="{{ url('manajemen-barang/diskon/' . my_encrypt($data['IDBarang']) . '/' . my_encrypt($hargasatuan[0]->IDSatuan)) }}"><i
                                                                    class="bx bx-cog"></i> </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="row mt-5 mb-3">
                                    <div class="col-md-12">
                                        <h5 class="mb-1">Satuan Lain</h5>
                                    </div>
                                    <div class="col-md-12 table-responsive text-nowrap">
                                        <table id="tabel-satuan-lain" class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Satuan</th>
                                                    <th>Konversi</th>
                                                    <th>Harga Beli</th>
                                                    <th>Harga Jual</th>
                                                    <th>Prosen Margin</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-border-bottom-0">
                                                @foreach ($hargasatuan as $i => $itemsatuan)
                                                    @if ($i > 0)
                                                        <tr>
                                                            <td class="text-center">{{ $i }}.</td>
                                                            <td class="text-center">
                                                                <input type="hidden" name="IsDefault[]" value="0">
                                                                <select name="IDSatuan[]" class="form-select select2">
                                                                    <option value="">-- Pilih Satuan --</option>
                                                                    @foreach ($satuan as $item)
                                                                        <option value="{{ $item->IDSatuan }}"
                                                                            {{ $itemsatuan->IDSatuan == $item->IDSatuan ? 'selected' : '' }}>
                                                                            {{ $item->NamaSatuan }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td class="text-center">
                                                                <input type="number" name="Konversi[]" class="form-control"
                                                                    value="{{ $itemsatuan->Konversi ?? 1 }}" step="0.01"
                                                                    min="0.01">
                                                            </td>
                                                            <td class="text-center">
                                                                <input type="text" name="HargaBeli[]"
                                                                    class="form-control currency-input"
                                                                    data-decimal="true" data-decimals="2"
                                                                    value="{{ formatCurrency($itemsatuan->HargaBeli) }}"
                                                                    autocomplete="off">
                                                            </td>
                                                            <td class="text-center">
                                                                <input type="text" name="HargaJual[]"
                                                                    class="form-control currency-input"
                                                                    data-decimal="true" data-decimals="2"
                                                                    value="{{ formatCurrency($itemsatuan->HargaJual) }}"
                                                                    autocomplete="off">
                                                            </td>
                                                            <td class="text-center">
                                                                <input type="number" name="ProsenMargin[]"
                                                                    class="form-control"
                                                                    value="{{ $itemsatuan->ProsenMargin ?? '' }}"
                                                                    step="0.01" min="0">
                                                            </td>
                                                            <td class="text-center">
                                                                <a style="padding:3px;" class="text-primary"
                                                                    href="{{ url('manajemen-barang/diskon/' . my_encrypt($data['IDBarang']) . '/' . my_encrypt($itemsatuan->IDSatuan)) }}"><i
                                                                        class="bx bx-cog"></i> </a>
                                                                @if ($itemsatuan->transaction_count == 0)
                                                                    <a href="#" class="text-danger hapus-row"
                                                                        style="font-size: 18px;">
                                                                        <i class="bx bx-trash"></i>
                                                                    </a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                                <tr>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center">
                                                        <input type="hidden" name="IsDefault[]" value="0">
                                                        <select name="IDSatuan[]" class="form-select select2">
                                                            <option value="">Pilih Satuan</option>
                                                            @foreach ($satuan as $item)
                                                                <option value="{{ $item->IDSatuan }}">
                                                                    {{ $item->NamaSatuan }}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="number" name="Konversi[]" class="form-control"
                                                            value="1" step="0.01" min="0.01">
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="text" name="HargaBeli[]"
                                                            class="form-control currency-input" data-decimal="true"
                                                            data-decimals="2" value="" autocomplete="off">
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="text" name="HargaJual[]"
                                                            class="form-control currency-input" data-decimal="true"
                                                            data-decimals="2" value="" autocomplete="off">
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="number" name="ProsenMargin[]" class="form-control"
                                                            value="" step="0.01" min="0">
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="#" class="text-danger hapus-row"
                                                            style="display: none; font-size: 18px;">
                                                            <i class="bx bx-trash"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="7" class="text-center">
                                                        <button type="button" id="tambah-satuan" style="width: 100%;"
                                                            class="btn btn-primary">Tambah
                                                            Satuan</button>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions right" style="text-align: right;">
                                <button class="btn btn-secondary" onclick="history.back()">Batal</button>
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
    <script>
        $(document).ready(function() {
            initCurrencyInputs('.currency-input');
            let rowCounter = 2;

            $('.select2').select2({
                placeholder: 'Pilih Satuan',
                allowClear: true,
                width: '100%'
            });

            $('#form-input').on('submit', function(e) {
                e.preventDefault();

                const submitBtn = $(this).find('button[type="submit"]');
                const originalText = submitBtn.text();

                submitBtn.prop('disabled', true).html(
                    '<i class="bx bx-loader-alt bx-spin"></i> Menyimpan...');

                const formData = new FormData();

                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
                formData.append('IDBarang', $('#IDBarang').val());

                const satuanData = [];
                const hargaBeliData = [];
                const hargaJualData = [];
                const konversiData = [];
                const isDefaultData = [];
                const prosenMarginData = [];

                const defaultSatuan = $('select[name="IDSatuan[]"]').first().val();
                const defaultHargaBeli = window.unformatRupiah($('input[name="HargaBeli[]"]').first()
                    .val());
                const defaultHargaJual = window.unformatRupiah($('input[name="HargaJual[]"]').first()
                    .val());
                const defaultProsenMargin = $('input[name="ProsenMargin[]"]').first().val();

                if (defaultSatuan && defaultHargaBeli && defaultHargaJual) {
                    satuanData.push(defaultSatuan);
                    hargaBeliData.push(defaultHargaBeli);
                    hargaJualData.push(defaultHargaJual);
                    konversiData.push('1');
                    isDefaultData.push('1');
                    prosenMarginData.push(defaultProsenMargin || '0');
                }

                $('select[name="IDSatuan[]"]').slice(1).each(function(index) {
                    const satuan = $(this).val();
                    const hargaBeli = window.unformatRupiah($('input[name="HargaBeli[]"]').eq(index + 1).val());
                    const hargaJual = window.unformatRupiah($('input[name="HargaJual[]"]').eq(index + 1).val());
                    const konversi = $('input[name="Konversi[]"]').eq(index + 1).val();
                    const prosenMargin = $('input[name="ProsenMargin[]"]').eq(index + 1).val();

                    if (satuan && hargaBeli && hargaJual && konversi) {
                        satuanData.push(satuan);
                        hargaBeliData.push(hargaBeli);
                        hargaJualData.push(hargaJual);
                        konversiData.push(konversi);
                        isDefaultData.push('0');
                        prosenMarginData.push(prosenMargin || '0');
                    }
                });

                satuanData.forEach((value, index) => {
                    formData.append('IDSatuan[]', value);
                    formData.append('HargaBeli[]', hargaBeliData[index]);
                    formData.append('HargaJual[]', hargaJualData[index]);
                    formData.append('Konversi[]', konversiData[index]);
                    formData.append('IsDefault[]', isDefaultData[index]);
                    formData.append('ProsenMargin[]', prosenMarginData[index]);
                });

                $.ajax({
                    url: '{{ url('manajemen-barang/store-harga') }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'Data harga satuan berhasil disimpan!',
                            confirmButtonText: 'OK'
                        }).then(function() {
                            location.reload();
                        });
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

            $('#tambah-satuan').click(function() {
                const newRow = `
                    <tr>
                        <td class="text-center">${rowCounter}</td>
                        <td class="text-center">
                            <input type="hidden" name="IsDefault[]" value="0">
                            <select name="IDSatuan[]" class="form-select select2-new">
                                <option value="">-- Pilih Satuan --</option>
                                @foreach ($satuan as $item)
                                    <option value="{{ $item->IDSatuan }}">{{ $item->NamaSatuan }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="text-center">
                            <input type="number" name="Konversi[]" class="form-control" value="1" step="0.01" min="0.01">
                        </td>
                        <td class="text-center">
                            <input type="text" name="HargaBeli[]"
                                class="form-control currency-input" data-decimal="true" data-decimals="2"
                                value="" autocomplete="off">
                        </td>
                        <td class="text-center">
                            <input type="text" name="HargaJual[]"
                                class="form-control currency-input" data-decimal="true" data-decimals="2"
                                value="" autocomplete="off">
                        </td>
                        <td class="text-center">
                            <input type="number" name="ProsenMargin[]" class="form-control prosen-margin" value="" step="0.01" min="0" readonly>
                        </td>
                        <td class="text-center">
                            <a href="#" class="text-danger hapus-row" style="font-size: 18px;">
                                <i class="bx bx-trash"></i>
                            </a>
                        </td>
                    </tr>
                `;

                $('#tabel-satuan-lain tbody').append(newRow);

                initCurrencyInputs('.currency-input');

                $('.select2-new').select2({
                    placeholder: 'Pilih Satuan',
                    allowClear: true,
                    width: '100%'
                }).removeClass('select2-new');

                rowCounter++;
                updateRowNumbers();
                toggleDeleteButtons();
            });

            $(document).on('click', '.hapus-row', function(e) {
                e.preventDefault();
                const row = $(this).closest('tr');

                Swal.fire({
                    title: 'Hapus Satuan?',
                    text: 'Apakah Anda yakin ingin menghapus satuan ini?',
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

                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: 'Satuan berhasil dihapus.',
                            showConfirmButton: false,
                            timer: 1000
                        });
                    }
                });
            });

            function updateRowNumbers() {
                $('#tabel-satuan-lain tbody tr').each(function(index) {
                    $(this).find('td:first').text((index + 1) + '.');
                });
            }

            function toggleDeleteButtons() {
                const totalRows = $('#tabel-satuan-lain tbody tr').length;
                if (totalRows > 1) {
                    $('#tabel-satuan-lain .hapus-row').show();
                } else {
                    $('#tabel-satuan-lain .hapus-row').hide();
                }
            }

            toggleDeleteButtons();

            // Function to calculate margin percentage
            function calculateMargin(row) {
                const hargaBeli = parseFloat(window.unformatRupiah(row.find('input[name="HargaBeli[]"]').val())) || 0;
                const hargaJual = parseFloat(window.unformatRupiah(row.find('input[name="HargaJual[]"]').val())) || 0;

                if (hargaBeli > 0 && hargaJual > 0) {
                    const margin = ((hargaJual - hargaBeli) / hargaBeli) * 100;
                    row.find('input[name="ProsenMargin[]"]').val(margin.toFixed(2));
                } else {
                    row.find('input[name="ProsenMargin[]"]').val('');
                }
            }

            // Event listeners for HargaBeli and HargaJual changes
            $(document).on('input', 'input[name="HargaBeli[]"], input[name="HargaJual[]"]', function() {
                const row = $(this).closest('tr');
                calculateMargin(row);
            });

            // Calculate margin for existing rows on page load
            $('input[name="HargaBeli[]"]').each(function() {
                const row = $(this).closest('tr');
                calculateMargin(row);
            });
        });
    </script>
@endsection
