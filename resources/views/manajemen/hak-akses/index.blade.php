@extends("layouts.app")

@section("title")
    {{ $title }}
@endsection

@push("styles")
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
            min-width: 75px;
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

@section("content")
    <section id="configuration">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-content ">
                        <div class="card-body card-dashboard">
                            <!-- Alpine Component for Filter -->
                            <div class="custom-filter-half" x-data="hakAksesFilter">
                                <div class="filter-container-half">
                                    <div class="filter-row-half">
                                        <div class="filter-item-half">
                                            <div class="filter-label-half">Pencarian</div>
                                            <div class="input-group input-group-merge">
                                                <input type="text" class="form-control message-input"
                                                    placeholder="Cari nama level..." x-model="search"
                                                    @keydown.enter="applyFilter">
                                                <span class="message-actions input-group-text">
                                                    <i class='bx bx-search'></i>
                                                </span>
                                            </div>
                                        </div>

                                        <div class="filter-button-container-half">
                                            <button type="button" class="btn btn-primary btn-filter" @click="applyFilter">
                                                <i class="feather icon-search"></i> Cari
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- DataTable Component -->
                            <x-data-table :config="$config" table-id="hak-akses-datatable" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section("scripts")
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('hakAksesFilter', () => ({
                search: '',

                init() {
                    // Initialize global filter
                    window.customFilters = window.customFilters || {};
                    window.customFilters['hak-akses-datatable'] = {
                        cari: ''
                    };
                },

                applyFilter() {
                    // Update global filter object expected by DataTable Component
                    window.customFilters['hak-akses-datatable'] = {
                        cari: this.search
                    };

                    // Trigger DataTable Refresh
                    if (window.refreshDataTableHakaksesdatatable) {
                        window.refreshDataTableHakaksesdatatable();
                    }
                }
            }));
        });
    </script>
@endsection
