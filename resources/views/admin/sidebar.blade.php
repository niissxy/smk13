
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
                @foreach ($menu as $item)
                    <li class="nav-item menu-close"> <a class="nav-link" href="#">
                        <i class="nav-icon {{ $item->icon }}"></i>
                            <p>
                                {{ $item->name }}
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                    </li>
                @endforeach
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a class="nav-link" href="">
                            <i class="nav-icon "></i>
                            <p></p>
                        </a>
                    </li>
                </ul>
            </ul> <!--end::Sidebar Menu-->
        </nav>
    </div> <!--end::Sidebar Wrapper-->
</aside> <!--end::Sidebar-->
