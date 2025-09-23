@extends('layouts.app')

@section('title')
    {{ $title }}
@endsection

@push('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
@endpush

@section('content')
    <section>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ isset($data) ? 'Edit' : 'Tambah' }} Penyesuaian Stok</h5>
                    </div>
                    <div class="card-body">
                        <form class="form" id="form-input" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="NoPenyesuaian" id="NoPenyesuaian"
                                value="{{ my_encrypt(@$data->NoPenyesuaian) }}" />
                            <!-- Hidden inputs untuk field yang disabled tapi dibutuhkan controller -->
                            <input type="hidden" name="KodeBatch_hidden" id="KodeBatch_hidden" value="{{ @$data['KodeBatch'] }}" />
                            <input type="hidden" name="Konversi_hidden" id="Konversi_hidden" value="{{ @$data['Konversi'] ?? 1 }}" />
                            <input type="hidden" name="StokLama_hidden" id="StokLama_hidden" value="{{ @$data['StokLama'] }}" />
                            <input type="hidden" name="TglExp_hidden" id="TglExp_hidden" value="{{ isset($data->TglExp) ? date('d/m/Y', strtotime($data->TglExp)) : '' }}" />
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Barang</label>
                                            <select class="form-control select2" name="IDBarang" id="IDBarang" required>
                                                <option value="">Pilih Barang</option>
                                                @foreach ($barangList as $barang)
                                                    <option value="{{ $barang->IDBarang }}"
                                                        data-batch="{{ $barang->KodeBatch }}"
                                                        data-satuan="{{ $barang->IDSatuan }}"
                                                        data-konversi="{{ $barang->Konversi }}"
                                                        data-tglexp="{{ $barang->TglExp }}"
                                                        data-stok="{{ $barang->StokTersedia ?? 0 }}"
                                                        {{ @$data->IDBarang == $barang->IDBarang ? 'selected' : '' }}>
                                                        {{ $barang->KodeBatch . ' - ' . $barang->NamaBarang . ' - ' . $barang->NamaSatuan }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Satuan</label>
                                            <input type="text" class="form-control" name="NamaSatuan" id="NamaSatuan"
                                                disabled placeholder="Satuan akan terisi otomatis" value="{{ @$data->IDSatuan }}">
                                            <input type="hidden" name="IDSatuan" id="IDSatuan"
                                                value="{{ @$data->IDSatuan }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Kode Batch</label>
                                            <input type="text" class="form-control" placeholder="Masukkan Kode Batch"
                                                name="KodeBatch" id="KodeBatch" value="{{ @$data['KodeBatch'] }}" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Konversi</label>
                                            <input type="number" class="form-control" step="0.01"
                                                placeholder="Masukkan Konversi" name="Konversi" id="Konversi"
                                                value="{{ @$data['Konversi'] ?? 1 }}" disabled>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Tanggal Penyesuaian</label>
                                            <input type="text" class="form-control flatpickr-basic"
                                                placeholder="Pilih Tanggal Penyesuaian" name="TglPenyesuaian"
                                                id="TglPenyesuaian"
                                                value="{{ isset($data->TglPenyesuaian) ? date('d/m/Y', strtotime($data->TglPenyesuaian)) : date('d/m/Y') }}"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Tanggal Expired</label>
                                            <input type="text" class="form-control"
                                                placeholder="Pilih Tanggal Expired" name="TglExp" id="TglExp"
                                                value="{{ isset($data->TglExp) ? date('d/m/Y', strtotime($data->TglExp)) : '' }}" disabled>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Stok Lama</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" step="0.01"
                                                    placeholder="Stok Lama" name="StokLama" id="StokLama" disabled
                                                    value="{{ @$data['StokLama'] }}">
                                            </div>
                                            <small class="text-muted">Akan terisi otomatis berdasarkan perhitungan
                                                sistem</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Stok Baru</label>
                                            <input type="number" class="form-control" step="0.01"
                                                placeholder="Masukkan Stok Baru" name="Stok" id="Stok"
                                                value="{{ @$data['Stok'] }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Selisih</label>
                                            <input type="number" class="form-control" step="0.01"
                                                placeholder="Selisih" id="Selisih" disabled>
                                            <small class="text-muted">Stok Baru - Stok Lama</small>
                                        </div>
                                    </div>
                                </div>


                            </div>

                            <div class="form-actions right" style="text-align: right; margin-top: 20px;">
                                <a href="{{ url('transaksi-penyesuaian-stok') }}" class="btn btn-secondary">Kembali</a>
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
            const select2 = $('.select2');
            if (select2.length) {
                select2.each(function() {
                    var $this = $(this);
                    $this.wrap('<div class="position-relative"></div>').select2({
                        placeholder: 'Pilih...',
                        dropdownParent: $this.parent(),
                        allowClear: true
                    });
                });
            }

            $('.flatpickr-basic').flatpickr({
                dateFormat: 'd/m/Y',
                allowInput: true,
                locale: 'id',
                defaultDate: 'today'
            });

            function calculateDifference() {
                var stokLama = parseFloat($('#StokLama').val()) || 0;
                var stokBaru = parseFloat($('#Stok').val()) || 0;
                var selisih = stokBaru - stokLama;
                $('#Selisih').val(selisih.toFixed(0));
            }

            $('#StokLama, #Stok').on('input', function() {
                calculateDifference();
            });

            function formatDate(dateString) {
                if (!dateString) return '';

                var date = new Date(dateString);
                if (isNaN(date.getTime())) return '';

                var day = String(date.getDate()).padStart(2, '0');
                var month = String(date.getMonth() + 1).padStart(2, '0');
                var year = date.getFullYear();

                return day + '/' + month + '/' + year;
            }

            $('#IDBarang').on('change', function() {
                var selectedOption = $(this).find('option:selected');
                var idBarang = $(this).val();

                if (idBarang) {
                    var kodeBatch = selectedOption.data('batch') || '';
                    var idSatuan = selectedOption.data('satuan') || '';
                    var konversi = selectedOption.data('konversi') || 1;
                    var tglExp = selectedOption.data('tglexp') || '';

                    $('#KodeBatch').val(kodeBatch);
                    $('#KodeBatch_hidden').val(kodeBatch); // Sync ke hidden input
                    $('#IDSatuan').val(idSatuan);
                    $('#Konversi').val(konversi);
                    $('#Konversi_hidden').val(konversi); // Sync ke hidden input

                    if (tglExp) {
                        var formattedDate = formatDate(tglExp);
                        $('#TglExp').val(formattedDate);
                        $('#TglExp_hidden').val(formattedDate); // Sync ke hidden input
                    } else {
                        $('#TglExp').val('');
                        $('#TglExp_hidden').val(''); // Sync ke hidden input
                    }

                    var satuanText = selectedOption.text().split(' - ');
                    if (satuanText.length >= 3) {
                        $('#NamaSatuan').val(satuanText[2]);
                    }

                    getCurrentStock();
                } else {
                    $('#KodeBatch').val('');
                    $('#KodeBatch_hidden').val(''); // Reset hidden input
                    $('#IDSatuan').val('');
                    $('#NamaSatuan').val('');
                    $('#Konversi').val(1);
                    $('#Konversi_hidden').val(1); // Reset hidden input
                    $('#TglExp').val('');
                    $('#TglExp_hidden').val(''); // Reset hidden input
                    $('#StokLama').val('');
                    $('#StokLama_hidden').val(''); // Reset hidden input
                    calculateDifference();
                }
            });

            function getCurrentStock() {
                var idBarang = $('#IDBarang').val();
                var idSatuan = $('#IDSatuan').val();
                var kodeBatch = $('#KodeBatch').val() || '';

                if (idBarang && idSatuan) {
                    $.ajax({
                        url: "{{ url('transaksi-penyesuaian-stok/current-stock') }}",
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            IDBarang: idBarang,
                            IDSatuan: idSatuan,
                            KodeBatch: kodeBatch
                        },
                        success: function(response) {
                            if (response.status) {
                                $('#StokLama').val(response.stok);
                                $('#StokLama_hidden').val(response.stok); // Sync ke hidden input
                            } else {
                                $('#StokLama').val(0);
                                $('#StokLama_hidden').val(0); // Sync ke hidden input
                            }
                            calculateDifference();
                        },
                        error: function() {
                            $('#StokLama').val(0);
                            $('#StokLama_hidden').val(0); // Sync ke hidden input
                            calculateDifference();
                        }
                    });
                }
            }

            $('#form-input').on('submit', function(e) {
                e.preventDefault();

                // Sync nilai dari hidden inputs ke form data
                var form = this;

                // Buat input temporary untuk data yang dibutuhkan controller
                $('<input>').attr({
                    type: 'hidden',
                    name: 'KodeBatch',
                    value: $('#KodeBatch_hidden').val()
                }).appendTo(form);

                $('<input>').attr({
                    type: 'hidden',
                    name: 'Konversi',
                    value: $('#Konversi_hidden').val()
                }).appendTo(form);

                $('<input>').attr({
                    type: 'hidden',
                    name: 'StokLama',
                    value: $('#StokLama_hidden').val()
                }).appendTo(form);

                $('<input>').attr({
                    type: 'hidden',
                    name: 'TglExp',
                    value: $('#TglExp_hidden').val()
                }).appendTo(form);

                const submitBtn = $(this).find('button[type="submit"]');
                const originalText = submitBtn.text();
                submitBtn.prop('disabled', true).html(
                    '<i class="bx bx-loader-alt bx-spin"></i> Menyimpan...');

                if (!validateField('select[name="IDBarang"]', 'Barang harus dipilih')) {
                    submitBtn.prop('disabled', false).text(originalText);
                    return;
                }
                if (!validateField('input[name="IDSatuan"]', 'Satuan harus dipilih')) {
                    submitBtn.prop('disabled', false).text(originalText);
                    return;
                }
                if (!validateField('input[name="TglPenyesuaian"]', 'Tanggal Penyesuaian harus diisi')) {
                    submitBtn.prop('disabled', false).text(originalText);
                    return;
                }
                if (!validateField('input[name="Stok"]', 'Stok Baru harus diisi')) {
                    submitBtn.prop('disabled', false).text(originalText);
                    return;
                }

                var formData = new FormData(this);

                $.ajax({
                    url: "{{ url('transaksi-penyesuaian-stok/store') }}",
                    method: 'POST',
                    data: formData,
                    dataType: "json",
                    processData: false,
                    contentType: false,
                    cache: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.status === false) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Gagal',
                                text: response.message,
                                confirmButtonText: 'OK'
                            });
                            submitBtn.prop('disabled', false).text(originalText);
                        } else {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message ||
                                    'Data penyesuaian stok berhasil disimpan!',
                                confirmButtonText: 'OK'
                            }).then(function() {
                                window.location.href =
                                    "{{ url('transaksi-penyesuaian-stok') }}";
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        submitBtn.prop('disabled', false).text(originalText);
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let errors = xhr.responseJSON.errors;
                            let errorMessage = '';
                            $.each(errors, function(field, message) {
                                errorMessage += message[0] + '\n';
                            });
                            Swal.fire('Error', errorMessage, 'error');
                        } else {
                            Swal.fire('Error', 'Terjadi kesalahan saat menyimpan data',
                                'error');
                        }
                    }
                });
            });

            @if (isset($data))
                calculateDifference();
            @endif
        });
    </script>
@endsection
