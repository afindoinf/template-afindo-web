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

        .filter-container-kurir {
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

        .filter-button-container-kurir {
            display: flex;
            align-items: flex-end;
            min-width: 100px;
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

            .filter-container-kurir {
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

            .filter-button-container-kurir {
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
                                            <div class="filter-label-half">Status Kirim</div>
                                            <select class="form-control select2" id="filter-status" data-allow-clear="true">
                                                <option value="">Semua Status</option>
                                                <option value="DISIAPKAN">Belum Dikirim</option>
                                                <option value="DIKIRIM">Dikirim</option>
                                            </select>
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
                            <div class="custom-filter-half">
                                <div class="filter-container-kurir">
                                    <div class="filter-row-half">
                                        <div class="filter-item-half">
                                            <div class="filter-label-half">Kurir</div>
                                            <select class="form-control select2" id="select-kurir" data-allow-clear="true">
                                                <option value="">Pilih Kurir</option>
                                                @foreach ($kurirList as $kurir)
                                                    <option value="{{ my_encrypt($kurir['IDUser']) }}">
                                                        {{ $kurir['NamaLengkap'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="filter-button-container-kurir">
                                            <button type="button" class="btn btn-primary" id="btn-kirim">
                                                Tugaskan
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- DataTable Component -->
                            <x-data-table :config="$config" table-id="pengiriman-pesanan-datatable" :checkboxCondition="$checkboxCondition" />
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
            $('#btn-kirim').on('click', function() {
                var selectedIds = window.getSelectedIdsPengirimanpesanandatatable();
                var selectedKurir = $('#select-kurir').val();

                if (selectedIds.length === 0) {
                    Swal.fire({
                        title: 'Peringatan',
                        text: 'Silakan pilih minimal satu data.',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                if (!selectedKurir) {
                    Swal.fire({
                        title: 'Peringatan',
                        text: 'Silakan pilih kurir terlebih dahulu.',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                // Konfirmasi sebelum mengirim
                Swal.fire({
                    title: 'Konfirmasi',
                    text: 'Apakah Anda yakin ingin menugaskan ' + selectedIds.length +
                        ' pesanan ke kurir yang dipilih?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Tugaskan',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ url('/pengiriman-pesanan/tugaskan') }}',
                            type: 'POST',
                            data: {
                                ids: selectedIds,
                                kurir: selectedKurir,
                                _token: '{{ csrf_token() }}'
                            },
                            beforeSend: function() {
                                Swal.fire({
                                    title: 'Memproses...',
                                    text: 'Sedang menugaskan pesanan ke kurir.',
                                    allowOutsideClick: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    }
                                });
                            },
                            success: function(response) {
                                Swal.fire({
                                    title: 'Berhasil',
                                    text: 'Pesanan berhasil ditugaskan ke kurir.',
                                    icon: 'success',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    location.reload();
                                });
                            },
                            error: function(xhr, status, error) {
                                var errorMessage =
                                    'Terjadi kesalahan saat menugaskan pesanan.';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMessage = xhr.responseJSON.message;
                                }
                                Swal.fire({
                                    title: 'Error',
                                    text: errorMessage,
                                    icon: 'error',
                                    confirmButtonText: 'OK'
                                });
                            }
                        });
                    }
                });
            });

            const select2 = $('.select2');
            if (select2.length) {
                select2.each(function() {
                    var $this = $(this);
                    var placeholder = 'Pilih Opsi';

                    // Set placeholder berdasarkan ID
                    if ($this.attr('id') === 'filter-member') {
                        placeholder = 'Pilih Member';
                    }
                    if ($this.attr('id') === 'select-kurir') {
                        placeholder = 'Pilih Kurir';
                    }

                    $this.wrap('<div class="position-relative"></div>').select2({
                        placeholder: placeholder,
                        dropdownParent: $this.parent(),
                        allowClear: true
                    });
                });
            }

            const dateRangePicker = document.querySelector('#filter-tanggal');
            if (dateRangePicker) {
                // Set default date range (1 month ago to today)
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
                'pengiriman-pesanan-datatable': {
                    tanggal: dateRangePicker ? dateRangePicker.value : '',
                    member: '',
                    status: ''
                }
            };

            $('#btn-apply-filter').on('click', function() {
                var filterData = {
                    tanggal: $('#filter-tanggal').val(),
                    member: $('#filter-member').val(),
                    status: $('#filter-status').val()
                };

                window.customFilters['pengiriman-pesanan-datatable'] = filterData;

                if (window.refreshDataTablePengirimanpesanandatatable) {
                    window.refreshDataTablePengirimanpesanandatatable();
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

        // Helper function untuk format tanggal
        function formatDate(date) {
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            return `${day}-${month}-${year}`;
        }
    </script>
@endsection
