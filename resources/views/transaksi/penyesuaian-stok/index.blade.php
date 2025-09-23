@extends('layouts.app')

@section('title')
    {{ $title }}
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <style>
        .custom-filter-half {
            margin-bottom: 20px;
            display: flex;
            justify-content: flex-end;
        }

        .filter-container-half {
            width: 85%;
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
                                            <div class="filter-label-half">Periode Transaksi</div>
                                            <input type="text" class="form-control" id="filter-tanggal"
                                                placeholder="Pilih rentang tanggal" readonly>
                                        </div>
                                        <div class="filter-item-half">
                                            <div class="filter-label-half">Pencarian</div>
                                            <div class="input-group input-group-merge">
                                                <input type="text" class="form-control message-input" id="filter-search"
                                                    placeholder="Cari no penyesuaian, kode batch, dll...">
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
                            <x-data-table :config="$config" table-id="penyesuaian-stok-datatable" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="{{ asset('assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script>
        $(document).ready(function() {
            const dateRangePicker = document.querySelector('#filter-tanggal');
            if (dateRangePicker) {
                const today = new Date();
                const oneMonthAgo = new Date();
                oneMonthAgo.setMonth(today.getMonth() - 1);

                const defaultRange = formatDate(oneMonthAgo) + ' - ' + formatDate(today);
                dateRangePicker.value = defaultRange;

                flatpickr(dateRangePicker, {
                    mode: 'range',
                    dateFormat: 'd-m-Y',
                    defaultDate: [oneMonthAgo, today],
                    locale: {
                        rangeSeparator: ' - '
                    }
                });
            }

            window.customFilters = {
                'penyesuaian-stok-datatable': {
                    cari: '',
                    tanggal: dateRangePicker ? dateRangePicker.value : ''
                }
            };

            $('#btn-apply-filter').on('click', function() {
                var filterData = {
                    cari: $('#filter-search').val(),
                    tanggal: $('#filter-tanggal').val()
                };

                window.customFilters['penyesuaian-stok-datatable'] = filterData;

                if (window.refreshDataTablePenyesuaianstokdatatable) {
                    window.refreshDataTablePenyesuaianstokdatatable();
                }
            });

            setTimeout(function() {
                $('#btn-apply-filter').click();
            }, 500);

            $('#filter-tanggal').on('keypress', function(e) {
                if (e.which === 13) { // Enter key
                    $('#btn-apply-filter').click();
                }
            });
        });

        function formatDate(date) {
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            return `${day}-${month}-${year}`;
        }
    </script>
@endsection
