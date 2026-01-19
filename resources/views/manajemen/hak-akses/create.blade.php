@extends("layouts.app")

@section("title")
    {{ $title }}
@endsection
@push("style")
    <link rel="stylesheet" href="{{ asset("assets/vendor/libs/select2/select2.css") }}" />
@endpush

@push("scripts")
    <script src="{{ asset("assets/vendor/libs/select2/select2.js") }}"></script>
@endpush
@section("content")
    <section x-data="hakAksesForm()">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Data Akses</h5>
                    </div>
                    <div class="card-body">
                        <form class="form" @submit.prevent="submitForm" autocomplete="off">
                            @csrf
                            <input type="hidden" name="KodeLevel" x-ref="kodeLevel"
                                value="{{ my_encrypt(@$data->KodeLevel) }}" />
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Nama Level <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control"
                                                :class="{ 'is-invalid': errors.NamaLevel }"
                                                placeholder="Masukkan Nama Level" name="NamaLevel" x-model="form.NamaLevel"
                                                required>
                                            <div class="invalid-feedback" x-text="errors.NamaLevel"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Hak Akses</label>
                                        </div>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama Fitur</th>
                                                    <th class="text-center">View</th>
                                                    <th class="text-center">Add</th>
                                                    <th class="text-center">Edit</th>
                                                    <th class="text-center">Delete</th>
                                                    <th class="text-center">Print</th>
                                                </tr>
                                            </thead>
                                            <tbody x-ref="accessTable">
                                                @php
                                                    $no = 1;
                                                @endphp
                                                @foreach ($fitur as $item)
                                                    <tr>
                                                        <td>{{ $no++ }} <input type="hidden" name="KodeFitur[]"
                                                                value="{{ $item->KodeFitur }}"></td>
                                                        <td>{{ $item->NamaFitur }}</td>
                                                        <td class="text-center">
                                                            <div class="skin skin-square">
                                                                <input type="checkbox" name="ViewData[]" value="1"
                                                                    {{ $item->ViewData ? "checked" : "" }}>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="skin skin-square">
                                                                <input type="checkbox" name="AddData[]" value="1"
                                                                    {{ $item->AddData ? "checked" : "" }}>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="skin skin-square">
                                                                <input type="checkbox" name="EditData[]" value="1"
                                                                    {{ $item->EditData ? "checked" : "" }}>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="skin skin-square">
                                                                <input type="checkbox" name="DeleteData[]" value="1"
                                                                    {{ $item->DeleteData ? "checked" : "" }}>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="skin skin-square">
                                                                <input type="checkbox" name="PrintData[]" value="1"
                                                                    {{ $item->PrintData ? "checked" : "" }}>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="form-actions right mt-3" style="text-align: right;">
                                    <a href="{{ url("manajemen-hak-akses") }}" class="btn btn-secondary mr-2">
                                        <i class="bx bx-arrow-back"></i> Kembali
                                    </a>
                                    <button type="submit" class="btn btn-primary" :disabled="isLoading">
                                        <i class="bx" :class="isLoading ? 'bx-loader-alt bx-spin' : 'bx-check'"></i>
                                        <span
                                            x-text="isLoading ? 'Menyimpan...' : '{{ isset($data) ? "Update" : "Simpan" }}'"></span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section("scripts")
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('hakAksesForm', () => ({
                form: {
                    NamaLevel: '{{ @$data->NamaLevel }}',
                },
                errors: {},
                isLoading: false,

                async submitForm() {
                    this.isLoading = true;
                    this.errors = {}; // Reset errors

                    const createFormData = () => {
                        const formData = new FormData();
                        formData.append('KodeLevel', this.$refs.kodeLevel.value);
                        formData.append('NamaLevel', this.form.NamaLevel);
                        formData.append('_token', '{{ csrf_token() }}');

                        // Manual Table Construction to ensure existing logic is preserved
                        // Loop through each row in tbody
                        const rows = this.$refs.accessTable.querySelectorAll('tr');
                        rows.forEach((row) => {
                            // KodeFitur
                            const kodeFitur = row.querySelector(
                                'input[name="KodeFitur[]"]').value;
                            formData.append('KodeFitur[]', kodeFitur);

                            // Checkboxes
                            const checkboxes = row.querySelectorAll(
                                'input[type="checkbox"]');
                            checkboxes.forEach((checkbox) => {
                                const name = checkbox.getAttribute('name');
                                const val = checkbox.checked ? 1 : 0;
                                formData.append(name, val);
                            });
                        });
                        return formData;
                    };

                    try {
                        const response = await fetch("{{ url("manajemen-hak-akses/store") }}", {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                            },
                            body: createFormData()
                        });

                        const result = await response.json();

                        if (!response.ok) {
                            if (response.status === 422) {
                                // Validation Errors
                                this.processValidationErrors(result.errors);
                            } else {
                                Swal.fire("Error", result.message || "Terjadi kesalahan server",
                                    "error");
                            }
                        } else {
                            if (result.status) {
                                Swal.fire("Berhasil", result.message, "success").then(() => {
                                    window.location.href =
                                        "{{ url("manajemen-hak-akses") }}";
                                });
                            } else {
                                Swal.fire("Gagal", result.message, "warning");
                            }
                        }

                    } catch (error) {
                        console.error(error);
                        Swal.fire("Error", "Terjadi kesalahan jaringan atau server", "error");
                    } finally {
                        this.isLoading = false;
                    }
                },

                processValidationErrors(errors) {
                    // Map Laravel errors to Alpine errors object
                    for (const [key, messages] of Object.entries(errors)) {
                        this.errors[key] = messages[0];
                    }
                    Swal.fire("Validasi Error", "Mohon periksa kembali inputan anda", "error");
                }
            }));
        });
    </script>
@endsection
