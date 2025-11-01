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
                <div class="card">
                    <div class="card-content">
                        <div class="card-body">
                            <div class="filter-container mb-4">
                                <div class="filter-input-container row w-100">
                                    <div class="col-md-4 filter-group">
                                        <label>Pencarian</label>
                                        <div class="input-group input-group-merge">
                                            <input type="text" class="form-control message-input" id="filter-search"
                                                placeholder="Cari ID informasi, judul informasi, dll...">
                                            <span class="message-actions input-group-text">
                                                <i class='bx bx-search'></i>
                                            </span>
                                        </div>
                                    </div>
                                     <div class="col-md-4 filter-group">
                                        <label>Pencarian</label>
                                        <div class="input-group input-group-merge">
                                            <input type="text" class="form-control message-input" id="filter-search"
                                                placeholder="Cari ID informasi, judul informasi, dll...">
                                            <span class="message-actions input-group-text">
                                                <i class='bx bx-search'></i>
                                            </span>
                                        </div>
                                    </div>
                                     <div class="col-md-4 filter-group">
                                        <label>Pencarian</label>
                                        <div class="input-group input-group-merge">
                                            <input type="text" class="form-control message-input" id="filter-search"
                                                placeholder="Cari ID informasi, judul informasi, dll...">
                                            <span class="message-actions input-group-text">
                                                <i class='bx bx-search'></i>
                                            </span>
                                        </div>
                                    </div>

                                </div>

                                <div class="filter-button-container">
                                    <button type="button" class="btn btn-primary btn-filter" id="btn-apply-filter">
                                        <i class="feather icon-search"></i> Cari
                                    </button>
                                </div>
                            </div>
                            <!-- DataTable Component -->
                            <x-data-table :config="$config" table-id="informasi-datatable" />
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
                'informasi-datatable': {
                    cari: ''
                }
            };

            $('#btn-apply-filter').on('click', function() {
                var filterData = {
                    cari: $('#filter-search').val()
                };

                // Update global filter
                window.customFilters['informasi-datatable'] = filterData;

                // Refresh datatable
                if (window.refreshDataTableInformasidatatable) {
                    window.refreshDataTableInformasidatatable();
                }
            });

            // Auto load data pertama kali
            setTimeout(function() {
                $('#btn-apply-filter').click();
            }, 500);
        });
    </script>
@endsection
