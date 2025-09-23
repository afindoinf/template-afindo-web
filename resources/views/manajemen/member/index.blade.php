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
            width: 70%;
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
            min-width: 100px;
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
<<<<<<< HEAD
            /* min-width: 150px; */
=======
            min-width: 75px;
>>>>>>> c310eff8b6ae1b29d4af95c0cc3a1cb9ea07b134
        }

        /* Mobile Responsive */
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
                <div class="card">
                    <div class="card-content collapse show">
                        <div class="card-body card-dashboard">
                            <div class="custom-filter-half">
                                <div class="filter-container-half">
                                    <div class="filter-row-half">
                                        <div class="filter-item-half">
                                            <div class="filter-label-half">Status</div>
                                            <div class="input-group input-group-merge">
                                                <select class="form-select select2" id="filter-status">
                                                    <option value="">Semua</option>
                                                    <option value="1">Terverifikasi</option>
                                                    <option value="0">Belum Terverifikasi</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="filter-item-half">
                                            <div class="filter-label-half">Pencarian</div>
                                            <div class="input-group input-group-merge">
                                                <input type="text" class="form-control message-input" id="filter-search"
                                                    placeholder="Cari nama usaha, PIC, no HP, email, dll...">
                                                <span class="message-actions input-group-text">
                                                    <i class='bx bx-search'></i>
                                                </span>
                                            </div>
                                        </div>

                                        <div class="filter-button-container-half">
                                            <button type="button" class="btn btn-primary btn-filter" id="btn-apply-filter">
                                                <i class="feather icon-search"></i> Cari
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- DataTable Component -->
                            <x-data-table :config="$config" table-id="member-datatable" />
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

            // Initialize global filter object dengan nilai awal
            window.customFilters = {
                'member-datatable': {
                    cari: '',
                    IsVerified: ''
                }
            };

            $('#btn-apply-filter').on('click', function() {
                var filterData = {
                    cari: $('#filter-search').val(),
                    IsVerified: $('#filter-status').val()
                };

                // Update global filter
                window.customFilters['member-datatable'] = filterData;

                // Refresh datatable
                if (window.refreshDataTableMemberdatatable) {
                    window.refreshDataTableMemberdatatable();
                }
            });

            // Auto load data pertama kali
            setTimeout(function() {
                $('#btn-apply-filter').click();
            }, 500);
        });

        // Fungsi export data member
        function exportMemberData() {
            // Ambil filter yang sedang aktif
            var currentFilters = window.customFilters['member-datatable'] || {};

            // Buat URL dengan parameter filter
            var exportUrl = '{{ url('manajemen-member/export') }}';
            var params = new URLSearchParams();

            // Tambahkan parameter filter ke URL
            if (currentFilters.cari) {
                params.append('cari', currentFilters.cari);
            }

            // Buka URL export di tab baru
            if (params.toString()) {
                exportUrl += '?' + params.toString();
            }

            // Tampilkan loading
            Swal.fire({
                title: 'Mengunduh Data...',
                text: 'Mohon tunggu, sedang memproses data untuk diunduh.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Download file
            window.location.href = exportUrl;

            // Tutup loading setelah 2 detik
            setTimeout(function() {
                Swal.close();
            }, 2000);
        }
    </script>
@endsection
