<meta charset="utf-8" />
<meta name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="description" content="">
<meta name="keywords" content="">
<meta name="author" content="AFINDO">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ? $title . ' - ' : '' }} {{ env('APP_NAME') }}</title>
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
{{-- <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" /> --}}

<!-- Vendors CSS -->
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/typeahead-js/typeahead.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />

<!-- Page CSS -->

<link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/app-logistics-dashboard.css') }}" />

<!-- Helpers -->
<script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
<!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
<!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
<script src="{{ asset('assets/vendor/js/template-customizer.js') }}"></script>
<!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
<script src="{{ asset('assets/js/config.js') }}"></script>
<!-- Global Functions -->
<script src="{{ asset('assets/js/global-functions.js') }}"></script>

<!-- Vite -->
{{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}

<!-- Custom Style -->
<link rel="stylesheet" href="{{ asset('assets/css/afindo.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}" />

<style>
    /* #e3e7ed */
    /* CSS untuk logo normal dan mini */
    .layout-menu-collapsed .layout-menu .app-brand-img {
        display: none !important;
    }

    .layout-menu-collapsed .layout-menu .app-brand-img-collapsed {
        display: block !important;
    }

    /* Default state - logo normal tampil, mini tersembunyi */
    .app-brand-img-collapsed {
        display: none;
    }

    .app-brand-img {
        display: block;
    }

    /* Responsive untuk desktop */
    @media (min-width: 1200px) {
        .layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-offcanvas):not(.layout-menu-fixed-offcanvas) .layout-menu .app-brand-img {
            display: none !important;
        }

        .layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-offcanvas):not(.layout-menu-fixed-offcanvas) .layout-menu .app-brand-img-collapsed {
            display: block !important;
        }
    }
</style>
<style>
    .app-brand-logo.demo {
        width: 110px;
        height: 44px;
    }

    /* Default state - logo normal tampil, mini tersembunyi */
    .app-brand-img {
        display: block !important;
    }

    .app-brand-img-collapsed {
        display: none !important;
    }

    /* Saat menu collapsed - sembunyikan logo normal dan tampilkan logo mini */
    .layout-menu-collapsed .layout-menu .app-brand-img {
        display: none !important;
    }

    .layout-menu-collapsed .layout-menu .app-brand-img-collapsed {
        display: block !important;
        margin: 0;
        margin-left: -4.5rem;
    }

    /* Responsive untuk desktop dengan kondisi lebih spesifik */
    @media (min-width: 1200px) {
        .layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-offcanvas):not(.layout-menu-fixed-offcanvas) .layout-menu .app-brand-img {
            display: none !important;
        }

        .layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-offcanvas):not(.layout-menu-fixed-offcanvas) .layout-menu .app-brand-img-collapsed {
            display: block !important;
            margin: 0;
            margin-left: -4.5rem;
        }
    }

    /* Responsive untuk mobile */
    @media (max-width: 1199.98px) {
        .app-brand-img-collapsed {
            width: 35px !important;
            height: 35px !important;
        }
    }

    /* CSS untuk filter section */
    .custom-filter {
        margin-bottom: 20px;
    }

    .filter-container {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 15px;
    }

    .filter-row {
        margin-bottom: 0px !important;
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        justify-content: flex-end;
        width: 100%;
    }

    .filter-item {
        min-width: 200px;
        flex: 1;
    }

    .filter-label {
        font-weight: 600;
        margin-bottom: 5px;
        font-size: 0.857rem;
    }

    .filter-button-container {
        display: flex;
        align-items: flex-end;
        min-width: 150px;
    }

    .btn-filter {
        white-space: nowrap;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .filter-container {
            align-items: stretch;
        }

        .filter-row {
            flex-direction: column;
            align-items: stretch;
            justify-content: stretch;
        }

        .filter-item {
            min-width: 100%;
            width: 100%;
        }

        .filter-button-container {
            min-width: 100%;
            justify-content: center;
            margin-top: 10px;
        }

        .btn-filter {
            width: 100%;
        }
    }

    @media (max-width: 576px) {
        .filter-item {
            min-width: 100%;
        }

        .filter-label {
            font-size: 0.8rem;
        }
    }

    .dark-style .layout-navbar {
        border-bottom: solid 1px #36445d;
    }
</style>
