@extends('layouts.app')

@section('title')
    {{ $title }}
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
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
                                            <div class="filter-label-half">Tipe Produk</div>
                                            <select class="form-control select2" id="filter-produk-tipe">
                                                <option value="">Semua Tipe Produk</option>
                                                @foreach ($produkTipeList as $produkTipe)
                                                    <option value="{{ $produkTipe['IDProdukTipe'] }}">
                                                        {{ $produkTipe['NamaProdukTipe'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="filter-item-half">
                                            <div class="filter-label-half">Pencarian</div>
                                            <input type="text" class="form-control" id="filter-cari"
                                                placeholder="Cari nama barang, kode batch, satuan...">
                                        </div>

                                        <div class="filter-button-container-half">
                                            <button type="button" class="btn btn-primary btn-filter" id="btn-apply-filter">
                                                <i class="bx bx-search"></i> Cari
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- DataTable Component -->
                            <x-data-table :config="$config" table-id="stok-datatable" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('.select2').select2({
                placeholder: 'Semua Tipe Produk',
                allowClear: true
            });

            // Initialize global filter object
            window.customFilters = {
                'stok-datatable': {
                    cari: '',
                    IDProdukTipe: ''
                }
            };

            $('#btn-apply-filter').on('click', function() {
                var filterData = {
                    cari: $('#filter-cari').val(),
                    IDProdukTipe: $('#filter-produk-tipe').val()
                };

                // Update global filter
                window.customFilters['stok-datatable'] = filterData;

                // Refresh datatable
                if (window.refreshDataTableStokdatatable) {
                    window.refreshDataTableStokdatatable();
                }
            });

            // Event handler untuk tombol PDF dengan parameter filter
            $(document).on('click', '#printPdfLink', function(e) {
                e.preventDefault();
                var baseUrl = $(this).attr('href');
                var filterParams = window.customFilters['stok-datatable'] || {};

                var params = new URLSearchParams();
                if (filterParams.cari) {
                    params.append('cari', filterParams.cari);
                }
                if (filterParams.IDProdukTipe) {
                    params.append('IDProdukTipe', filterParams.IDProdukTipe);
                }

                var finalUrl = baseUrl + (params.toString() ? '?' + params.toString() : '');
                window.open(finalUrl, '_blank');
            });

            // Event handler untuk tombol Excel dengan parameter filter
            $(document).on('click', '#exportExcelLink', function(e) {
                e.preventDefault();
                var baseUrl = $(this).attr('href');
                var filterParams = window.customFilters['stok-datatable'] || {};

                var params = new URLSearchParams();
                if (filterParams.cari) {
                    params.append('cari', filterParams.cari);
                }
                if (filterParams.IDProdukTipe) {
                    params.append('IDProdukTipe', filterParams.IDProdukTipe);
                }

                var finalUrl = baseUrl + (params.toString() ? '?' + params.toString() : '');
                window.location.href = finalUrl;
            });

            // Auto load data pertama kali
            setTimeout(function() {
                $('#btn-apply-filter').click();
            }, 500);

            // Event listener untuk Enter key pada input pencarian
            $('#filter-cari').on('keypress', function(e) {
                if (e.which === 13) { // Enter key
                    $('#btn-apply-filter').click();
                }
            });
        });
    </script>
@endsection
