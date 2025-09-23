@extends('layouts.app')

@section('title', 'Tambah Supplier')

@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}">
@endsection

@section('content')
    <section>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ isset($data) ? 'Edit' : 'Tambah' }} Supplier</h5>
                    </div>
                    <div class="card-body">
                        <form class="form" id="form-input" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="IDPerson" id="IDPerson"
                                value="{{ my_encrypt(@$data->IDPerson) }}" />
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Nama Usaha</label>
                                            <input type="text" class="form-control" placeholder="Masukkan Nama Usaha"
                                                name="NamaUsaha" value="{{ @$data['NamaUsaha'] }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Tanggal Registrasi</label>
                                            <input type="text" name="TglRegistrasi" id="tanggal-registrasi"
                                                class="form-control"
                                                value="{{ isset($data['TglRegistrasi']) ? date('Y-m-d', strtotime(@$data['TglRegistrasi'])) : date('Y-m-d') }}"
                                                placeholder="dd/mm/yyyy" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Nama PIC</label>
                                            <input type="text" class="form-control" placeholder="Masukkan Nama PIC"
                                                name="NamaPIC" value="{{ @$data['NamaPIC'] }}" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">No HP</label>
                                            <input type="text" class="form-control" placeholder="Masukkan No HP"
                                                name="NoHP" value="{{ @$data['NoHP'] }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control" placeholder="Masukkan Email"
                                                name="Email" value="{{ @$data['Email'] }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Alamat</label>
                                            <textarea class="form-control" rows="3" placeholder="Masukkan Alamat" name="Alamat" required>{{ @$data['Alamat'] }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Provinsi</label>
                                            <select class="form-control select2" name="IDProv" id="provinsi" required data-placeholder="Pilih Provinsi">
                                                <option value="">Pilih Provinsi</option>
                                                @foreach ($provinsi as $prov)
                                                    <option value="{{ $prov->IDProv }}"
                                                        {{ @$data->IDProv == $prov->IDProv ? 'selected' : '' }}>
                                                        {{ $prov->NamaProv }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Kabupaten</label>
                                            <select class="form-control select2" name="IDKab" id="kabupaten" required data-placeholder="Pilih Kabupaten">
                                                <option value="">Pilih Kabupaten</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Kecamatan</label>
                                            <select class="form-control select2" name="IDKec" id="kecamatan" required data-placeholder="Pilih Kecamatan">
                                                <option value="">Pilih Kecamatan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Desa</label>
                                            <select class="form-control select2" name="IDDesa" id="desa" required data-placeholder="Pilih Desa">
                                                <option value="">Pilih Desa</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions right" style="text-align: right;">
                                <button type="button" class="btn btn-secondary"
                                    onclick="history.back()">Kembali</button>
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
            @if (isset($data))
                $('#tanggal-registrasi').flatpickr({
                    dateFormat: 'Y-m-d',
                    allowInput: true
                });
            @else
                $('#tanggal-registrasi').flatpickr({
                    dateFormat: 'Y-m-d',
                    defaultDate: 'today',
                    allowInput: true
                });
            @endif

            $('.select2').select2({
                placeholder: function() {
                    return $(this).data('placeholder') || 'Pilih opsi';
                },
                allowClear: true,
                width: '100%'
            });

            @if (isset($data))
                loadKabupaten('{{ $data->IDProv }}', '{{ $data->IDKab }}', function() {
                    loadKecamatan('{{ $data->IDProv }}', '{{ $data->IDKab }}', '{{ $data->IDKec }}', function() {
                        loadDesa('{{ $data->IDProv }}', '{{ $data->IDKab }}', '{{ $data->IDKec }}', '{{ $data->IDDesa }}');
                    });
                });
            @endif

            $('#provinsi').on('change', function() {
                var idProv = $(this).val();
                $('#kabupaten').html('<option value="">Pilih Kabupaten</option>').trigger('change');
                $('#kecamatan').html('<option value="">Pilih Kecamatan</option>').trigger('change');
                $('#desa').html('<option value="">Pilih Desa</option>').trigger('change');

                if (idProv) {
                    loadKabupaten(idProv);
                }
            });

            $('#kabupaten').on('change', function() {
                var idKab = $(this).val();
                var idProv = $('#provinsi').val();
                $('#kecamatan').html('<option value="">Pilih Kecamatan</option>').trigger('change');
                $('#desa').html('<option value="">Pilih Desa</option>').trigger('change');

                if (idKab && idProv) {
                    loadKecamatan(idProv, idKab);
                }
            });

            $('#kecamatan').on('change', function() {
                var idKec = $(this).val();
                var idKab = $('#kabupaten').val();
                var idProv = $('#provinsi').val();
                $('#desa').html('<option value="">Pilih Desa</option>').trigger('change');

                if (idKec && idKab && idProv) {
                    loadDesa(idProv, idKab, idKec);
                }
            });

            function loadKabupaten(idProv, selectedKab = null, callback = null) {
                $.ajax({
                    url: "{{ url('manajemen-supplier/kabupaten') }}",
                    method: 'GET',
                    data: {
                        id_prov: idProv
                    },
                    success: function(data) {
                        var options = '<option value="">Pilih Kabupaten</option>';
                        $.each(data, function(key, value) {
                            var selected = (selectedKab == value.IDKab) ? 'selected' : '';
                            options += '<option value="' + value.IDKab + '" ' + selected + '>' +
                                value.NamaKab + '</option>';
                        });
                        $('#kabupaten').html(options);

                        if (callback && typeof callback === 'function') {
                            callback();
                        } else {
                            $('#kabupaten').trigger('change');
                        }
                    }
                });
            }

            function loadKecamatan(idProv, idKab, selectedKec = null, callback = null) {
                $.ajax({
                    url: "{{ url('manajemen-supplier/kecamatan') }}",
                    method: 'GET',
                    data: {
                        id_prov: idProv,
                        id_kab: idKab
                    },
                    success: function(data) {
                        var options = '<option value="">Pilih Kecamatan</option>';
                        $.each(data, function(key, value) {
                            var selected = (selectedKec == value.IDKec) ? 'selected' : '';
                            options += '<option value="' + value.IDKec + '" ' + selected + '>' +
                                value.NamaKec + '</option>';
                        });
                        $('#kecamatan').html(options);

                        if (callback && typeof callback === 'function') {
                            callback();
                        } else {
                            $('#kecamatan').trigger('change');
                        }
                    }
                });
            }

            function loadDesa(idProv, idKab, idKec, selectedDesa = null) {
                $.ajax({
                    url: "{{ url('manajemen-supplier/desa') }}",
                    method: 'GET',
                    data: {
                        id_prov: idProv,
                        id_kab: idKab,
                        id_kec: idKec
                    },
                    success: function(data) {
                        var options = '<option value="">Pilih Desa</option>';
                        $.each(data, function(key, value) {
                            var selected = (selectedDesa == value.IDDesa) ? 'selected' : '';
                            options += '<option value="' + value.IDDesa + '" ' + selected +
                                '>' + value.NamaDesa + '</option>';
                        });
                        $('#desa').html(options);
                    }
                });
            }

            $('#form-input').on('submit', function(e) {
                e.preventDefault();

                if (!validateField('input[name="NamaUsaha"]', 'Nama Usaha harus diisi')) return;
                if (!validateField('input[name="NamaPIC"]', 'Nama PIC harus diisi')) return;
                if (!validateField('input[name="NoHP"]', 'No HP harus diisi')) return;
                if (!validateField('textarea[name="Alamat"]', 'Alamat harus diisi')) return;
                if (!validateField('select[name="IDProv"]', 'Provinsi harus dipilih')) return;
                if (!validateField('select[name="IDKab"]', 'Kabupaten harus dipilih')) return;
                if (!validateField('select[name="IDKec"]', 'Kecamatan harus dipilih')) return;
                if (!validateField('select[name="IDDesa"]', 'Desa harus dipilih')) return;

                var formData = new FormData(this);

                $.ajax({
                    url: "{{ url('manajemen-supplier/store') }}",
                    method: 'POST',
                    data: formData,
                    dataType: "json",
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function(response) {
                        if (response.status === false) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Gagal',
                                text: response.message,
                                confirmButtonText: 'OK'
                            });
                        } else {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then(function() {
                                window.location.href =
                                    "{{ url('manajemen-supplier') }}";
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function(field, message) {
                            Swal.fire('Error', message[0], 'error');
                        });
                    }
                });
            });
        });
    </script>
@endsection
