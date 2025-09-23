@extends('layouts.app')

@section('title')
    {{ $title }}
@endsection

@push('styles')
    <style>
        .custom-filter-half {
            margin-bottom: 20px;
            display: flex;
            justify-content: flex-end;
        }

        .filter-container-half {
            width: 50%;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 15px;
        }

        .filter-row-half {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: flex-end;
            width: 100%;
        }

        .filter-item-half {
            min-width: 200px;
            flex: 1;
        }

        .filter-label-half {
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 0.857rem;
        }

        .filter-button-container-half {
            display: flex;
            align-items: flex-end;
            /* min-width: 150px; */
        }

        @media (max-width: 768px) {
            .custom-filter-half {
                justify-content: stretch;
            }

            .filter-container-half {
                width: 100%;
                align-items: stretch;
            }

            .filter-row-half {
                flex-direction: column;
                align-items: stretch;
                justify-content: stretch;
            }

            .filter-item-half {
                min-width: 100%;
                width: 100%;
            }

            .filter-button-container-half {
                min-width: 100%;
            }
        }
    </style>
@endpush
@section('content')
    <section id="configuration">
        <div class="row">
            <div class="col-12">
                <div class="card-body card-dashboard">
                    <div class="nav-align-top mb-4">
                        <ul class="nav nav-pills mb-3" role="tablist">
                            <li class="nav-item">
                                <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                                    data-bs-target="#navs-tabs-line-top-home" aria-controls="navs-tabs-line-top-home"
                                    aria-selected="true">
                                    Setting Umum
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                                    data-bs-target="#navs-tabs-line-top-profile" aria-controls="navs-tabs-line-top-profile"
                                    aria-selected="false">
                                    Setting Bank
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                                    data-bs-target="#navs-tabs-line-top-perusahaan"
                                    aria-controls="navs-tabs-line-top-perusahaan" aria-selected="false">
                                    Setting Perusahaan
                                </button>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="navs-tabs-line-top-home" role="tabpanel">
                                <div class="custom-filter-half">
                                    <div class="filter-container-half">
                                        <div class="filter-row-half">
                                            <div class="filter-item-half">
                                                <div class="filter-label-half">Pencarian</div>
                                                <div class="input-group input-group-merge">
                                                    <input type="text" class="form-control message-input"
                                                        id="filter-search" placeholder="Cari nama setting">
                                                    <span class="message-actions input-group-text">
                                                        <i class='bx bx-search'></i>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="filter-button-container-half">
                                                <button type="button" class="btn btn-primary btn-filter"
                                                    id="btn-apply-filter">
                                                    <i class="feather icon-search"></i> Cari
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- DataTable Component -->
                                <x-data-table :config="$config" table-id="setting-datatable" />
                            </div>
                            <div class="tab-pane fade" id="navs-tabs-line-top-profile" role="tabpanel">
                                <div class="custom-filter-half">
                                    <div class="filter-container-half">
                                        <div class="filter-row-half">
                                            <div class="filter-item-half">
                                                <div class="filter-label-half">Pencarian</div>
                                                <div class="input-group input-group-merge">
                                                    <input type="text" class="form-control message-input"
                                                        id="filter-bank-search" placeholder="Cari nama bank">
                                                    <span class="message-actions input-group-text">
                                                        <i class='bx bx-search'></i>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="filter-button-container-half">
                                                <button type="button" class="btn btn-primary btn-filter"
                                                    id="btn-bank-apply-filter">
                                                    <i class="feather icon-search"></i> Cari
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- DataTable Component -->
                                <x-data-table :config="$configBank" table-id="bank-datatable" />
                            </div>
                            <div class="tab-pane fade" id="navs-tabs-line-top-perusahaan" role="tabpanel">
                                <div class="custom-filter-half">
                                    <div class="filter-container-half">
                                        <div class="filter-row-half">
                                            <div class="filter-item-half">
                                                <div class="filter-label-half">Pencarian</div>
                                                <div class="input-group input-group-merge">
                                                    <input type="text" class="form-control message-input"
                                                        id="filter-bank-search" placeholder="Cari nama bank">
                                                    <span class="message-actions input-group-text">
                                                        <i class='bx bx-search'></i>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="filter-button-container-half">
                                                <button type="button" class="btn btn-primary btn-filter"
                                                    id="btn-bank-apply-filter">
                                                    <i class="feather icon-search"></i> Cari
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- DataTable Component -->
                                <x-data-table :config="$configPerusahaan" table-id="perusahaan-datatable" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Setting</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editForm" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" id="editNoSetting" name="NoSetting">

                        <div class="mb-3">
                            <label for="editNamaSetting" class="form-label">Nama Setting</label>
                            <input type="text" class="form-control" id="editNamaSetting" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="editValue1" class="form-label">Value 1</label>
                            <input type="text" class="form-control" id="editValue1" name="Value1">
                            <input type="file" class="form-control" id="editValue1File" name="Value1"
                                style="display: none;">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Bank Modal -->
    <div class="modal fade" id="addBankModal" tabindex="-1" aria-labelledby="addBankModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addBankModalLabel">Tambah Data Bank</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addBankForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="addBankNama" class="form-label">Nama Bank <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="addBankNama" name="nama_bank" required>
                        </div>

                        <div class="mb-3">
                            <label for="addBankNoRekening" class="form-label">No. Rekening <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="addBankNoRekening" name="no_rekening"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="addBankPemilik" class="form-label">Nama Pemilik <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="addBankPemilik" name="nama_pemilik" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Bank Modal -->
    <div class="modal fade" id="editBankModal" tabindex="-1" aria-labelledby="editBankModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editBankModalLabel">Edit Data Bank</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editBankForm">
                    <div class="modal-body">
                        <input type="hidden" id="editBankId" name="id">

                        <div class="mb-3">
                            <label for="editBankNama" class="form-label">Nama Bank <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="editBankNama" name="nama_bank" required>
                        </div>

                        <div class="mb-3">
                            <label for="editBankNoRekening" class="form-label">No. Rekening <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="editBankNoRekening" name="no_rekening"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="editBankPemilik" class="form-label">Nama Pemilik <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="editBankPemilik" name="nama_pemilik"
                                required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            window.customFilters = {
                'setting-datatable': {
                    cari: ''
                },
                'bank-datatable': {
                    cari: ''
                },
                'perusahaan-datatable': {
                    cari: ''
                }
            };

            $('#btn-apply-filter').on('click', function() {
                var filterData = {
                    cari: $('#filter-search').val()
                };

                window.customFilters['setting-datatable'] = filterData;

                if (window.refreshDataTableSettingdatatable) {
                    window.refreshDataTableSettingdatatable();
                }
            });

            $('#btn-bank-apply-filter').on('click', function() {
                var filterData = {
                    cari: $('#filter-bank-search').val()
                };

                window.customFilters['bank-datatable'] = filterData;

                if (window.refreshDataTableBankdatatable) {
                    window.refreshDataTableBankdatatable();
                }
            });

            $('#btn-perusahaan-apply-filter').on('click', function() {
                var filterData = {
                    cari: $('#filter-perusahaan-search').val()
                };

                window.customFilters['perusahaan-datatable'] = filterData;

                if (window.refreshDataTablePerusahaandatatable) {
                    window.refreshDataTablePerusahaandatatable();
                }
            });

            setTimeout(function() {
                $('#btn-apply-filter').click();
            }, 500);
        });

        function openAddBankModal() {
            $('#addBankForm')[0].reset();
            $('#addBankModal').modal('show');
        }

        function editBank(id, namaBank, noRekening, namaPemilik) {
            $('#editBankId').val(id);
            $('#editBankNama').val(namaBank);
            $('#editBankNoRekening').val(noRekening);
            $('#editBankPemilik').val(namaPemilik);
            $('#editBankModal').modal('show');
        }

        $('#addBankForm').on('submit', function(e) {
            e.preventDefault();

            var formData = $(this).serialize();

            $.ajax({
                url: '{{ url('sistem-setting/store-bank') }}',
                type: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.status) {
                        $('#addBankModal').modal('hide');
                        // Refresh bank datatable
                        if (window.refreshDataTableBankdatatable) {
                            window.refreshDataTableBankdatatable();
                        }
                        // Show success message
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan!',
                        text: 'Terjadi kesalahan: ' + error
                    });
                }
            });
        });

        $('#editBankForm').on('submit', function(e) {
            e.preventDefault();

            var formData = $(this).serialize();

            $.ajax({
                url: '{{ url('sistem-setting/update-bank') }}',
                type: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.status) {
                        $('#editBankModal').modal('hide');
                        // Refresh bank datatable
                        if (window.refreshDataTableBankdatatable) {
                            window.refreshDataTableBankdatatable();
                        }
                        // Show success message
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan!',
                        text: 'Terjadi kesalahan: ' + error
                    });
                }
            });
        });

        function editSetting(noSetting, namaSetting, value1, value3) {
            $('#editNoSetting').val(noSetting);
            $('#editNamaSetting').val(namaSetting);

            if (value3 === 'file') {
                $('#editValue1').hide();
                $('#editValue1File').show().val('');
            } else {
                $('#editValue1File').hide();
                $('#editValue1').show().val(value1);
            }
        }

        $(document).on('change', '.switch-input', function() {
            var $this = $(this);
            var $row = $this.closest('tr');
            var noSetting = $row.data('dataId');
            var status = $this.is(':checked');

            if (!noSetting) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Data setting tidak ditemukan'
                });
                return;
            }
            $this.prop('disabled', true);

            $.ajax({
                url: '{{ url('sistem-setting/update-status') }}',
                type: 'POST',
                data: {
                    NoSetting: noSetting,
                    status: status ? 1 : 0
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.status) {
                        // Show success message
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                        if (window.refreshDataTablePerusahaandatatable) {
                            window.refreshDataTablePerusahaandatatable();
                        }
                    } else {
                        $this.prop('checked', !status);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message
                        });
                    }
                },
                error: function(xhr, status, error) {
                    $this.prop('checked', !status);
                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan!',
                        text: 'Terjadi kesalahan: ' + error
                    });
                },
                complete: function() {
                    $this.prop('disabled', false);
                }
            });
        });

        $('#editForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);

            $.ajax({
                url: '{{ url('sistem-setting/update') }}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.status) {
                        $('#editModal').modal('hide');
                        if (window.refreshDataTableSettingdatatable) {
                            window.refreshDataTableSettingdatatable();
                        }
                        if (window.refreshDataTablePerusahaandatatable) {
                            window.refreshDataTablePerusahaandatatable();
                        }
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan!',
                        text: 'Terjadi kesalahan: ' + error
                    });
                }
            });
        });
    </script>
@endsection
