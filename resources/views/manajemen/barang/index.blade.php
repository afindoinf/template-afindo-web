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
            width: 80%;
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
                                            <select class="form-control select2" id="filter-produk-tipe"
                                                data-allow-clear="true">
                                                <option value="">Semua</option>
                                                @foreach ($produkTipeList as $produkTipe)
                                                    <option value="{{ $produkTipe['IDProdukTipe'] }}">
                                                        {{ $produkTipe['NamaProdukTipe'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="filter-item-half">
                                            <div class="filter-label-half">Pencarian</div>
                                            <div class="input-group input-group-merge">
                                                <input type="text" class="form-control message-input" id="filter-search"
                                                    placeholder="Cari kode barang, nama barang, brand, dll...">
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
                            <x-data-table :config="$config" table-id="barang-datatable" />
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
            const select2 = $('.select2');
            if (select2.length) {
                select2.each(function() {
                    var $this = $(this);
                    $this.wrap('<div class="position-relative"></div>').select2({
                        placeholder: 'Pilih Tipe Produk',
                        dropdownParent: $this.parent()
                    });
                });
            }
            // Initialize global filter object dengan nilai awal
            window.customFilters = {
                'barang-datatable': {
                    cari: '',
                    IDProdukTipe: ''
                }
            };

            $('#btn-apply-filter').on('click', function() {
                var filterData = {
                    cari: $('#filter-search').val(),
                    IDProdukTipe: $('#filter-produk-tipe').val()
                };

                // Update global filter
                window.customFilters['barang-datatable'] = filterData;

                // Refresh datatable
                if (window.refreshDataTableBarangdatatable) {
                    window.refreshDataTableBarangdatatable();
                }
            });

            // Auto load data pertama kali
            setTimeout(function() {
                $('#btn-apply-filter').click();
            }, 500);
        });
    </script>
@endsection
