@extends('admin.admin')
@section('title', 'Data Barang')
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
                                Data Barang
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

                                <div class="card-header">
                                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                        <tr>
                                            <td>
                                                <h5 class="card-title">Data Barang</span></h5>
                                            </td>
                                            <td>
                                                <div align="right">


                                                    <a class="btn btn-warning btn-sm" href="{{ url('barang/create') }}">
                                                        <span class="bi bi-plus-circle" style="font-size:16px">
                                                            New</span></a>
                                                </div>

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
                                                <th>Harga Jual</th>
                                                <th>Id Jenis</th>
                                                <th>User Id</th>
                                                <th>Ubah</th>
                                                <th>Hapus</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($barang as $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $item->kode_barang }}</td>
                                                    <td>{{ $item->nama_barang }}</td>
                                                    <td>{{ $item->satuan }}</td>
                                                    <td>{{ $item->stok }}</td>
                                                    <td>{{ $item->harga_jual }}</td>
                                                    <td>{{ $item->id_jenis }}</td>
                                                    <td>{{ $item->user_id }}</td>
                                                    <td> <a class="btn btn-warning btn-sm"
                                                            href="{{ url('barang/' . $item->kode_barang . '/edit') }}">
                                                            <span class="bi bi-pencil-square"
                                                                style="font-size:12px"></span></a></td>
                                                    <td>
                                                        <form action="{{ url('barang/' . $item->kode_barang) }}"
                                                            class="d-inline" method="post"
                                                            onsubmit="confirmDelete('{{ $item->kode_barang }}')">
                                                            @method('delete')
                                                            @csrf
                                                            <button class="btn btn-warning btn-sm"><span
                                                                    class="bi bi-trash"></span></button>
                                                    </td>
                                                    </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>

                                    </table>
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
                function confirmDelete(id) {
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
                            form.action = "{{ route('user.destroy', ':id') }}".replace(':id', id);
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

                @if (session('success'))
                    Swal.fire({
                        title: 'Berhasil!',
                        text: '{{ session('success') }}',
                        icon: 'success',
                    })
                @endif
            </script>
    </main>
@endsection
