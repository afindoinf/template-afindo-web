<!DOCTYPE html>
<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default"
    data-template="vertical-menu-template" data-assets-path="{{ asset('assets/') }}/">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Reset Password - PBF</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/logo/logo-mini.png') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/fontawesome.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/flag-icons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/theme-default.css') }}"
        class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/typeahead-js/typeahead.css') }}" />
    <!-- Vendor -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/@form-validation/umd/styles/index.min.css') }}" />

    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-auth.css') }}" />

    <!-- Custom Loading Styles -->
    <style>
        .app-brand-logo.demo {
            width: unset;
            height: unset;
        }

        .btn-loading {
            position: relative;
            pointer-events: none;
        }

        .btn-loading::after {
            content: '';
            position: absolute;
            width: 16px;
            height: 16px;
            top: 50%;
            left: 50%;
            margin-left: -8px;
            margin-top: -8px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: button-loading-spinner 1s ease infinite;
        }

        @keyframes button-loading-spinner {
            from {
                transform: rotate(0turn);
            }

            to {
                transform: rotate(1turn);
            }
        }

        .btn-loading .btn-text {
            visibility: hidden;
        }

        .fade-in {
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .notfound {
            position: relative;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notfound-content {
            max-width: 520px;
            width: 100%;
            line-height: 1.4;
            text-align: center;
            padding: 20px;
        }

        .notfound-404 {
            position: relative;
            height: 240px;
            margin-bottom: 20px;
        }

        .notfound-404 h1 {
            font-family: 'IBM Plex Sans', sans-serif;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            font-size: 180px;
            font-weight: 900;
            margin: 0;
            color: #262626;
            text-transform: uppercase;
            letter-spacing: -20px;
        }

        .notfound-404 h1>span {
            text-shadow: -8px 0 0 #fff;
        }

        .notfound-404 h3 {
            font-family: 'IBM Plex Sans', sans-serif;
            position: relative;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            color: #262626;
            margin: 0;
            letter-spacing: 3px;
            padding-left: 6px;
        }

        .notfound h2 {
            font-family: 'IBM Plex Sans', sans-serif;
            font-size: 20px;
            font-weight: 400;
            text-transform: uppercase;
            color: #000;
            margin-top: 0;
            margin-bottom: 25px;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
            z-index: 10;
        }

        .password-toggle:hover {
            color: #495057;
        }

        .form-password-toggle {
            position: relative;
        }
    </style>

    <!-- Helpers -->
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <script src="{{ asset('assets/vendor/js/template-customizer.js') }}"></script>
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{ asset('assets/js/config.js') }}"></script>
</head>

<body>
    <!-- Content -->
    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner py-4">
                @if($token == 'berlaku')
                <!-- Reset Password -->
                <div class="card">
                    <div class="card-body">
                        <!-- Logo -->
                        <div class="app-brand justify-content-center mb-4">
                            <a href="{{ url('') }}" class="app-brand-link gap-2">
                                <span class="app-brand-logo demo">
                                    <img src="{{ asset('assets/img/logo/_logo.png') }}" alt="branding logo"
                                        class="img-fluid" style="max-width: 200px; height: auto; object-fit: contain;">
                                </span>
                            </a>
                        </div>
                        <!-- /Logo -->

                        <h4 class="mb-2">Reset Password 🔒</h4>
                        <p class="mb-4">Masukkan password baru untuk akun Anda</p>

                        <form id="formResetPassword" class="mb-3" method="post" novalidate>
                            @csrf
                            <input name="user" type="hidden" value="{{ $user }}">
                            
                            <div class="mb-3 form-password-toggle">
                                <label for="newpassword" class="form-label">Password Baru</label>
                                <div class="input-group input-group-merge">
                                    <input type="password" class="form-control" id="newpassword" name="newpassword"
                                        placeholder="Masukkan password baru" autofocus />
                                    <span class="input-group-text cursor-pointer password-toggle" id="toggle-new">
                                        <i class="bx bx-hide"></i>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="mb-3 form-password-toggle">
                                <label for="confirmpassword" class="form-label">Konfirmasi Password Baru</label>
                                <div class="input-group input-group-merge">
                                    <input type="password" class="form-control" id="confirmpassword" name="confirmpassword"
                                        placeholder="Konfirmasi password baru" />
                                    <span class="input-group-text cursor-pointer password-toggle" id="toggle-confirm">
                                        <i class="bx bx-hide"></i>
                                    </span>
                                </div>
                            </div>
                            
                            <button class="btn btn-primary d-grid w-100" type="submit" id="reset-btn">
                                <span class="btn-text">Reset Password</span>
                            </button>
                        </form>

                        <!-- Error Message Display -->
                        <div id="error-message" class="alert alert-danger" style="display: none;" role="alert"></div>

                        <!-- Success Message Display -->
                        <div id="success-message" class="alert alert-success" style="display: none;" role="alert">
                        </div>

                        <div class="text-center">
                            <a href="{{ route('login') }}" class="d-flex align-items-center justify-content-center">
                                <i class="bx bx-chevron-left scaleX-n1-rtl"></i>
                                Kembali ke login
                            </a>
                        </div>
                    </div>
                </div>
                <!-- /Reset Password -->
                @else
                <!-- Expired Token -->
                <div class="notfound">
                    <div class="notfound-content">
                        <div class="notfound-404">
                            <h3>Oops! Link Expired</h3>
                            <h1><span>4</span><span>0</span><span>4</span></h1>
                        </div>
                        <h2>Maaf, link reset password telah kedaluwarsa</h2>
                        <p class="mb-4">Silakan lakukan permintaan reset password baru</p>
                        <div class="row">
                            <div class="col-12 mb-2">
                                <a href="{{ route('lupa-password') }}" class="btn btn-primary btn-block">
                                    <i class="bx bx-refresh"></i> Reset Password Baru
                                </a>
                            </div>
                            <div class="col-12">
                                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-block">
                                    <i class="bx bx-chevron-left"></i> Kembali ke Login
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Expired Token -->
                @endif
            </div>
        </div>
    </div>

    <!-- / Content -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/hammer/hammer.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/i18n/i18n.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/typeahead-js/typeahead.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('assets/vendor/libs/@form-validation/umd/bundle/popular.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Reset Password Script -->
    <script>
        class ResetPasswordHandler {
            constructor() {
                this.form = document.querySelector('#formResetPassword');
                this.submitBtn = document.querySelector('#reset-btn');
                this.errorDiv = document.querySelector('#error-message');
                this.successDiv = document.querySelector('#success-message');
                this.isSubmitting = false;
                this.validator = null;

                this.init();
            }

            init() {
                this.setupValidation();
                this.setupFormSubmission();
                this.setupPasswordToggle();
            }

            setupValidation() {
                if (!this.form) return;

                this.validator = FormValidation.formValidation(this.form, {
                    fields: {
                        newpassword: {
                            validators: {
                                notEmpty: {
                                    message: 'Password baru wajib diisi'
                                },
                                stringLength: {
                                    min: 6,
                                    max: 50,
                                    message: 'Password harus antara 6 dan 50 karakter'
                                }
                            }
                        },
                        confirmpassword: {
                            validators: {
                                notEmpty: {
                                    message: 'Konfirmasi password wajib diisi'
                                },
                                identical: {
                                    compare: function() {
                                        return document.querySelector('#newpassword').value;
                                    },
                                    message: 'Password dan konfirmasi password tidak sama'
                                }
                            }
                        }
                    },
                    plugins: {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap5: new FormValidation.plugins.Bootstrap5({
                            eleValidClass: '',
                            rowSelector: '.mb-3'
                        }),
                        autoFocus: new FormValidation.plugins.AutoFocus()
                    }
                });
            }

            setupPasswordToggle() {
                const toggleNew = document.querySelector('#toggle-new');
                const toggleConfirm = document.querySelector('#toggle-confirm');
                const newPasswordInput = document.querySelector('#newpassword');
                const confirmPasswordInput = document.querySelector('#confirmpassword');

                if (toggleNew && newPasswordInput) {
                    toggleNew.addEventListener('click', () => {
                        this.togglePasswordVisibility(newPasswordInput, toggleNew);
                    });
                }

                if (toggleConfirm && confirmPasswordInput) {
                    toggleConfirm.addEventListener('click', () => {
                        this.togglePasswordVisibility(confirmPasswordInput, toggleConfirm);
                    });
                }
            }

            togglePasswordVisibility(input, toggle) {
                const icon = toggle.querySelector('i');
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('bx-hide');
                    icon.classList.add('bx-show');
                } else {
                    input.type = 'password';
                    icon.classList.remove('bx-show');
                    icon.classList.add('bx-hide');
                }
            }

            setupFormSubmission() {
                if (!this.form) return;

                this.form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.handleSubmit();
                });
            }

            async handleSubmit() {
                if (this.isSubmitting) return;

                this.hideMessages();

                const validationResult = await this.validator.validate();

                if (validationResult !== 'Valid') {
                    this.showError('Silakan perbaiki kesalahan validasi di atas.');
                    return;
                }

                this.isSubmitting = true;
                this.setLoadingState(true);

                try {
                    const response = await this.submitResetPassword();
                    await this.handleResponse(response);
                } catch (error) {
                    console.error('Reset password error:', error);
                    this.showError('Terjadi kesalahan jaringan. Silakan coba lagi.');
                } finally {
                    this.isSubmitting = false;
                    this.setLoadingState(false);
                }
            }

            async submitResetPassword() {
                const formData = new FormData(this.form);

                const response = await fetch("{{ url('proses_reset') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value,
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                return await response.json();
            }

            async handleResponse(data) {
                if (data.status) {
                    await Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.msg || 'Password berhasil direset.',
                        confirmButtonText: 'Login Sekarang'
                    });
                    
                    window.location.href = "{{ route('login') }}";
                } else {
                    this.showError(data.msg || 'Gagal mereset password. Silakan coba lagi.');
                }
            }

            setLoadingState(loading) {
                if (loading) {
                    this.submitBtn.classList.add('btn-loading');
                    this.submitBtn.disabled = true;
                } else {
                    this.submitBtn.classList.remove('btn-loading');
                    this.submitBtn.disabled = false;
                }
            }

            showError(message) {
                this.hideMessages();
                this.errorDiv.innerHTML = message;
                this.errorDiv.style.display = 'block';
                this.errorDiv.classList.add('fade-in');

                setTimeout(() => this.hideMessages(), 5000);
            }

            showSuccess(message) {
                this.hideMessages();
                this.successDiv.innerHTML = message;
                this.successDiv.style.display = 'block';
                this.successDiv.classList.add('fade-in');
            }

            hideMessages() {
                this.errorDiv.style.display = 'none';
                this.successDiv.style.display = 'none';
                this.errorDiv.classList.remove('fade-in');
                this.successDiv.classList.remove('fade-in');
            }
        }

        // Inisialisasi setelah DOM ready
        document.addEventListener('DOMContentLoaded', () => {
            new ResetPasswordHandler();
        });

        // Handle back button
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                const resetBtn = document.querySelector('#reset-btn');
                if (resetBtn) {
                    resetBtn.classList.remove('btn-loading');
                    resetBtn.disabled = false;
                }
            }
        });
    </script>
</body>

</html>
