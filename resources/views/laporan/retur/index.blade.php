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
            width: 75%;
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
                                            <div class="filter-label-half">Periode Transaksi</div>
                                            <input type="text" class="form-control" id="filter-tanggal"
                                                placeholder="Pilih rentang tanggal" readonly>
                                        </div>
                                        <div class="filter-item-half">
                                            <div class="filter-label-half">Member</div>
                                            <select class="form-control select2" id="filter-member" data-allow-clear="true">
                                                <option value="">Semua Member</option>
                                                @foreach ($personList as $person)
                                                    <option value="{{ my_encrypt($person['IDPerson']) }}">
                                                        {{ $person['NamaUsaha'] }}
                                                    </option>
                                                @endforeach
                                            </select>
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
                            <x-data-table :config="$config" table-id="laporan-retur-datatable" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="{{ asset('assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Initialize Select2
            const select2 = $('.select2');
            if (select2.length) {
                select2.each(function() {
                    var $this = $(this);
                    var placeholder = 'Pilih Opsi';

                    if ($this.attr('id') === 'filter-member') {
                        placeholder = 'Pilih Member';
                    }

                    $this.wrap('<div class="position-relative"></div>').select2({
                        placeholder: placeholder,
                        dropdownParent: $this.parent(),
                        allowClear: true
                    });
                });
            }

            // Initialize Flatpickr untuk date range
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

            // Initialize global filter object
            window.customFilters = {
                'laporan-retur-datatable': {
                    tanggal: dateRangePicker ? dateRangePicker.value : '',
                    member: ''
                }
            };

            // Event handlers untuk PDF dan Excel export dengan filter
            $(document).on('click', '#printPdfLink', function(e) {
                e.preventDefault();
                var baseUrl = $(this).attr('href');
                var filters = window.customFilters['laporan-retur-datatable'] || {};
                
                var params = new URLSearchParams();
                if (filters.tanggal) params.append('tanggal', filters.tanggal);
                if (filters.member) params.append('member', filters.member);
                
                var finalUrl = baseUrl + (baseUrl.includes('?') ? '&' : '?') + params.toString();
                window.open(finalUrl, '_blank');
            });

            $(document).on('click', '#exportExcelLink', function(e) {
                e.preventDefault();
                var baseUrl = $(this).attr('href');
                var filters = window.customFilters['laporan-retur-datatable'] || {};
                
                var params = new URLSearchParams();
                if (filters.tanggal) params.append('tanggal', filters.tanggal);
                if (filters.member) params.append('member', filters.member);
                
                var finalUrl = baseUrl + (baseUrl.includes('?') ? '&' : '?') + params.toString();
                window.location.href = finalUrl;
            });

            $('#btn-apply-filter').on('click', function() {
                var filterData = {
                    tanggal: $('#filter-tanggal').val(),
                    member: $('#filter-member').val()
                };

                window.customFilters['laporan-retur-datatable'] = filterData;

                if (window.refreshDataTableLaporanreturdatatable) {
                    window.refreshDataTableLaporanreturdatatable();
                }
            });

            // Auto load data pertama kali
            setTimeout(function() {
                $('#btn-apply-filter').click();
            }, 500);

            $('#filter-tanggal').on('keypress', function(e) {
                if (e.which === 13) {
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
