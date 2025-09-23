@extends('layouts.app')

@section('title')
    {{ $title }}
@endsection

@section('content')
    <section>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ isset($data) ? 'Edit' : 'Tambah' }} Tipe Produk</h5>
                    </div>
                    <div class="card-body">
                        <form class="form" id="form-input" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="IDProdukTipe" id="IDProdukTipe"
                                value="{{ my_encrypt(@$data->IDProdukTipe) }}" />
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Nama Tipe Produk</label>
                                            <input type="text" class="form-control"
                                                placeholder="Masukkan Nama Tipe Produk" name="NamaProdukTipe"
                                                value="{{ @$data['NamaProdukTipe'] }}" required>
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
    <script>
        $(document).ready(function() {
            $('#form-input').on('submit', function(e) {
                e.preventDefault();

                if (!validateField('input[name="NamaProdukTipe"]', 'Nama Tipe Produk harus diisi')) return;

                var formData = new FormData(this);

                $.ajax({
                    url: "{{ url('manajemen-tipe-produk/store') }}",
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
                                    "{{ url('manajemen-tipe-produk') }}";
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
