<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark"> <!--begin::Sidebar Brand-->
    <div class="sidebar-brand"> <!--begin::Brand Link--> <a class="brand-link" href="./home"> <!--begin::Brand Image-->
            <img alt="AdminLTE Logo" class="brand-image opacity-75 shadow"
                src="{{ asset('lte/src/assets/img/AdminLTELogo.png') }}"> <!--end::Brand Image-->
            <!--begin::Brand Text--> <span class="brand-text fw-light">Aplikasi Barang</span> <!--end::Brand Text--> </a>
        <!--end::Brand Link-->
    </div> <!--end::Sidebar Brand--> <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
        <nav class="mt-2"> <!--begin::Sidebar Menu-->
            <ul class="nav sidebar-menu flex-column" data-accordion="false" data-lte-toggle="treeview" role="menu">
                <li class="nav-item">
                    <a class="nav-link" href="/contoh"> <i class="nav-icon bi bi-question-circle-fill"></i>
                        <p>Contoh</p>
                    </a>
                </li>
                @php
                    $menu = App\Models\Menu::all();
                @endphp
                @foreach ($menu->where('id', 1) as $item)
                    <li class="nav-item menu-close">
                        <a class="nav-link" href="#">
                            <i class="nav-icon {{ $item->icon }}"></i>
                            <p>
                                {{ $item->name }}
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @foreach ($menu->whereBetween('id', [2, 12]) as $item)
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ $item->url }}">
                                        <i class="nav-icon {{ $item->icon }}"></i>
                                        <p>{{ $item->name }}</p>
                                    </a>
                                </li>
                            @endforeach
                            @auth
                                @if (Auth::user()->level_akses >= 2)
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ url('/user') }}">
                                            <i class="nav-icon bi bi-person-circle"></i>
                                            <p>Manajemen Akun</p>
                                        </a>
                                    </li>
                              "  @endif
                            @endauth
                        </ul>
                    </li>
                    <li class="nav-item menu-close">
                        <a class="nav-link" href="#">
                            <i class="nav-icon {{ $menu->where('id', 10)->first()->icon }}"></i>
                            <p>
                                {{ $menu->where('id', 10)->first()->name }}
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @foreach ($menu->whereBetween('id', [11, 14]) as $item)
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ $item->url }}">
                                        <i class="nav-icon {{ $item->icon }}"></i>
                                        <p>{{ $item->name }}</p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
                </li>
            </ul> <!--end::Sidebar Menu-->
        </nav>
    </div> <!--end::Sidebar Wrapper-->
</aside> <!--end::Sidebar-->
