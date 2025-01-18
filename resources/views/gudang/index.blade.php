@extends('admin.admin')
@section('title', 'Data Gudang')
@section('content')
    <main class="main" id="main">
        <div class="app-content-header"> <!--begin::Container-->
            <div class="container-fluid"> <!--begin::Row-->
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Master Data</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li aria-current="page" class="breadcrumb-item active">
                                Data Gudang
                            </li>
                        </ol>
                    </div>
                </div> <!--end::Row-->
            </div> <!--end::Container-->
        </div>

        <section class="section dashboard mt-2 mx-5">
            <div class="col-12">
                <div class="row">
                    <div class="card top-selling overflow-auto">
                        <div class="content mt-3">
                            <div class="animated fadeIn">

                            <div class="card">
                                <div class="card-header">
                                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                        <tr>
                                            <td>
                                                <h5 class="card-title">Gudang Utama</span></h5>
                                            </td>
                                        </tr>
                                    </table>

                                </div>
                                <div class="card-body table-responsive">
                                    <table class="table table-borderless datatable">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Kode Barang</th>
                                                <th>Nama Barang</th>
                                                <th>Satuan</th> 
                                                <th>Stok</th>
                                                <th class="text-end">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($gudangUtama as $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $item->kode_barang }}</td>
                                                    <td>{{ $item->nama_barang }}</td>
                                                    <td>{{ $item->satuan_barang }}</td>
                                                    <td>{{ $item->stok_barang }}</td>
                                            @endforeach
                                        </tbody>
                                        

                                    </table>
                                </div>
                            </div>
                            
                            <div class="card" style="margin-top: 50px;">
                                <div class="card-header">
                                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                            <tr>
                                                <td>
                                                    <h2 class="card-title">Gudang Lainnya</span></h5>
                                                </td>
                                            </tr>
                                        </table>

                                </div>
                                <div class="card-body table-responsive">
                                <form style="margin-top: 5px" method="GET" action="{{ route('gudang.index') }}">
                                    <label for="gudang">Pilih Gudang:</label>
                                    <select name="gudang" id="gudang" onchange="this.form.submit()">
                                        <option value="gudang_1" {{ $gudangDipilih === 'gudang_1' ? 'selected' : '' }}>Gudang 1</option>
                                        <option value="gudang_2" {{ $gudangDipilih === 'gudang_2' ? 'selected' : '' }}>Gudang 2</option>
                                        <option value="gudang_3" {{ $gudangDipilih === 'gudang_3' ? 'selected' : '' }}>Gudang 3</option>
                                    </select>
                                </form>
                            
                                <!-- Tabel Gudang yang Dipilih -->
                                
                                <table class="table table-borderless datatable" style="margin-top: 10px">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Kode Barang</th>
                                            <th>Nama Barang</th>
                                            <th>Satuan</th> 
                                            <th>Stok</th>
                                            <th class="text-end">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($dataGudang  as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->kode_barang }}</td>
                                                <td>{{ $item->nama_barang }}</td>
                                                <td>{{ $item->satuan_barang }}</td>
                                                <td>{{ $item->stok_barang }}</td>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            </div>

                            </div>
                                

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"
            integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
        <script>
            function confirmDelete(kode_barang) {
                Swal.fire({
                    title: 'Yakin Hapus Data?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Hapus!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        var form = document.createElement('form');
                        form.action = "{{ route('barang.destroy', ':kode_barang') }}".replace(':kode_barang', kode_barang);
                        form.method = 'POST';
                        form.innerHTML = `
                            @csrf
                            @method('DELETE')
                            `;
                        document.body.appendChild(form);
                        form.submit();
                        Swal.fire({
                            title: 'Berhasil!',
                            text: 'Data berhasil dihapus',
                            icon: 'success',
                        })
                    }
                })
            }
        </script>
    </main>
@endsection

