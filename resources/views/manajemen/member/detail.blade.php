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
                        <h5 class="mb-0">Detail Member</h5>
                        @if(isset($data) && $data->IsVerified == 1)
                            <span class="badge bg-success">Terverifikasi</span>
                        @else
                            <span class="badge bg-warning">Belum Terverifikasi</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Tanggal Registrasi</label>
                                        <input type="text" class="form-control"
                                            value="{{ isset($data['TglRegistrasi']) ? date('d-m-Y', strtotime(@$data['TglRegistrasi'])) : '-' }}"
                                            readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nama PIC</label>
                                        <input type="text" class="form-control"
                                            value="{{ @$data['NamaPIC'] ?? '-' }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nama Usaha</label>
                                        <input type="text" class="form-control"
                                            value="{{ @$data['NamaUsaha'] ?? '-' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Nomor Handphone</label>
                                        <input type="text" class="form-control"
                                            value="{{ @$data['NoHP'] ?? '-' }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">NPWP</label>
                                        <input type="text" class="form-control"
                                            value="{{ @$data['NPWP'] ?? '-' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">File NPWP</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control"
                                                value="{{ @$data['FileNPWP'] ?? 'Tidak ada file' }}" readonly>
                                            @if (isset($data['FileNPWP']) && $data['FileNPWP'])
                                                <a href="{{ asset('storage/filemember/' . $data['FileNPWP']) }}"
                                                    target="_blank" class="btn btn-outline-primary">
                                                    <i class="bx bx-cloud-download"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">KTP</label>
                                        <input type="text" class="form-control"
                                            value="{{ @$data['KTP'] ?? '-' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">File KTP</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control"
                                                value="{{ @$data['FileKTP'] ?? 'Tidak ada file' }}" readonly>
                                            @if (isset($data['FileKTP']) && $data['FileKTP'])
                                                <a href="{{ asset('storage/filemember/' . $data['FileKTP']) }}"
                                                    target="_blank" class="btn btn-outline-primary">
                                                    <i class="bx bx-cloud-download"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">SIA/Surat Izin</label>
                                        <input type="text" class="form-control"
                                            value="{{ @$data['SIA'] ?? '-' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">File SIA/Surat Izin</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control"
                                                value="{{ @$data['FileSIA'] ?? 'Tidak ada file' }}" readonly>
                                            @if (isset($data['FileSIA']) && $data['FileSIA'])
                                                <a href="{{ asset('storage/filemember/' . $data['FileSIA']) }}"
                                                    target="_blank" class="btn btn-outline-primary">
                                                    <i class="bx bx-cloud-download"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">SIPA</label>
                                        <input type="text" class="form-control"
                                            value="{{ @$data['SIPA'] ?? '-' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">File SIPA</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control"
                                                value="{{ @$data['FileSIPA'] ?? 'Tidak ada file' }}" readonly>
                                            @if (isset($data['FileSIPA']) && $data['FileSIPA'])
                                                <a href="{{ asset('storage/filemember/' . $data['FileSIPA']) }}"
                                                    target="_blank" class="btn btn-outline-primary">
                                                    <i class="bx bx-cloud-download"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">CDOB</label>
                                        <input type="text" class="form-control"
                                            value="{{ @$data['CDOB'] ?? '-' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">File CDOB</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control"
                                                value="{{ @$data['FileCDOB'] ?? 'Tidak ada file' }}" readonly>
                                            @if (isset($data['FileCDOB']) && $data['FileCDOB'])
                                                <a href="{{ asset('storage/filemember/' . $data['FileCDOB']) }}"
                                                    target="_blank" class="btn btn-outline-primary">
                                                    <i class="bx bx-cloud-download"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Spesimen</label>
                                        <input type="text" class="form-control"
                                            value="{{ @$data['Spesimen'] ?? '-' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">File Spesimen</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control"
                                                value="{{ @$data['FileSpesimen'] ?? 'Tidak ada file' }}" readonly>
                                            @if (isset($data['FileSpesimen']) && $data['FileSpesimen'])
                                                <a href="{{ asset('storage/filemember/' . $data['FileSpesimen']) }}"
                                                    target="_blank" class="btn btn-outline-primary">
                                                    <i class="bx bx-cloud-download"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Alamat</label>
                                        <textarea class="form-control" rows="3" readonly>{{ @$data['Alamat'] ?? '-' }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Provinsi</label>
                                        <input type="text" class="form-control"
                                            value="{{ @$data['NamaProv'] ?? '-' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Kabupaten</label>
                                        <input type="text" class="form-control"
                                            value="{{ @$data['NamaKab'] ?? '-' }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Kecamatan</label>
                                        <input type="text" class="form-control"
                                            value="{{ @$data['NamaKec'] ?? '-' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Desa</label>
                                        <input type="text" class="form-control"
                                            value="{{ @$data['NamaDesa'] ?? '-' }}" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions right" style="text-align: right;">
                            <a href="{{ url('manajemen-member') }}" class="btn btn-secondary">Batal</a>
                            @if(isset($data) && $data->IsVerified != 1)
                                <button type="button" class="btn btn-success" id="btn-verifikasi" 
                                    data-id="{{ my_encrypt($data->IDPerson) }}">Verifikasi</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#btn-verifikasi').on('click', function() {
                var idPerson = $(this).data('id');
                
                Swal.fire({
                    title: 'Konfirmasi Verifikasi',
                    text: 'Apakah Anda yakin ingin memverifikasi member ini?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Verifikasi!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ url('manajemen-member/verifikasi') }}",
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                id: idPerson
                            },
                            success: function(response) {
                                if (response.status) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: response.message,
                                        confirmButtonText: 'OK'
                                    }).then(function() {
                                        location.reload();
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
                    }
                });
            });
        });
    </script>
@endsection