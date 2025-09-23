@extends('layouts.app')

@section('title')
    {{ $title }}
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}" />
@endpush

@section('content')
    <section>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ isset($data) ? 'Edit' : 'Tambah' }} Member</h5>
                    </div>
                    <div class="card-body">
                        <form class="form" id="form-input" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="IDPerson" id="IDPerson"
                                value="{{ my_encrypt(@$data->IDPerson) }}" />
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Tanggal Registrasi</label>
                                            <input type="text" class="form-control" id="tanggal-registrasi"
                                                name="TglRegistrasi" placeholder="dd/mm/yyyy"
                                                value="{{ isset($data['TglRegistrasi']) ? date('d/m/Y', strtotime(@$data['TglRegistrasi'])) : date('d/m/Y') }}"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Nama Apoteker Penanggung Jawab / PIC</label>
                                            <input type="text" class="form-control" placeholder="Masukkan Nama Apoteker Penanggung Jawab / PIC"
                                                name="NamaPIC" value="{{ @$data['NamaPIC'] }}" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Nama Usaha</label>
                                            <input type="text" class="form-control" placeholder="Masukkan Nama Usaha"
                                                name="NamaUsaha" value="{{ @$data['NamaUsaha'] }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Nomor Handphone</label>
                                            <input type="text" class="form-control"
                                                placeholder="Masukkan Nomor Handphone" name="NoHP"
                                                value="{{ @$data['NoHP'] }}" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">NPWP</label>
                                            <input type="text" class="form-control" placeholder="Masukkan NPWP"
                                                name="NPWP" value="{{ @$data['NPWP'] }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Upload NPWP</label>
                                            <div class="input-group">
                                                <input type="file" class="form-control" name="FileNPWP"
                                                    accept=".pdf,.jpg,.jpeg,.png" {{ !isset($data) ? 'required' : '' }}>
                                                @if (isset($data['FileNPWP']) && $data['FileNPWP'])
                                                    <a href="{{ asset('storage/filemember/' . $data['FileNPWP']) }}"
                                                        target="_blank" class="btn btn-outline-primary">
                                                        <i class="bx bx-cloud-download"></i>
                                                    </a>
                                                @endif
                                            </div>
                                            @if (isset($data['FileNPWP']) && $data['FileNPWP'])
                                                <small class="text-muted">File saat ini: {{ $data['FileNPWP'] }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">KTP</label>
                                            <input type="text" class="form-control" placeholder="Masukkan KTP"
                                                name="KTP" value="{{ @$data['KTP'] }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Upload KTP</label>
                                            <div class="input-group">
                                                <input type="file" class="form-control" name="FileKTP"
                                                    accept=".pdf,.jpg,.jpeg,.png" {{ !isset($data) ? 'required' : '' }}>
                                                @if (isset($data['FileKTP']) && $data['FileKTP'])
                                                    <a href="{{ asset('storage/filemember/' . $data['FileKTP']) }}"
                                                        target="_blank" class="btn btn-outline-primary">
                                                        <i class="bx bx-cloud-download"></i>
                                                    </a>
                                                @endif
                                            </div>
                                            @if (isset($data['FileKTP']) && $data['FileKTP'])
                                                <small class="text-muted">File saat ini: {{ $data['FileKTP'] }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">SIA/Surat Izin</label>
                                            <input type="text" class="form-control"
                                                placeholder="Masukkan SIA/Surat Izin" name="SIA"
                                                value="{{ @$data['SIA'] }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Upload SIA/Surat Izin</label>
                                            <div class="input-group">
                                                <input type="file" class="form-control" name="FileSIA"
                                                    accept=".pdf,.jpg,.jpeg,.png" {{ !isset($data) ? 'required' : '' }}>
                                                @if (isset($data['FileSIA']) && $data['FileSIA'])
                                                    <a href="{{ asset('storage/filemember/' . $data['FileSIA']) }}"
                                                        target="_blank" class="btn btn-outline-primary">
                                                        <i class="bx bx-cloud-download"></i>
                                                    </a>
                                                @endif
                                            </div>
                                            @if (isset($data['FileSIA']) && $data['FileSIA'])
                                                <small class="text-muted">File saat ini: {{ $data['FileSIA'] }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">SIPA</label>
                                            <input type="text" class="form-control" placeholder="Masukkan SIPA"
                                                name="SIPA" value="{{ @$data['SIPA'] }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Upload SIPA</label>
                                            <div class="input-group">
                                                <input type="file" class="form-control" name="FileSIPA"
                                                    accept=".pdf,.jpg,.jpeg,.png" {{ !isset($data) ? 'required' : '' }}>
                                                @if (isset($data['FileSIPA']) && $data['FileSIPA'])
                                                    <a href="{{ asset('storage/filemember/' . $data['FileSIPA']) }}"
                                                        target="_blank" class="btn btn-outline-primary">
                                                        <i class="bx bx-cloud-download"></i>
                                                    </a>
                                                @endif
                                            </div>
                                            @if (isset($data['FileSIPA']) && $data['FileSIPA'])
                                                <small class="text-muted">File saat ini: {{ $data['FileSIPA'] }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">CDOB</label>
                                            <input type="text" class="form-control" placeholder="Masukkan CDOB"
                                                name="CDOB" value="{{ @$data['CDOB'] }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Upload CDOB</label>
                                            <div class="input-group">
                                                <input type="file" class="form-control" name="FileCDOB"
                                                    accept=".pdf,.jpg,.jpeg,.png" {{ !isset($data) ? 'required' : '' }}>
                                                @if (isset($data['FileCDOB']) && $data['FileCDOB'])
                                                    <a href="{{ asset('storage/filemember/' . $data['FileCDOB']) }}"
                                                        target="_blank" class="btn btn-outline-primary">
                                                        <i class="bx bx-cloud-download"></i>
                                                    </a>
                                                @endif
                                            </div>
                                            @if (isset($data['FileCDOB']) && $data['FileCDOB'])
                                                <small class="text-muted">File saat ini: {{ $data['FileCDOB'] }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Spesimen</label>
                                            <input type="text" class="form-control" placeholder="Masukkan Spesimen"
                                                name="Spesimen" value="{{ @$data['Spesimen'] }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Upload Spesimen</label>
                                            <div class="input-group">
                                                <input type="file" class="form-control" name="FileSpesimen"
                                                    accept=".pdf,.jpg,.jpeg,.png" {{ !isset($data) ? 'required' : '' }}>
                                                @if (isset($data['FileSpesimen']) && $data['FileSpesimen'])
                                                    <a href="{{ asset('storage/filemember/' . $data['FileSpesimen']) }}"
                                                        target="_blank" class="btn btn-outline-primary">
                                                        <i class="bx bx-cloud-download"></i>
                                                    </a>
                                                @endif
                                            </div>
                                            @if (isset($data['FileSpesimen']) && $data['FileSpesimen'])
                                                <small class="text-muted">File saat ini:
                                                    {{ $data['FileSpesimen'] }}</small>
                                            @endif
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
                                            <select class="form-control select2" name="IDProv" id="provinsi" required
                                                data-placeholder="Pilih Provinsi">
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
                                            <select class="form-control select2" name="IDKab" id="kabupaten" required
                                                data-placeholder="Pilih Kabupaten">
                                                <option value="">Pilih Kabupaten</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Kecamatan</label>
                                            <select class="form-control select2" name="IDKec" id="kecamatan" required
                                                data-placeholder="Pilih Kecamatan">
                                                <option value="">Pilih Kecamatan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Desa</label>
                                            <select class="form-control select2" name="IDDesa" id="desa" required
                                                data-placeholder="Pilih Desa">
                                                <option value="">Pilih Desa</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="IsSupplier" value="0">
                                @if (!isset($data))
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Password</label>
                                            <div class="input-group">
                                                <input type="password" class="form-control"
                                                    placeholder="Masukkan Password" name="Password" value=""
                                                    autocomplete="new-password" id="password" required>
                                                <button class="btn btn-outline-secondary" type="button"
                                                    id="togglePassword">
                                                    <i class="fas fa-eye" id="eyeIcon"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Ulangi Password</label>
                                            <div class="input-group">
                                                <input type="password" class="form-control"
                                                    placeholder="Masukkan Ulangi Password" name="UlangiPassword"
                                                    id="confirmPassword" required>
                                                <button class="btn btn-outline-secondary" type="button"
                                                    id="toggleConfirmPassword">
                                                    <i class="fas fa-eye" id="eyeIconConfirm"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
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
        // Toggle password visibility for Password field
        const togglePasswordBtn = document.getElementById('togglePassword');
        if (togglePasswordBtn) {
            togglePasswordBtn.addEventListener('click', function() {
                const passwordField = document.getElementById('password');
                const eyeIcon = document.getElementById('eyeIcon');

                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    eyeIcon.classList.remove('fa-eye');
                    eyeIcon.classList.add('fa-eye-slash');
                } else {
                    passwordField.type = 'password';
                    eyeIcon.classList.remove('fa-eye-slash');
                    eyeIcon.classList.add('fa-eye');
                }
            });
        }

        // Toggle password visibility for Confirm Password field
        const toggleConfirmPasswordBtn = document.getElementById('toggleConfirmPassword');
        if (toggleConfirmPasswordBtn) {
            toggleConfirmPasswordBtn.addEventListener('click', function() {
                const confirmPasswordField = document.getElementById('confirmPassword');
                const eyeIconConfirm = document.getElementById('eyeIconConfirm');

                if (confirmPasswordField.type === 'password') {
                    confirmPasswordField.type = 'text';
                    eyeIconConfirm.classList.remove('fa-eye');
                    eyeIconConfirm.classList.add('fa-eye-slash');
                } else {
                    confirmPasswordField.type = 'password';
                    eyeIconConfirm.classList.remove('fa-eye-slash');
                    eyeIconConfirm.classList.add('fa-eye');
                }
            });
        }

        $(document).ready(function() {
            // Initialize Flatpickr for date field
            $('#tanggal-registrasi').flatpickr({
                dateFormat: 'd/m/Y',
                allowInput: true
            });

            // Initialize Select2
            $('.select2').select2({
                placeholder: function() {
                    return $(this).data('placeholder') || 'Pilih opsi';
                },
                allowClear: true,
                width: '100%'
            });

            // Load existing data if edit mode
            @if (isset($data))
                loadKabupaten('{{ $data->IDProv }}', '{{ $data->IDKab }}', true);
                setTimeout(function() {
                    loadKecamatan('{{ $data->IDProv }}', '{{ $data->IDKab }}', '{{ $data->IDKec }}',
                        true);
                }, 500);
                setTimeout(function() {
                    loadDesa('{{ $data->IDProv }}', '{{ $data->IDKab }}', '{{ $data->IDKec }}',
                        '{{ $data->IDDesa }}', true);
                }, 1000);
            @endif

            // Provinsi change event
            $('#provinsi').on('change', function() {
                var idProv = $(this).val();
                $('#kabupaten').html('<option value="">Pilih Kabupaten</option>').trigger('change');
                $('#kecamatan').html('<option value="">Pilih Kecamatan</option>').trigger('change');
                $('#desa').html('<option value="">Pilih Desa</option>').trigger('change');

                if (idProv) {
                    loadKabupaten(idProv);
                }
            });

            // Kabupaten change event
            $('#kabupaten').on('change', function() {
                var idKab = $(this).val();
                var idProv = $('#provinsi').val();
                $('#kecamatan').html('<option value="">Pilih Kecamatan</option>').trigger('change');
                $('#desa').html('<option value="">Pilih Desa</option>').trigger('change');

                if (idKab && idProv) {
                    loadKecamatan(idProv, idKab);
                }
            });

            // Kecamatan change event
            $('#kecamatan').on('change', function() {
                var idKec = $(this).val();
                var idKab = $('#kabupaten').val();
                var idProv = $('#provinsi').val();
                $('#desa').html('<option value="">Pilih Desa</option>').trigger('change');

                if (idKec && idKab && idProv) {
                    loadDesa(idProv, idKab, idKec);
                }
            });

            function loadKabupaten(idProv, selectedKab = null, isEdit = false) {
                $.ajax({
                    url: "{{ url('manajemen-member/kabupaten') }}",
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
                        if (!isEdit) {
                            $('#kabupaten').trigger('change');
                        }
                    }
                });
            }

            function loadKecamatan(idProv, idKab, selectedKec = null, isEdit = false) {
                $.ajax({
                    url: "{{ url('manajemen-member/kecamatan') }}",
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
                        if (!isEdit) {
                            $('#kecamatan').trigger('change');
                        }
                    }
                });
            }

            function loadDesa(idProv, idKab, idKec, selectedDesa = null, isEdit = false) {
                $.ajax({
                    url: "{{ url('manajemen-member/desa') }}",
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
                        if (!isEdit) {
                            $('#desa').trigger('change');
                        }
                    }
                });
            }

            $('#form-input').on('submit', function(e) {
                e.preventDefault();

                // Validation
                if (!validateField('input[name="NamaPIC"]', 'Nama Apoteker Penanggung Jawab / PIC harus diisi')) return;
                if (!validateField('input[name="NamaUsaha"]', 'Nama Usaha harus diisi')) return;
                if (!validateField('input[name="NoHP"]', 'Nomor Handphone harus diisi')) return;
                if (!validateField('textarea[name="Alamat"]', 'Alamat harus diisi')) return;
                if (!validateField('select[name="IDProv"]', 'Provinsi harus dipilih')) return;
                if (!validateField('select[name="IDKab"]', 'Kabupaten harus dipilih')) return;
                if (!validateField('select[name="IDKec"]', 'Kecamatan harus dipilih')) return;
                if (!validateField('select[name="IDDesa"]', 'Desa harus dipilih')) return;

                // File validation for new records
                @if (!isset($data))
                    if (!validateFileField('input[name="FileNPWP"]', 'File NPWP harus diupload')) return;
                    if (!validateFileField('input[name="FileKTP"]', 'File KTP harus diupload')) return;
                    if (!validateFileField('input[name="FileSIA"]', 'File SIA/Surat Izin harus diupload'))
                        return;
                    if (!validateFileField('input[name="FileSIPA"]', 'File SIPA harus diupload')) return;
                    if (!validateFileField('input[name="FileCDOB"]', 'File CDOB harus diupload')) return;
                    if (!validateFileField('input[name="FileSpesimen"]', 'File Spesimen harus diupload'))
                        return;
                @endif

                var formData = new FormData(this);

                $.ajax({
                    url: "{{ url('manajemen-member/store') }}",
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then(function() {
                                window.location.href = "{{ url('manajemen-member') }}";
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: response.message || 'Terjadi kesalahan',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr) {
                        var errorMessage = 'Terjadi kesalahan';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMessage,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });

            function validateField(selector, message) {
                var field = $(selector);
                var value = field.val();
                if (!value || value.trim() === '') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: message,
                        confirmButtonText: 'OK'
                    });
                    field.focus();
                    return false;
                }
                return true;
            }

            function validateFileField(selector, message) {
                var field = $(selector);
                var files = field[0].files;
                if (!files || files.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: message,
                        confirmButtonText: 'OK'
                    });
                    field.focus();
                    return false;
                }
                return true;
            }
        });
    </script>
@endsection
