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
<<<<<<< HEAD
                <li class="nav-item"> 
                    <a class="nav-link" href="/contoh"> <i
                            class="nav-icon bi bi-question-circle-fill"></i>
                        <p>Contoh</p>
                    </a>
                </li>
                @php 
                    $menu = \App\Models\Menu::all()->first();
                @endphp
                <li class="nav-item menu-close"> 
                    <a class="nav-link" href="#"> 
                        <i class="nav-icon {{ $menu->icon }}"></i>
                        <p>
                            {{ $menu->name }}
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            @php 
                                $submenu = \App\Models\Submenu::where('id', '1')->first();
                            @endphp
                            <a class="nav-link" href="{{ url('jenis') }}">
                                <i class="nav-icon {{ $submenu->icon }}"></i>
                                <p>{{ $submenu->name }}</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            @php
                                $submenu = \App\Models\Submenu::where('id', '2')->first();
                            @endphp
                            <a class="nav-link" href="{{ url('suplier') }}">
                                <i class="nav-icon {{ $submenu->icon }}"></i>
                                <p>{{ $submenu->name }}</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            @php
                                $submenu = \App\Models\Submenu::where('id', '3')->first();
                            @endphp
                            <a class="nav-link" href="{{ url('barang') }}">
                                <i class="nav-icon {{ $submenu->icon }}"></i>
                                <p>{{ $submenu->name }}</p>
                            </a>
                        </li>
                    </ul>
                </li>
=======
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
                            @foreach ($menu->whereBetween('id', [2, 5]) as $item)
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
>>>>>>> 1cfc4be3cab77faeb4078f31f2b485d2de91c5f7
            </ul> <!--end::Sidebar Menu-->
        </nav>
    </div> <!--end::Sidebar Wrapper-->
</aside> <!--end::Sidebar-->
