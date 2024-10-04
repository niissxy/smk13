<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark"> <!--begin::Sidebar Brand-->
            <div class="sidebar-brand"> <!--begin::Brand Link--> <a href="./home" class="brand-link"> <!--begin::Brand Image--> <img src="{{ asset('lte/src/assets/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image opacity-75 shadow"> <!--end::Brand Image--> <!--begin::Brand Text--> <span class="brand-text fw-light">Aplikasi Barang</span> <!--end::Brand Text--> </a> <!--end::Brand Link--> </div> <!--end::Sidebar Brand--> <!--begin::Sidebar Wrapper-->
            <div class="sidebar-wrapper">
                <nav class="mt-2"> <!--begin::Sidebar Menu-->
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                        <li class="nav-item"> <a href="/contoh" class="nav-link"> <i class="nav-icon bi bi-question-circle-fill"></i>
                                <p>Contoh</p>
                            </a> 
                        </li>
                        <li class="nav-item menu-open"> <a href="#" class="nav-link active"> <i class="nav-icon bi bi-speedometer"></i>
                                <p>
                                    Dashboard
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"> 
                                    <a href="{{ url('jenis') }}" class="nav-link active"> 
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Jenis Barang</p>
                                    </a> </li>
                                <li class="nav-item"> 
                                    <a href="{{ url('suplier') }}" class="nav-link"> 
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Suplier</p>
                                    </a> </li>
                                <li class="nav-item"> 
                                    <a href="{{ url('barang') }}" class="nav-link"> 
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Barang</p>
                                    </a> </li>
                            </ul>
                        </li>
                    </ul> <!--end::Sidebar Menu-->
                </nav>
            </div> <!--end::Sidebar Wrapper-->
        </aside> <!--end::Sidebar--> 