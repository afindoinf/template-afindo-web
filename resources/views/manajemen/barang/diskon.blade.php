@extends('layouts.app')

@section('title')
    {{ $title }}
@endsection

@push('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
    <section>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Setting Diskon</h5>
                    </div>
                    <div class="card-body">
                        <form class="form" id="form-input" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="IDBarang" value="{{ my_encrypt(@$data['IDBarang']) }}" />
                            <input type="hidden" name="IDSatuan" value="{{ my_encrypt(@$data['IDSatuan']) }}" />
                            <div class="row mb-1">
                                <label class="col-sm-3 col-form-label" style="font-size: 14px"><strong>Nama
                                        Barang</strong></label>

                                <label class="col-sm-9 col-form-label"
                                    style="font-size: 14px">{{ @$data['NamaBarang'] }}</label>
                            </div>
                            <div class="row mb-1">
                                <label class="col-sm-3 col-form-label"
                                    style="font-size: 14px"><strong>Satuan</strong></label>

                                <label class="col-sm-9 col-form-label"
                                    style="font-size: 14px">{{ @$data['NamaSatuan'] }}</label>
                            </div>
                            <div class="row mb-1">
                                <label class="col-sm-3 col-form-label" style="font-size: 14px"><strong>Harga
                                        Beli</strong></label>

                                <label class="col-sm-9 col-form-label" style="font-size: 14px">Rp.
                                    {{ number_format(@$data['LastHargaBeli'] ?? @$data['HargaBeli'], 0, ',', '.') }}</label>
                            </div>
                            <div class="row mb-5">
                                <label class="col-sm-3 col-form-label" style="font-size: 14px"><strong>Harga
                                        Jual</strong></label>

                                <label class="col-sm-9 col-form-label" style="font-size: 14px">Rp.
                                    {{ number_format(@$data['HargaJual'] ?? 0, 0, ',', '.') }}</label>
                            </div>
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-md-12 mb-2">
                                        <h5 class="mb-1">Setting Diskon</h5>
                                        <small class="text-danger">kosongkan Jumlah Atas jika tidak ada batas diskon</small>
                                    </div>
                                    <div class="col-md-12 table-responsive text-nowrap">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Jumlah Bawah</th>
                                                    <th>Jumlah Atas</th>
                                                    <th>Diskon (%)</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-border-bottom-0">
                                                @if (isset($diskon) && $diskon)
                                                    @foreach ($diskon as $i => $item)
                                                        <tr>
                                                            <td class="text-center">{{ $i + 1 }}.</td>
                                                            <td class="text-center">
                                                                <input type="number" name="JumlahBawah[]"
                                                                    class="form-control jumlah-bawah"
                                                                    value="{{ $item->JumlahBawah ?? 1 }}" step="1"
                                                                    min="1">
                                                            </td>
                                                            <td class="text-center">
                                                                <input type="number" name="JumlahAtas[]"
                                                                    class="form-control jumlah-atas"
                                                                    value="{{ $item->JumlahAtas }}" step="1"
                                                                    placeholder="kosongkan untuk tidak ada batas"
                                                                    min="1" readonly>
                                                            </td>
                                                            <td class="text-center">
                                                                <input type="number" name="ProsenDiskon[]"
                                                                    class="form-control" step="any"
                                                                    value="{{ $item->ProsenDiskon }}">
                                                            </td>
                                                            <td class="text-center">
                                                                <a href="#" class="text-danger hapus-row"
                                                                    style="font-size: 18px;">
                                                                    <i class="bx bx-trash"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td class="text-center"></td>
                                                        <td class="text-center">
                                                            <input type="number" name="JumlahBawah[]"
                                                                class="form-control jumlah-bawah" value="1"
                                                                step="1" min="1" required>
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="number" name="JumlahAtas[]"
                                                                class="form-control jumlah-atas" step="1"
                                                                min="1" placeholder="kosongkan untuk tidak ada batas"
                                                                readonly>
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="number" name="ProsenDiskon[]" class="form-control"
                                                                step="any" value="0" required>
                                                        </td>
                                                        <td class="text-center">
                                                            <a href="#" class="text-danger hapus-row"
                                                                style="display: none; font-size: 18px;">
                                                                <i class="bx bx-trash"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="5" class="text-center">
                                                        <button type="button" id="tambah-diskon" style="width: 100%;"
                                                            class="btn btn-primary">Tambah
                                                            Diskon</button>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions right mt-4" style="text-align: right;">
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
    <script>
        $(document).ready(function() {
            let rowCounter = 2;

            $('#form-input').on('submit', function(e) {
                e.preventDefault();

                const submitBtn = $(this).find('button[type="submit"]');
                const originalText = submitBtn.text();

                submitBtn.prop('disabled', true).html(
                    '<i class="bx bx-loader-alt bx-spin"></i> Menyimpan...');
                const formData = new FormData(this);

                $.ajax({
                    url: '{{ url('manajemen-barang/store-diskon') }}',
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
                            text: 'Data diskon berhasil disimpan!',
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



            $('#tambah-diskon').click(function() {
                // Ambil nilai JumlahBawah dari row terakhir
                const lastRow = $('.table tbody tr:last');
                const lastJumlahBawah = lastRow.find('input[name="JumlahBawah[]"]').val();
                const newJumlahBawah = lastJumlahBawah ? parseInt(lastJumlahBawah) + 1 : 1;
                
                const newRow = `
                    <tr>
                        <td class="text-center">${rowCounter}</td>
                        <td class="text-center">
                            <input type="number" name="JumlahBawah[]" class="form-control jumlah-bawah"
                                value="${newJumlahBawah}" step="1" min="1" required>
                        </td>
                        <td class="text-center">
                            <input type="number" name="JumlahAtas[]" class="form-control jumlah-atas"
                                placeholder="kosongkan untuk tidak ada batas" step="1" min="1" readonly>
                        </td>
                        <td class="text-center">
                            <input type="number" name="ProsenDiskon[]" class="form-control"
                                step="any" value="0" required>
                        </td>
                        <td class="text-center">
                            <a href="#" class="text-danger hapus-row" style="font-size: 18px;">
                                <i class="bx bx-trash"></i>
                            </a>
                        </td>
                    </tr>
                `;

                $('.table tbody').append(newRow);

                rowCounter++;
                updateRowNumbers();
                toggleDeleteButtons();
                updateJumlahAtas();
            });

            $(document).on('click', '.hapus-row', function(e) {
                e.preventDefault();
                const row = $(this).closest('tr');

                Swal.fire({
                    title: 'Hapus Diskon?',
                    text: 'Apakah Anda yakin ingin menghapus diskon ini?',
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
                        updateJumlahAtas();

                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: 'Diskon berhasil dihapus.',
                            showConfirmButton: false,
                            timer: 1000
                        });
                    }
                });
            });

            function updateRowNumbers() {
                $('.table tbody tr').each(function(index) {
                    $(this).find('td:first').text((index + 1) + '.');
                });
            }

            function toggleDeleteButtons() {
                const totalRows = $('.table tbody tr').length;
                if (totalRows > 1) {
                    // Sembunyikan semua tombol hapus
                    $('.hapus-row').hide();
                    // Tampilkan hanya tombol hapus pada row terakhir
                    $('.table tbody tr:last .hapus-row').show();
                } else {
                    $('.hapus-row').hide();
                }
            }

            function updateJumlahAtas() {
                $('.table tbody tr').each(function(index) {
                    const currentRow = $(this);
                    const nextRow = currentRow.next('tr');

                    if (nextRow.length > 0) {
                        const jumlahBawahNext = nextRow.find('input[name="JumlahBawah[]"]').val();
                        if (jumlahBawahNext && jumlahBawahNext !== '') {
                            currentRow.find('input[name="JumlahAtas[]"]').val((jumlahBawahNext - 1));
                        } else {
                            currentRow.find('input[name="JumlahAtas[]"]').val('');
                        }
                    } else {
                        // Baris terakhir, kosongkan jumlah atas
                        currentRow.find('input[name="JumlahAtas[]"]').val('');
                    }
                });
            }

            // Event listener untuk perubahan JumlahBawah
            $(document).on('input', 'input[name="JumlahBawah[]"]', function() {
                updateJumlahAtas();
            });

            toggleDeleteButtons();
            updateJumlahAtas();
        });
    </script>
@endsection
