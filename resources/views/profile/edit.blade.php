@extends('layouts.app')

@section('title')
    Edit Profil
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
@endpush

@section('content')
    <section>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Edit Profil</h5>
                    </div>
                    <div class="card-body">
                        <form class="form" id="form-profile" method="POST">
                            @csrf
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">ID User</label>
                                            <input type="text" class="form-control" value="{{ @$data['IDUser'] }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Username</label>
                                            <input type="text" class="form-control" value="{{ @$data['Username'] }}" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Nama User <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" placeholder="Masukkan Nama User"
                                                name="NamaLengkap" value="{{ @$data['NamaLengkap'] }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">NIP</label>
                                            <input type="text" class="form-control" placeholder="Masukkan NIP"
                                                name="NIP" value="{{ @$data['NIP'] }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control" placeholder="Masukkan Email"
                                                name="Email" value="{{ @$data['Email'] }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Nomor HP</label>
                                            <input type="text" class="form-control" placeholder="Masukkan Nomor HP"
                                                name="NoHP" value="{{ @$data['NoHP'] }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Alamat</label>
                                            <textarea class="form-control" placeholder="Masukkan Alamat" name="AlamatUser" rows="3">{{ @$data['AlamatUser'] }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4">
                                <h6 class="mb-3">Ubah Password</h6>
                                <small class="text-muted mb-3 d-block">Kosongkan jika tidak ingin mengubah password</small>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Password Baru</label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" placeholder="Masukkan Password Baru"
                                                    name="password" id="password" autocomplete="new-password">
                                                <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                                    <i class="bx bx-show" id="eyeIcon"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Konfirmasi Password Baru</label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" placeholder="Konfirmasi Password Baru"
                                                    name="password_confirmation" id="confirmPassword" autocomplete="new-password">
                                                <button type="button" class="btn btn-outline-secondary" id="toggleConfirmPassword">
                                                    <i class="bx bx-show" id="eyeIconConfirm"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <div class="text-end">
                                        <button type="button" class="btn btn-secondary me-2" onclick="window.history.back()">
                                            <i class="bx bx-x d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">Batal</span>
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bx bx-check d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">Simpan</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script>
        const togglePasswordBtn = document.getElementById('togglePassword');
        if (togglePasswordBtn) {
            togglePasswordBtn.addEventListener('click', function() {
                const passwordField = document.getElementById('password');
                const eyeIcon = document.getElementById('eyeIcon');

                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    eyeIcon.classList.remove('bx-show');
                    eyeIcon.classList.add('bx-hide');
                } else {
                    passwordField.type = 'password';
                    eyeIcon.classList.remove('bx-hide');
                    eyeIcon.classList.add('bx-show');
                }
            });
        }

        const toggleConfirmPasswordBtn = document.getElementById('toggleConfirmPassword');
        if (toggleConfirmPasswordBtn) {
            toggleConfirmPasswordBtn.addEventListener('click', function() {
                const confirmPasswordField = document.getElementById('confirmPassword');
                const eyeIconConfirm = document.getElementById('eyeIconConfirm');

                if (confirmPasswordField.type === 'password') {
                    confirmPasswordField.type = 'text';
                    eyeIconConfirm.classList.remove('bx-show');
                    eyeIconConfirm.classList.add('bx-hide');
                } else {
                    confirmPasswordField.type = 'password';
                    eyeIconConfirm.classList.remove('bx-hide');
                    eyeIconConfirm.classList.add('bx-show');
                }
            });
        }

        $(document).ready(function() {
            $('#form-profile').on('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(this);

                $.ajax({
                    url: '{{ route("profile.update") }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                // Reload halaman untuk memperbarui data di toolbar
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Terjadi kesalahan saat memproses data';

                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            const errors = xhr.responseJSON.errors;
                            errorMessage = Object.values(errors).flat().join('\n');
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: errorMessage
                        });
                    }
                });
            });
        });
    </script>
@endpush
