@php
    /* DOKUMENTASI
        untuk menu sudah tersedia 2 mode. mode menu tampil semua dan mode menu tampil sebagai submenu (hide). 
        silahkan coba sendiri untuk mengubah setting di bawah ini
    */


    $modeHideMenu = false; //true = mode menu tampil sebagai submenu, false = mode menu tampil semua

    $data_fitur = session()->get('akses_user')->toArray();
    $arr = [];
    $currentUrl = request()->url();
@endphp

@foreach ($data_fitur as $row)
    @php
        $arr[$row->KelompokFitur][] = $row;
    @endphp
@endforeach

@if ($modeHideMenu)
    <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
        <div class="app-brand demo">
            <a href="{{ url('/') }}" class="app-brand-link">
                <span class="app-brand-logo demo">
                    <!-- Logo normal (tampil saat navbar tidak collapsed) -->
                    <img src="https://afindo-inf.com/public/images/logo.png" alt=""
                        class="w-px-100 h-auto app-brand-img">
                    <!-- Logo mini (tampil saat navbar collapsed) -->
                    <img src="https://afindo-inf.com/public/images/logo.svg" alt=""
                        class="app-brand-img-collapsed" style="width: 40px; height: 40px;">
                </span>
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
                <i class="bx menu-toggle-icon d-none d-xl-block fs-4 align-middle"></i>
                <i class="bx bx-x d-block d-xl-none bx-sm align-middle"></i>
            </a>
        </div>

        <div class="menu-divider mt-0"></div>

        <div class="menu-inner-shadow"></div>

        <ul class="menu-inner py-1">
            <!-- Dashboard -->
            {{-- <li class="menu-item {{ request()->is('home') || request()->is('/') ? 'active' : '' }}">
            <a href="{{ route('home') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Dashboard">Dashboard</div>
            </a>
        </li> --}}

            @foreach ($arr as $key => $val)
                @php
                    $jumlahsub = count($val);
                @endphp
                @if ($jumlahsub > 1)
                    @php
                        $li_active = 'menu-item';
                        $menu_open = '';
                    @endphp
                    @foreach ($val as $k => $v)
                        @if (strtolower(@$menu) == strtolower($v->NamaFitur))
                            @php
                                $li_active = 'menu-item active open';
                                $menu_open = 'open';
                                break;
                            @endphp
                        @endif
                    @endforeach
                    <li class="{{ $li_active }}">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon tf-icons {{ @$val[0]->Icon }}"></i>
                            <div data-i18n="{{ $key }}">{{ ucwords(strtolower($key)) }}</div>
                        </a>
                        <ul class="menu-sub">
                            @foreach ($val as $k => $v)
                                @php
                                    $active = strtolower(@$menu) == strtolower($v->NamaFitur) ? 'active' : '';
                                    $url = @$v->Slug ?? 'admin/home';
                                @endphp
                                <li class="menu-item {{ $active }}">
                                    <a href="{{ url($url) }}" class="menu-link">
                                        <div data-i18n="{{ $v->NamaFitur }}">{{ $v->NamaFitur }}</div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @else
                    @foreach ($val as $k => $v)
                        @php
                            $active = strtolower(@$menu) == strtolower($v->NamaFitur) ? 'active' : '';
                            $url = @$v->Slug ?? 'admin/home';
                        @endphp
                        <li class="menu-item {{ $active }}">
                            <a href="{{ url($url) }}" class="menu-link">
                                <i class="menu-icon tf-icons {{ $v->Icon }}"></i>
                                <div data-i18n="{{ $v->NamaFitur }}">{{ $v->NamaFitur }}</div>
                            </a>
                        </li>
                    @endforeach
                @endif
            @endforeach
        </ul>
    </aside>
@else
    <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
        <div class="app-brand demo">
           <a href="{{ url('/') }}" class="app-brand-link">
                <span class="app-brand-logo demo">
                    <!-- Logo normal (tampil saat navbar tidak collapsed) -->
                    <img src="https://afindo-inf.com/public/images/logo.png" alt=""
                        class="w-px-100 h-auto app-brand-img">
                    <!-- Logo mini (tampil saat navbar collapsed) -->
                    <img src="https://afindo-inf.com/public/images/logo.svg" alt=""
                        class="app-brand-img-collapsed" style="width: 40px; height: 40px;">
                </span>
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
                <i class="bx menu-toggle-icon d-none d-xl-block fs-4 align-middle"></i>
                <i class="bx bx-x d-block d-xl-none bx-sm align-middle"></i>
            </a>
        </div>

        <div class="menu-divider mt-0"></div>

        <div class="menu-inner-shadow"></div>

        <ul class="menu-inner py-1">
            @php
                $prevKelompokFitur = '';
            @endphp
            @foreach ($arr as $kelompokFiturName => $kelompokFiturArr)
                @if ($prevKelompokFitur != $kelompokFiturName)
                    <li class="menu-header small text-uppercase"><span class="menu-header-text"
                            data-i18n="{{ $kelompokFiturName }}">{{ $kelompokFiturName }}</span></li>
                    @php
                        $prevKelompokFitur = $kelompokFiturName;
                    @endphp
                @endif
                @foreach ($kelompokFiturArr as $fitur)
                    @php
                        $isActive = strtolower(@$menu) == strtolower($fitur->NamaFitur) ? 'active' : '';
                        $url = @$fitur->Slug ?? 'admin/home';
                    @endphp
                    <li class="menu-item {{ $isActive }}">
                        <a href="{{ url($url) }}" class="menu-link">
                            <i class="menu-icon tf-icons {{ @$fitur->Icon }}"></i>
                            <div data-i18n="{{ $fitur->NamaFitur }}">{{ ucwords(strtolower($fitur->NamaFitur)) }}
                            </div>
                        </a>
                    </li>
                @endforeach
            @endforeach

        </ul>
    </aside>
@endif
