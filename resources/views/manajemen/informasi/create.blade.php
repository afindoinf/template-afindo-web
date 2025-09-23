@extends('layouts.app')

@section('title')
    {{ $title }}
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <!-- Hapus dropzone CSS karena sudah tidak digunakan -->
    <!-- Tambahkan dropify CSS jika belum ada di layout -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css"
        integrity="sha512-EZSUkJWTjzDlspOoPSpUFR0o0Xy7jdzW//6qhUkoZ9c4StFkVsp9fbbd0O06p9ELS3H486m4wmrCELjza4JEog=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush

@section('content')
    <section>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ isset($data) ? 'Edit' : 'Tambah' }} Informasi</h5>
                    </div>
                    <div class="card-body">
                        <form class="form" id="form-input" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="IDInfo" id="IDInfo" value="{{ my_encrypt(@$data->IDInfo) }}" />
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Judul Informasi</label>
                                            <input type="text" class="form-control"
                                                placeholder="Masukkan Judul Informasi" name="Judul"
                                                value="{{ @$data['Judul'] }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Gambar</label>
                                            <x-image-upload
                                                id="gambar"
                                                name="Gambar"
                                                :value="@$data['Gambar'] ?? ''"
                                                :url="@$data['Gambar'] ? asset('storage/informasi/' . $data['Gambar']) : ''"
                                                :panjang="9"
                                                :lebar="16"
                                            />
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
    <!-- Hapus dropzone.js karena sudah tidak digunakan -->
    <!-- Tambahkan dropify dan cropper JS jika belum ada di layout -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"
        integrity="sha512-8QFTrG0oeOiyWo/VM9Y8kgxdlCryqhIxVeRpWSezdRRAvarxVtwLnGroJgnVW9/XBRduxO/z1GblzPrMQoeuew=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        $(document).ready(function() {
            $('#form-input').on('submit', function(e) {
                e.preventDefault();

                if (!validateField('input[name="Judul"]', 'Judul Informasi harus diisi')) return;

                var formData = new FormData(this);
                submitForm(formData);
            });

            function submitForm(formData) {
                $.ajax({
                    url: "{{ url('manajemen-informasi/store') }}",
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
                                window.location.href = "{{ url('manajemen-informasi') }}";
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON?.errors;
                        if (errors) {
                            $.each(errors, function(field, message) {
                                Swal.fire('Error', message[0], 'error');
                            });
                        } else {
                            Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
                        }
                    }
                });
            }

            function validateField(selector, message) {
                const field = $(selector);
                if (!field.val() || field.val().trim() === '') {
                    Swal.fire('Error', message, 'error');
                    field.focus();
                    return false;
                }
                return true;
            }
        });
    </script>
@endsection
