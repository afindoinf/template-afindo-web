<!DOCTYPE html>

<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="{{ asset('assets/') }}/" data-template="vertical-menu-template">

<head>
    @include('layouts.header')
    @stack('styles')
    @yield('styles')
</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            @include('layouts.menu_baru')
            <div class="layout-page">
                @include('layouts.toolbar')
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        {{-- <h4 class="py-3 breadcrumb-wrapper mb-4">
                            <span class="text-muted fw-light">Logistics /</span> Dashboard
                        </h4> --}}
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>

        <!-- Drag Target Area To SlideIn Menu On Small Screens -->
        <div class="drag-target"></div>
    </div>
    <!-- END: Content-->
    @include('layouts.scripts')
    @yield('scripts')
    @stack('scripts')
</body>

</html>
