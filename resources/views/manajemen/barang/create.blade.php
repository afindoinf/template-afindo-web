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
                        <h5 class="mb-0">{{ isset($data) ? 'Edit' : 'Tambah' }} Barang</h5>
                    </div>
                    <div class="card-body">
                        <form class="form" id="form-input" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="IDBarang" id="IDBarang"
                                value="{{ my_encrypt(@$data->IDBarang) }}" />
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Nama Barang</label>
                                            <input type="text" class="form-control" placeholder="Masukkan Nama Barang"
                                                name="NamaBarang" value="{{ @$data['NamaBarang'] }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Brand</label>
                                            <input type="text" class="form-control" placeholder="Masukkan Brand"
                                                name="Brand" value="{{ @$data['Brand'] }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Tipe Produk</label>
                                            <select class="form-control select2" name="IDProdukTipe" required>
                                                <option value="">Pilih Tipe Produk</option>
                                                @foreach ($produkTipeList as $tipe)
                                                    <option value="{{ $tipe->IDProdukTipe }}"
                                                        {{ @$data['IDProdukTipe'] == $tipe->IDProdukTipe ? 'selected' : '' }}>
                                                        {{ $tipe->NamaProdukTipe }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Kode Barang</label>
                                            <input type="text" class="form-control" placeholder="Masukkan Kode Barang"
                                                name="KodeBarang"
                                                value="{{ isset($data['KodeBarang']) ? $data['KodeBarang'] : $KodeBarang }}"
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Minimum Order</label>
                                            <input type="number" class="form-control" placeholder="Masukkan Min Order"
                                                name="MinOrder" value="{{ @$data['MinOrder'] }}" min="0">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Package</label>
                                            <input type="text" class="form-control" placeholder="Masukkan Package"
                                                name="Package" value="{{ @$data['Package'] }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Manufacture</label>
                                            <input type="text" class="form-control" placeholder="Masukkan Manufacture"
                                                name="Manufacture" value="{{ @$data['Manufacture'] }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">NIE</label>
                                            <input type="text" class="form-control" placeholder="Masukkan NIE"
                                                name="NIE" value="{{ @$data['NIE'] }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Status Retur</label>
                                            <select class="form-control select2" name="StatusRetur">
                                                <option value="">Pilih Status Retur</option>
                                                <option value="PRODUCT CAN BE RETURNED"
                                                    {{ @$data['StatusRetur'] == 'PRODUCT CAN BE RETURNED' ? 'selected' : '' }}>
                                                    PRODUCT CAN BE RETURNED</option>
                                                <option value="PRODUCT CANT BE RETURNED"
                                                    {{ @$data['StatusRetur'] == 'PRODUCT CANT BE RETURNED' ? 'selected' : '' }}>
                                                    PRODUCT CANT BE RETURNED</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Image Upload Section menggunakan komponen -->
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Gambar 1</label>
                                        <x-image-upload id="gambar1" name="Gambar1" :value="@$data['Gambar1'] ?? ''" :url="@$data['Gambar1'] ? asset('storage/barang/' . $data['Gambar1']) : ''"
                                            :panjang="9" :lebar="16" />
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Gambar 2</label>
                                        <x-image-upload id="gambar2" name="Gambar2" :value="@$data['Gambar2'] ?? ''" :url="@$data['Gambar2'] ? asset('storage/barang/' . $data['Gambar2']) : ''"
                                            :panjang="9" :lebar="16" />
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Gambar 3</label>
                                        <x-image-upload id="gambar3" name="Gambar3" :value="@$data['Gambar3'] ?? ''" :url="@$data['Gambar3'] ? asset('storage/barang/' . $data['Gambar3']) : ''"
                                            :panjang="9" :lebar="16" />
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Gambar 4</label>
                                        <x-image-upload id="gambar4" name="Gambar4" :value="@$data['Gambar4'] ?? ''"
                                            :url="@$data['Gambar4']
                                                ? asset('storage/barang/' . $data['Gambar4'])
                                                : ''" :panjang="9" :lebar="16" />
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
            $('.select2').select2({
                placeholder: function() {
                    return $(this).data('placeholder') || 'Pilih opsi';
                },
                allowClear: true,
                width: '100%'
            });

            $('#form-input').on('submit', function(e) {
                e.preventDefault();

                if (!validateField('input[name="KodeBarang"]', 'Kode Barang harus diisi')) return;
                if (!validateField('input[name="NamaBarang"]', 'Nama Barang harus diisi')) return;

                var formData = new FormData(this);
                submitForm(formData);
            });

            function submitForm(formData) {
                $.ajax({
                    url: "{{ url('manajemen-barang/store') }}",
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
                                window.location.href = "{{ url('manajemen-barang') }}";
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
