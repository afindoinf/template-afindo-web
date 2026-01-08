@extends('layouts.app')

@section('title')
{{ $title }}
@endsection
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css"
    integrity="sha512-EZSUkJWTjzDlspOoPSpUFR0o0Xy7jdzW//6qhUkoZ9c4StFkVsp9fbbd0O06p9ELS3H486m4wmrCELjza4JEog=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush

@push('scripts')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"
    integrity="sha512-8QFTrG0oeOiyWo/VM9Y8kgxdlCryqhIxVeRpWSezdRRAvarxVtwLnGroJgnVW9/XBRduxO/z1GblzPrMQoeuew=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
@endpush
@section('content')
<section>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Data User</h5>
                </div>
                <div class="card-body">
                    <form class="form" id="form-input" method="POST" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <input type="hidden" name="IDUser" id="IDUser" value="{{ my_encrypt(@$data->IDUser) }}" />
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nama User</label>
                                        <input type="text" class="form-control" placeholder="Masukkan Nama User"
                                            name="NamaLengkap" value="{{ @$data['NamaLengkap'] }}" autocomplete="new-password"
                                            required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nomor HP</label>
                                        <input type="phone" class="form-control" placeholder="Masukkan Nomor HP"
                                            name="NoHP" value="{{ @$data['NoHP'] }}" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="form-label">NIP</label>
                                        <input type="number" class="form-control" placeholder="Masukkan NIP"
                                            name="NIP" value="{{ @$data['NIP'] }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Level</label>
                                        <select class="form-select" id="cb-level" name="KodeLevel" required>
                                            <option value="">-- Pilih Level --</option>
                                            @foreach ($level as $key => $value)
                                            <option value="{{ $key }}"
                                                {{ @$data['KodeLevel'] == $key ? 'selected' : '' }}>
                                                {{ $value }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" placeholder="Masukkan Email"
                                            name="Email" value="{{ @$data['Email'] }}" required>
                                    </div>
                                    @if (!isset($data))
                                    <div class="form-password-toggle mb-3">
                                        <label class="form-label">Password</label>
                                        <div class="input-group input-group-merge">
                                            <input type="password" class="form-control"
                                                placeholder="Masukkan Password" name="Password" id="password-input"
                                                autocomplete="new-password"
                                                aria-describedby="password-toggle">
                                            <span class="input-group-text cursor-pointer" id="password-toggle">
                                                <i class="bx bx-hide" id="password-icon"></i>
                                            </span>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <div class="col-md-12">
                                    <x-image-upload
                                        id="foto-profile"
                                        name="FotoProfile"
                                        :value="@$data->FotoProfile ?? ''"
                                        :url="isset($data) && $data->FotoProfile ? route('private.file.user.photo', $data->FotoProfile) : ''"
                                        :panjang="1"
                                        :lebar="1" />
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Alamat</label>
                                        <input type="text" class="form-control" placeholder="Masukkan Alamat"
                                            name="AlamatUser" value="{{ @$data['AlamatUser'] }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions right" style="text-align: right;">
                            <button type="button" class="btn btn-secondary" onclick="history.back()">Kembali</button>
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
<script>
    $(document).ready(function() {

        $('.select2').select2({
            allowClear: true,
            placeholder: function() {
                return $(this).data('placeholder');
            }
        });

        // Function to toggle password field based on level selection
        function togglePasswordField() {
            var selectedLevel = $('#cb-level').val();
            var passwordField = $('.form-password-toggle');

            if (selectedLevel == '2') {
                passwordField.hide();
                $('#password-input').removeAttr('required');
            } else {
                passwordField.show();
                var isEdit = $('#IDUser').val() !== '';
                if (!isEdit) {
                    $('#password-input').attr('required', 'required');
                }
            }
        }

        // Initialize on page load
        togglePasswordField();

        // Handle level change
        $('#cb-level').on('change', function() {
            togglePasswordField();
        });

        $('#form-input').on('submit', function(e) {
            e.preventDefault();

            if (!validateField('input[name="NamaLengkap"]', 'Nama User harus diisi')) return;
            if (!validateField('input[name="NoHP"]', 'Nomor HP harus diisi')) return;
            if (!validateField('input[name="NIP"]', 'NIP harus diisi')) return;
            if (!validateField('select[name="KodeLevel"]', 'Level harus dipilih')) return;
            if (!validateField('input[name="Email"]', 'Email harus diisi')) return;

            // Validasi password hanya untuk add data dan jika KodeLevel bukan 2
            var isEdit = $('#IDUser').val() !== '';
            var selectedLevel = $('#cb-level').val();

            if (!isEdit && selectedLevel != '2' && !validateField('input[name="Password"]',
                    'Password harus diisi')) return;

            // Validasi NIP unik untuk add data
            if (!isEdit) {
                var nipValue = $('input[name="NIP"]').val();
                var nipExists = false;

                $.ajax({
                    url: "{{ url('manajemen-user/check-nip') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        nip: nipValue
                    },
                    async: false,
                    success: function(response) {
                        if (response.exists) {
                            nipExists = true;
                            Swal.fire({
                                icon: 'warning',
                                title: 'Peringatan',
                                text: 'NIP sudah digunakan, silakan gunakan NIP lain',
                                confirmButtonText: 'OK'
                            });
                        }
                    }
                });

                if (nipExists) return;
            }

            var formData = new FormData(this);

            $.ajax({
                url: "{{ url('manajemen-user/store') }}",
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
                            window.location.href = "{{ url('manajemen-user') }}";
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

        $('#password-toggle').on('click', function() {
            const passwordInput = $('#password-input');
            const icon = $('#password-icon');

            if (passwordInput.attr('type') === 'password') {
                passwordInput.attr('type', 'text');
                icon.removeClass('bx-hide').addClass('bx-show');
            } else {
                passwordInput.attr('type', 'password');
                icon.removeClass('bx-show').addClass('bx-hide');
            }
        });

        $(document).on('click', '#password-toggle', function() {
            const passwordInput = $('#password-input');
            const icon = $('#password-icon');

            if (passwordInput.attr('type') === 'password') {
                passwordInput.attr('type', 'text');
                icon.removeClass('bx-hide').addClass('bx-show');
            } else {
                passwordInput.attr('type', 'password');
                icon.removeClass('bx-show').addClass('bx-hide');
            }
        });
    });
</script>
@endsection