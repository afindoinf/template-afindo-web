@extends('layouts.app')

@section('title')
    {{ $title }}
@endsection
@push('style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
@endpush

@push('scripts')
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
@endpush
@section('content')
    <section>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Data Akses</h5>
                    </div>
                    <div class="card-body">
                            <form class="form" id="form-input" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="KodeLevel" value="{{ my_encrypt(@$data->KodeLevel) }}" />
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Nama Level <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control"
                                                    placeholder="Masukkan Nama Level" name="NamaLevel"
                                                    value="{{ @$data->NamaLevel }}" required>
                                                <div class="invalid-feedback"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Hak Akses</label>
                                            </div>
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Nama Fitur</th>
                                                        <th class="text-center">View</th>
                                                        <th class="text-center">Add</th>
                                                        <th class="text-center">Edit</th>
                                                        <th class="text-center">Delete</th>
                                                        <th class="text-center">Print</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $no = 1;
                                                    @endphp
                                                    @foreach ($fitur as $item)
                                                        <tr>
                                                            <td>{{ $no++ }} <input type="hidden" name="KodeFitur[]"
                                                                    value="{{ $item->KodeFitur }}"></td>
                                                            <td>{{ $item->NamaFitur }}</td>
                                                            <td class="text-center">
                                                                <div class="skin skin-square">
                                                                    <input type="checkbox" name="ViewData[]" value="1"
                                                                        {{ $item->ViewData ? 'checked' : '' }}>
                                                                </div>
                                                            </td>
                                                            <td class="text-center">
                                                                <div class="skin skin-square">
                                                                    <input type="checkbox" name="AddData[]" value="1"
                                                                        {{ $item->AddData ? 'checked' : '' }}>
                                                                </div>
                                                            </td>
                                                            <td class="text-center">
                                                                <div class="skin skin-square">
                                                                    <input type="checkbox" name="EditData[]" value="1"
                                                                        {{ $item->EditData ? 'checked' : '' }}>
                                                                </div>
                                                            </td>
                                                            <td class="text-center">
                                                                <div class="skin skin-square">
                                                                    <input type="checkbox" name="DeleteData[]"
                                                                        value="1"
                                                                        {{ $item->DeleteData ? 'checked' : '' }}>
                                                                </div>
                                                            </td>
                                                            <td class="text-center">
                                                                <div class="skin skin-square">
                                                                    <input type="checkbox" name="PrintData[]" value="1"
                                                                        {{ $item->PrintData ? 'checked' : '' }}>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="form-actions right mt-3" style="text-align: right;">
                                        <a href="{{ url('manajemen-hak-akses') }}" class="btn btn-secondary mr-2">
                                            <i class="bx bx-arrow-back"></i> Kembali
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bx bx-check"></i> {{ isset($data) ? 'Update' : 'Simpan' }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>

        // Fungsi untuk menampilkan SweetAlert
        function showSwal(type, title, message) {
            return Swal.fire({
                title: title,
                text: message,
                icon: type,
                confirmButtonText: 'OK'
            });
        }

        $(document).ready(function() {
            // Reset validation saat user mengetik
            $('input[name="NamaLevel"]').on('input', function() {
                $(this).removeClass('is-invalid');
                $(this).siblings('.invalid-feedback').text('');
            });

            $('#form-input').on('submit', function(e) {
                e.preventDefault();

                // Validasi form
                if (!validateField('input[name="NamaLevel"]', 'Nama Level harus diisi')) return;

                var formData = new FormData();

                formData.append('KodeLevel', $('input[name="KodeLevel"]').val());
                formData.append('NamaLevel', $('input[name="NamaLevel"]').val());

                $('#form-input').find('table tbody tr').each(function(i, v){
                    formData.append('KodeFitur[]', $(v).find('input[name="KodeFitur[]"]').val());
                    $(v).find('input[type="checkbox"]').each(function(i, v){
                        let val = $(v).is(':checked') ? 1 : 0;
                        formData.append($(v).attr('name'), val);
                    });
                });

                // Disable submit button
                var submitBtn = $(this).find('button[type="submit"]');
                var originalText = submitBtn.html();
                submitBtn.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin"></i> Menyimpan...');

                $.ajax({
                    url: "{{ url('manajemen-hak-akses/store') }}",
                    method: 'POST',
                    data: formData,
                    dataType: "json",
                    processData: false,
                    contentType: false,
                    cache: false,
                    headers: {
                        'X-CSRF-TOKEN':  '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.status === false) {
                            showSwal("warning", "Gagal", response.message);
                        } else {
                            showSwal("success", "Berhasil", response.message).then(function() {
                                window.location.href = "{{ url('manajemen-hak-akses') }}";
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let errors = xhr.responseJSON.errors;
                            let errorMessage = '';
                            $.each(errors, function(field, messages) {
                                errorMessage += messages[0] + '\n';

                                // Highlight field yang error
                                var fieldElement = $('[name="' + field + '"]');
                                if (fieldElement.length) {
                                    fieldElement.addClass('is-invalid');
                                    fieldElement.siblings('.invalid-feedback').text(messages[0]);
                                }
                            });
                            Swal.fire({
                                icon: 'error',
                                title: 'Validasi Error',
                                text: errorMessage,
                                confirmButtonText: 'OK'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Terjadi kesalahan pada server',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    complete: function() {
                        // Re-enable submit button
                        submitBtn.prop('disabled', false).html(originalText);
                    }
                });
            });
        });
    </script>
@endsection
