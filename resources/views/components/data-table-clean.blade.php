@push('styles')
    <!-- DataTables CSS untuk Frest -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css') }}">

    <style>
        .table-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .btn-input-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .length-menu-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .length-menu-wrapper label {
            margin: 0;
            font-weight: 500;
            color: #495057;
        }

        /* Hide default DataTables length menu */
        .dataTables_length {
            display: none !important;
        }

        /* Table nowrap and horizontal scroll */
        .table-scroll-wrapper {
            overflow-x: auto;
            width: 100%;
        }

        .table-nowrap {
            white-space: nowrap;
        }

        .table-nowrap th,
        .table-nowrap td {
            white-space: nowrap;
        }

        /* Ensure table doesn't break layout */
        .datatable.table-responsive {
            overflow-x: visible;
        }

        /* Force text alignment for DataTables */
        table.dataTable td.text-right,
        table.dataTable th.text-right {
            text-align: right !important;
        }

        table.dataTable td.text-center,
        table.dataTable th.text-center {
            text-align: center !important;
        }

        table.dataTable td.text-left,
        table.dataTable th.text-left {
            text-align: left !important;
        }

        /* Style untuk checkbox yang disabled */
        .checkbox-disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .no-select {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
    </style>
@endpush

@if (count($buttons) > 0)
    <div class="table-controls">
        <!-- Length Menu -->
        <div class="length-menu-wrapper">
            <select id="custom-length-{{ $tableId }}" class="form-select form-select-sm" style="width: auto;">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
                <option value="-1">Semua</option>
            </select>
            <span>entri</span>
        </div>

        <!-- Action Buttons -->
        <div class="btn-input-wrapper">
            @foreach (array_reverse($buttons) as $button)
                @if ($button['type'] == 'import' && $button['url'] != '')
                    <a class="btn btn-warning" href="{{ $button['url'] }}">{{ empty($button['label']) ? 'Import Excel' : $button['label'] }}</a>
                @endif

                @if ($button['type'] == 'excel')
                    @if ($button['url'] != '')
                        <a class="btn btn-primary" id="exportExcelLink" href="{{ $button['url'] }}">{{ empty($button['label']) ? 'Export Excel' : $button['label'] }}</a>
                    @else
                        <button id="exportExcelBtn-{{ $tableId }}" class="btn btn-primary">{{ empty($button['label']) ? 'Export Excel' : $button['label'] }}</button>
                    @endif
                @endif

                @if ($button['type'] == 'pdf')
                    @if ($button['url'] != '')
                        <a class="btn btn-primary" id="printPdfLink" href="{{ $button['url'] }}">{{ empty($button['label']) ? 'Print Pdf' : $button['label'] }}</a>
                    @else
                        <button id="printPdfBtn-{{ $tableId }}" class="btn btn-primary">{{ empty($button['label']) ? 'Print Pdf' : $button['label'] }}</button>
                    @endif
                @endif

                @if ($button['type'] == 'action')
                    @if (isset($button['options']))
                        <div class="btn-group">
                            <button type="button" class="btn btn-primary btn-min-width dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{ empty($button['label']) ? 'Aksi' : $button['label'] }}</button>
                            <div class="dropdown-menu">
                                @foreach ($button['options'] as $option)
                                    @if (!empty($button['method']))
                                        @if ($option['method'] == 'get')
                                            <a class="dropdown-item" href="javascript:void(0)" onclick="handleGetAction('{{ $option['url'] }}')">{{ $option['label'] }}</a>
                                        @elseif ($option['method'] == 'post')
                                            <a class="dropdown-item" href="javascript:void(0)" onclick="handlePostAction('{{ $option['url'] }}')">{{ $option['label'] }}</a>
                                        @endif
                                    @else
                                        <a class="dropdown-item" href="{{ $option['url'] }}">{{ $option['label'] }}</a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @else
                        @if (!empty($button['method']))
                            @if ($button['method'] == 'get')
                                <a class="btn btn-primary" href="javascript:void(0)" onclick="handleGetAction('{{ $button['url'] }}')">{{ $button['label'] }}</a>
                            @elseif ($button['method'] == 'post')
                                <a class="btn btn-primary" href="javascript:void(0)" onclick="handlePostAction('{{ $button['url'] }}')">{{ $button['label'] }}</a>
                            @endif
                        @else
                            <a href="{{ $button['url'] }}" class="btn btn-primary">{{ empty($button['label']) ? 'Aksi' : $button['label'] }}</a>
                        @endif
                    @endif
                @endif

                @if ($button['type'] == 'add' && $button['url'] != '')
                    <a class="btn btn-primary" href="{{ $button['url'] }}">{{ empty($button['label']) ? 'Tambah' : $button['label'] }}</a>
                @endif
            @endforeach
        </div>
    </div>
@else
    <!-- Jika tidak ada button, tetap tampilkan length menu -->
    <div class="table-controls">
        <div class="length-menu-wrapper">
            <select id="custom-length-{{ $tableId }}" class="form-select form-select-sm" style="width: auto;">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
                <option value="-1">Semua</option>
            </select>
            <span>entri</span>
        </div>
    </div>
@endif

<div class="datatable-container pt-0">
    <div class="">
        <table class="datatables-basic table table-bordered table-nowrap {{ $tableId }}" width="100%">
            <thead>
                <tr>
                    @foreach ($columns as $column)
                        @if ($column['name'] == 'checkbox')
                            <th><input type="checkbox" id="checkAll" class="form-check-input" /></th>
                        @else
                            <th>{{ $column['title'] ?? $column['name'] }}</th>
                        @endif
                    @endforeach
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
    <div class="datatable-footer"></div>
</div>

@push('scripts')
    <!-- DataTables JS untuk Frest -->
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>

    <script>
        var selectedIds = [];
        let {{ str_replace('-', '_', $tableId) }};

        // Function untuk evaluasi kondisi checkbox yang lebih fleksibel
        function evaluateCheckboxCondition(row, condition) {
            if (!condition) return true; // Jika tidak ada kondisi, tampilkan checkbox

            switch (condition.type) {
                case 'hide_when_equal':
                    return row[condition.field] !== condition.value;

                case 'show_when_equal':
                    return row[condition.field] === condition.value;

                case 'hide_when_not_equal':
                    return row[condition.field] === condition.value;

                case 'show_when_not_equal':
                    return row[condition.field] !== condition.value;

                case 'multiple_and':
                    return condition.conditions.every(function(cond) {
                        switch (cond.operator) {
                            case '==':
                            case '===':
                                return row[cond.field] === cond.value;
                            case '!=':
                            case '!==':
                                return row[cond.field] !== cond.value;
                            case '>':
                                return row[cond.field] > cond.value;
                            case '>=':
                                return row[cond.field] >= cond.value;
                            case '<':
                                return row[cond.field] < cond.value;
                            case '<=':
                                return row[cond.field] <= cond.value;
                            case 'in':
                                return cond.value.includes(row[cond.field]);
                            case 'not_in':
                                return !cond.value.includes(row[cond.field]);
                            default:
                                return true;
                        }
                    });

                case 'multiple_or':
                    return condition.conditions.some(function(cond) {
                        switch (cond.operator) {
                            case '==':
                            case '===':
                                return row[cond.field] === cond.value;
                            case '!=':
                            case '!==':
                                return row[cond.field] !== cond.value;
                            case '>':
                                return row[cond.field] > cond.value;
                            case '>=':
                                return row[cond.field] >= cond.value;
                            case '<':
                                return row[cond.field] < cond.value;
                            case '<=':
                                return row[cond.field] <= cond.value;
                            case 'in':
                                return cond.value.includes(row[cond.field]);
                            case 'not_in':
                                return !cond.value.includes(row[cond.field]);
                            default:
                                return true;
                        }
                    });

                case 'custom_function':
                    // Untuk kondisi yang sangat kompleks, bisa menggunakan function
                    if (typeof condition.evaluator === 'function') {
                        return condition.evaluator(row);
                    }
                    return true;

                default:
                    return true;
            }
        }

        $(document).ready(function() {
            {{ str_replace('-', '_', $tableId) }} = $('.{{ $tableId }}').DataTable({
                order: [],
                processing: true,
                serverSide: true,
                responsive: false,
                dom: '<"table-scroll-wrapper"t><"datatable-footer-relative"<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>>',
                searching: false,
                paging: {{ isset($paginate) && $paginate != true ? 'false' : 'true' }},
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
                ajax: {
                    url: "{{ $ajaxUrl }}",
                    data: function(d) {
                        @if (isset($paginate) && $paginate != true)
                            d.length = -1;
                        @endif

                        // Ambil data filter dari global variable
                        if (window.customFilters && window.customFilters['{{ $tableId }}']) {
                            $.extend(d, window.customFilters['{{ $tableId }}']);
                        }
                    }
                },
                columns: [
                    @foreach ($columns as $index => $column)
                        @if (isset($column['name']) && $column['name'] === 'checkbox')
                            {
                                data: null,
                                orderable: false,
                                searchable: false,
                                className: "text-center",
                                render: function(data, type, row) {
                                    @if(isset($checkboxCondition) && !empty($checkboxCondition))
                                        var condition = @json($checkboxCondition);
                                        var shouldShow = evaluateCheckboxCondition(row, condition);

                                        if (!shouldShow) {
                                            return '<span class="no-select text-muted">-</span>';
                                        }
                                    @endif

                                    return '<input type="checkbox" class="form-check-input chebok" data-can-select="true" />';
                                }
                            },
                        @else
                            {!! json_encode($column) !!},
                        @endif
                    @endforeach
                ],
                columnDefs: [
                    @foreach ($columns as $index => $column)
                        @if (isset($column['width']))
                            {
                                width: "{{ $column['width'] }}",
                                targets: {{ $index }}
                            },
                        @endif
                        @if (isset($column['data']) && $column['data'] === 'action')
                            {
                                targets: {{ $index }},
                                className: 'all',
                                orderable: false,
                                searchable: false
                            },
                        @endif
                    @endforeach
                ],
                language: {
                    sLengthMenu: '_MENU_',
                    search: '',
                    searchPlaceholder: 'Cari..',
                    sProcessing: 'Sedang memproses...',
                    sInfo: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ entri',
                    sInfoEmpty: 'Menampilkan 0 sampai 0 dari 0 entri',
                    sInfoFiltered: '(disaring dari _MAX_ entri keseluruhan)',
                    sZeroRecords: 'Tidak ditemukan data yang sesuai',
                    oPaginate: {
                        sFirst: 'Pertama',
                        sLast: 'Terakhir',
                        sNext: 'Selanjutnya',
                        sPrevious: 'Sebelumnya'
                    }
                },
                buttons: [
                    @php
                        $hasExcelButton = collect($buttons)->contains(function ($button) {
                            return $button['type'] === 'excel' && (!isset($button['url']) || $button['url'] === '');
                        });
                    @endphp
                    @if ($hasExcelButton)
                        {
                            extend: 'excelHtml5',
                            title: '{{ @$title }}',
                            className: 'btn btn-primary',
                            exportOptions: {
                                columns: @json($exportableColumns),
                                footer: true
                            }
                        },
                    @endif
                    @php
                        $hasPdfButton = collect($buttons)->contains(function ($button) {
                            return $button['type'] === 'pdf' && (!isset($button['url']) || $button['url'] === '');
                        });
                    @endphp
                    @if ($hasPdfButton)
                        {
                            extend: 'pdfHtml5',
                            orientation: 'landscape',
                            title: '{{ @$title }}',
                            className: 'btn btn-primary',
                            exportOptions: {
                                columns: @json($exportableColumns)
                            }
                        },
                    @endif
                ],
                initComplete: function() {
                    // Styling untuk form controls
                    $('.dataTables_filter .form-control').addClass('form-control-sm');
                    $('.dataTables_length select').addClass('form-select form-select-sm');
                }
            });

            // Export Excel dengan filter
            $('#exportExcelBtn-{{ $tableId }}').on('click', function() {
                {{ str_replace('-', '_', $tableId) }}.button('.buttons-excel').trigger();
            });

            // Print PDF dengan filter
            $('#printPdfBtn-{{ $tableId }}').on('click', function() {
                {{ str_replace('-', '_', $tableId) }}.button('.buttons-pdf').trigger();
            });

            // Enhanced Checkbox functionality dengan kondisi
            $('#checkAll').on('click', function() {
                var checked = $(this).prop('checked');
                $('.chebok[data-can-select="true"]').each(function() {
                    $(this).prop('checked', checked);
                    var id = $(this).closest('tr').data('id');
                    if (checked) {
                        if (!selectedIds.includes(id)) {
                            selectedIds.push(id);
                        }
                    } else {
                        selectedIds = selectedIds.filter(item => item !== id);
                    }
                });
                console.log('selectedIds : ', selectedIds);
            });

            // Individual checkbox change event
            $('.datatables-basic').on('change', '.chebok[data-can-select="true"]', function() {
                var id = $(this).closest('tr').data('id');
                if ($(this).prop('checked')) {
                    if (!selectedIds.includes(id)) {
                        selectedIds.push(id);
                    }
                } else {
                    selectedIds = selectedIds.filter(item => item !== id);
                }
                console.log('selectedIds : ', selectedIds);

                // Update check all status
                var totalSelectableCheckboxes = $('.chebok[data-can-select="true"]').length;
                var checkedSelectableCheckboxes = $('.chebok[data-can-select="true"]:checked').length;
                $('#checkAll').prop('checked', totalSelectableCheckboxes > 0 && checkedSelectableCheckboxes === totalSelectableCheckboxes);
            });

            // Maintain checkbox state after table redraw
            $('.datatables-basic').on('draw.dt', function() {
                $('.chebok[data-can-select="true"]').each(function() {
                    var rowId = $(this).closest('tr').data('id');
                    if (selectedIds.includes(rowId)) {
                        $(this).prop('checked', true);
                    }
                });

                // Update check all status
                var totalSelectableCheckboxes = $('.chebok[data-can-select="true"]').length;
                var checkedSelectableCheckboxes = $('.chebok[data-can-select="true"]:checked').length;
                $('#checkAll').prop('checked', totalSelectableCheckboxes > 0 && checkedSelectableCheckboxes === totalSelectableCheckboxes);
            });
        });

        // Function untuk refresh datatable dari luar
        window.refreshDataTable{{ ucfirst(str_replace('-', '', $tableId)) }} = function() {
            if ({{ str_replace('-', '_', $tableId) }}) {
                {{ str_replace('-', '_', $tableId) }}.ajax.reload();
            }
        };

        // Function untuk mengumpulkan ID yang dipilih (hanya yang bisa diselect)
        window.getSelectedIds{{ ucfirst(str_replace('-', '', $tableId)) }} = function() {
            var selectedIds = [];
            $('.{{ $tableId }} tbody tr').each(function() {
                var checkbox = $(this).find('.chebok[data-can-select="true"]');
                if (checkbox.is(':checked')) {
                    var rowId = $(this).attr('data-id');
                    if (rowId) {
                        selectedIds.push(rowId);
                    }
                }
            });
            return selectedIds;
        };

        // Function untuk handle GET action dengan multiple IDs
        window.handleGetActionWithIds{{ ucfirst(str_replace('-', '', $tableId)) }} = function(url) {
            var selectedIds = window.getSelectedIds{{ ucfirst(str_replace('-', '', $tableId)) }}();

            if (selectedIds.length === 0) {
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Silakan pilih minimal satu data yang dapat dipilih.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }

            // Build URL with multiple IDs
            var params = new URLSearchParams();
            selectedIds.forEach(function(id) {
                params.append('ids[]', id);
            });

            var finalUrl = url + '?' + params.toString();

            // Open in new window for printing
            window.open(finalUrl, '_blank');
        };

        // Event listener untuk refresh dari filter eksternal
        $(document).on('refreshDataTable', function() {
            if ({{ str_replace('-', '_', $tableId) }}) {
                {{ str_replace('-', '_', $tableId) }}.ajax.reload();
            }
        });

        $('#custom-length-{{ $tableId }}').on('change', function() {
            var length = $(this).val();
            {{ str_replace('-', '_', $tableId) }}.page.len(length).draw();
        });

        // Delete functionality (if needed)
        @php
            $hasDeleteButton = collect($buttons)->contains(function ($button) {
                return $button['type'] === 'delete';
            });
        @endphp
        @if ($hasDeleteButton)
            @php
                $deleteButton = collect($buttons)->firstWhere('type', 'delete');
                $deleteID = isset($deleteButton) && isset($deleteButton['param']) ? $deleteButton['param'] : [];
                $deleteUrl = isset($deleteButton) && isset($deleteButton['url']) ? $deleteButton['url'] : null;
            @endphp
            var deleteID = @json($deleteID);
            $('.{{ $tableId }}').on('draw.dt', function() {
                $('.{{ $tableId }} tbody tr').each(function() {
                    var row = $(this);
                    var deleteParams = {};
                    var hasData = false;

                    deleteID.forEach(function(key) {
                        var dataKey = 'data' + key.charAt(0).toUpperCase() + key.slice(1);
                        var dataValue = row.data(dataKey);
                        if (dataValue) {
                            hasData = true;
                        }
                        deleteParams[key] = dataValue;
                    });

                    if (hasData) {
                        var deleteButton = '<a style="padding:5px;" href="javascript:void(0)" onclick="deleteItem{{ str_replace('-', '', $tableId) }}(\'' + encodeURIComponent(JSON.stringify(deleteParams)) + '\')" class="text-danger"><i class="bx bx-trash"></i></a>';
                        row.find('td:last').append(deleteButton);
                    }
                });
            });

            window.deleteItem{{ str_replace('-', '', $tableId) }} = function(encodedParams) {
                var deleteParams = JSON.parse(decodeURIComponent(encodedParams));
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Item ini akan dihapus secara permanen.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ $deleteUrl }}',
                            method: 'POST',
                            dataType: 'json',
                            data: {
                                ...deleteParams,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(result) {
                                if (result.status) {
                                    Swal.fire('Dihapus!', 'Item berhasil dihapus.', 'success');
                                    {{ str_replace('-', '_', $tableId) }}.ajax.reload();
                                } else {
                                    Swal.fire('Error!', result.message, 'error');
                                }
                            },
                            error: function(xhr, status, error) {
                                Swal.fire('Error!', 'Gagal menghapus item.', 'error');
                            }
                        });
                    }
                });
            };
        @endif

        // Enhanced action handlers yang mempertimbangkan kondisi checkbox
        function handleGetAction(baseUrl) {
            var selectableIds = window.getSelectedIds{{ ucfirst(str_replace('-', '', $tableId)) }}();

            if (selectableIds.length > 0) {
                var queryString = selectableIds.map(function(id) {
                    return 'ids[]=' + id;
                }).join('&');
                window.location.href = baseUrl + '?' + queryString;
            } else {
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Silakan pilih setidaknya satu item yang dapat dipilih.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
            }
        }

        function handlePostAction(url) {
            var selectableIds = window.getSelectedIds{{ ucfirst(str_replace('-', '', $tableId)) }}();

            if (selectableIds.length > 0) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        ids: selectableIds,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.status === false) {
                            Swal.fire('Error!', response.message, 'error');
                            return false;
                        }

                        Swal.fire('Berhasil!', response.message, 'success');
                        $('.datatables-basic').DataTable().ajax.reload();
                        resetSelections();
                    },
                    error: function(xhr, status, error) {
                        Swal.fire('Error!', 'Terjadi kesalahan: ' + error, 'error');
                    }
                });
            } else {
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Silakan pilih setidaknya satu item yang dapat dipilih.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
            }
        }

        function resetSelections() {
            selectedIds = [];
            $('#checkAll').prop('checked', false);
            $('.chebok').prop('checked', false);
        }

        // Helper function untuk debugging kondisi
        window.debugCheckboxCondition = function() {
            $('.{{ $tableId }} tbody tr').each(function(index) {
                var rowData = {{ str_replace('-', '_', $tableId) }}.row(this).data();
                var checkbox = $(this).find('.chebok');
                var canSelect = checkbox.attr('data-can-select') === 'true';

                console.log('Row ' + index + ':', {
                    data: rowData,
                    canSelect: canSelect,
                    checkbox: checkbox.length > 0
                });
            });
        };
    </script>
@endpush
