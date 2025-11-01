<!DOCTYPE html>
<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default"
    data-template="vertical-menu-template" data-assets-path="{{ asset('assets/') }}/">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Login - PBF</title>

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

        .login-message h2 {
            font-size: 22px;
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
                <!-- Register -->
                <div class="card">
                    <div class="card-body">
                        <!-- Logo -->
                        <div class="app-brand justify-content-center mb-4.5">
                            <a href="{{ url('') }}" class="app-brand-link gap-2">
                                <span class="app-brand-logo demo">
                                    <img src="https://afindo-inf.com/public/images/logo.png" alt="branding logo"
                                        class="img-fluid" style="max-width: 140px; height: auto; object-fit: contain;">
                                </span>
                            </a>
                        </div>
                        <!-- /Logo -->
                        <div class="login-message">
                            <h2 class="mb-2">Welcome to {{ env('APP_NAME') }}</h2>
                            <p class="mb-3">Please sign in to your account and start your journey with us</p>
                        </div>

                        <form id="formAuthentication" class="mb-3" method="post" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label for="user-name" class="form-label">NIP</label>
                                <input type="text" class="form-control" id="user-name" name="UserName"
                                    placeholder="Enter your NIP" autofocus />
                            </div>
                            <div class="mb-3 form-password-toggle">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label" for="user-password">Password</label>
                                    <a href="{{ route('lupa_password') }}">
                                        <small>Lupa Password?</small>
                                    </a>
                                </div>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="user-password" class="form-control" name="password"
                                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                        aria-describedby="password-toggle" />
                                    <span class="input-group-text cursor-pointer" id="password-toggle">
                                        <i class="bx bx-hide" id="password-icon"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="mb-3 mt-4">
                                <button class="btn btn-primary d-grid w-100" type="submit" id="login-btn">
                                    <span class="btn-text">Sign in</span>
                                </button>
                            </div>
                            <div class="mb-3">
                                <p>New in {{ env('APP_NAME') }}? <a href="">Create an account</a></p>
                            </div>
                        </form>

                        <!-- Error Message Display -->
                        <div id="error-message" class="alert alert-danger" style="display: none;" role="alert"></div>

                        <!-- Success Message Display -->
                        <div id="success-message" class="alert alert-success" style="display: none;" role="alert">
                        </div>


                    </div>
                </div>
                <!-- /Register -->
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

    <!-- Optimized Login Script -->
    <script>
        class LoginHandler {
            constructor() {
                this.form = document.querySelector('#formAuthentication');
                this.submitBtn = document.querySelector('#login-btn');
                this.errorDiv = document.querySelector('#error-message');
                this.successDiv = document.querySelector('#success-message');
                this.passwordToggle = document.querySelector('#toggle-password');
                this.passwordInput = document.querySelector('#user-password');
                this.isSubmitting = false;
                this.validator = null;

                this.init();
            }

            init() {
                this.setupPasswordToggle();
                this.setupValidation();
                this.setupFormSubmission();
            }

            setupPasswordToggle() {
                // Primary event listener
                const toggleButton = document.querySelector('#password-toggle');
                const passwordInput = document.querySelector('#user-password');
                const icon = document.querySelector('#password-icon');

                if (toggleButton && passwordInput && icon) {
                    toggleButton.addEventListener('click', (e) => {
                        e.preventDefault();

                        if (passwordInput.type === 'password') {
                            passwordInput.type = 'text';
                            icon.classList.remove('bx-hide');
                            icon.classList.add('bx-show');
                        } else {
                            passwordInput.type = 'password';
                            icon.classList.remove('bx-show');
                            icon.classList.add('bx-hide');
                        }
                    });
                }

                // Event delegation as fallback (more robust)
                document.addEventListener('click', function(e) {
                    if (e.target.closest('#password-toggle')) {
                        e.preventDefault();
                        const passwordInput = document.querySelector('#user-password');
                        const icon = document.querySelector('#password-icon');

                        if (passwordInput && icon) {
                            if (passwordInput.type === 'password') {
                                passwordInput.type = 'text';
                                icon.classList.remove('bx-hide');
                                icon.classList.add('bx-show');
                            } else {
                                passwordInput.type = 'password';
                                icon.classList.remove('bx-show');
                                icon.classList.add('bx-hide');
                            }
                        }
                    }
                });
            }

            setupValidation() {
                if (!this.form) return;

                this.validator = FormValidation.formValidation(this.form, {
                    fields: {
                        UserName: {
                            validators: {
                                notEmpty: {
                                    message: 'Username is required'
                                },
                                stringLength: {
                                    min: 3,
                                    max: 50,
                                    message: 'Username must be between 3 and 50 characters'
                                },
                                regexp: {
                                    regexp: /^[a-zA-Z0-9@._-]+$/,
                                    message: 'Username can only contain letters, numbers, @, ., _, and -'
                                }
                            }
                        },
                        password: {
                            validators: {
                                notEmpty: {
                                    message: 'Password is required'
                                },
                                stringLength: {
                                    min: 3,
                                    message: 'Password must be at least 3 characters long'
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
                    },
                    init: (instance) => {
                        instance.on('plugins.message.placed', (e) => {
                            if (e.element.parentElement.classList.contains('input-group')) {
                                e.element.parentElement.insertAdjacentElement('afterend', e
                                    .messageElement);
                            }
                        });
                    }
                });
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
                    this.showError('Please fix the validation errors above.');
                    return;
                }

                this.isSubmitting = true;
                this.setLoadingState(true);

                try {
                    const response = await this.submitLogin();
                    await this.handleResponse(response);
                } catch (error) {
                    console.error('Login error:', error);
                    this.showError('Network error occurred. Please try again.');
                } finally {
                    this.isSubmitting = false;
                    this.setLoadingState(false);
                }
            }

            async submitLogin() {
                const formData = new FormData(this.form);

                const response = await fetch("{{ url('proses_login') }}", {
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
                if (data.success) {
                    this.showSuccess('Login successful! Redirecting...');

                    setTimeout(() => {
                        window.location.href = data.redirect || '{{ route('home') }}';
                    }, 1000);
                } else {
                    this.showError(data.message || 'Login failed. Please check your credentials.');

                    const firstInput = this.form.querySelector('input[name="UserName"]');
                    if (firstInput) firstInput.focus();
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
            new LoginHandler();
        });

        // Handle back button
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                const loginBtn = document.querySelector('#login-btn');
                if (loginBtn) {
                    loginBtn.classList.remove('btn-loading');
                    loginBtn.disabled = false;
                }
            }
        });
    </script>
</body>

</html>
