@extends('admin.admin')
@section('title', 'Data Kelompok Barang')
@section('content')
<main id="main" class="main mt-2 mx-5">
    <div class="pagetitle">
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="./kelompok">Master Data</a></li>
                <li class="breadcrumb-item active">Data Kelompok Barang</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="col-12">
            <div class="row">
                <div class="card top-selling overflow-auto">
                    <div class="content mt-3">
                        <div class="animated fadeIn">
                        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"
            integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

                        @if (session('success'))
                        <script>
                            Swal.fire({
                                title: 'Success!',
                                text: "{{ session('success') }}",
                                icon: 'success',
                                confirmButtonText: 'OK'
                            });
                        </script>
                         @elseif (session('error'))
                         <script>
                            Swal.fire({
                                title: 'Error',
                                text: "{{ session('error') }}",
                                icon: 'error',
                                confirmButtonText:'OK'
                            });
                         </script>
                        @endif
                        <script>
            function confirmDelete(id_kelompok) {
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
                        form.action = "{{ route('kelompok.destroy', ':id_kelompok') }}".replace(':id_kelompok', id_kelompok);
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
                    <div class="card-header">
                        <table width="100%" border="0" cellpading="0" cellspacing="0">
                            <tr>
                            <td>
                                    <div align="">
                                        <a href="{{url('kelompok/create')}}" class="btn btn-warning btn-sm">
                                            <span class="bi bi-plus-circle" style="font-size: 16px"> Tambah Data</span> </a>
                                    </div>
                                </td>
                                <td><h5 class="text-end">Data Kelompok Barang</span></h5></td>
                            </tr>
                        </table>

                    </div>
                <div class="card-body table=responsive">
                    <table class="table table-borderless datatable">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Id Kelompok</th>
                                <th>Id Golongan</th>
                                <th>Nama Kelompok</th>
                                <th>Deskripsi</th>
                                <th class="text-end">Fungsi
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kelompok as $item)
                            <tr>
                                <td>{{$loop -> iteration}}</td>
                                <td>{{$item -> id_kelompok}}</td>
                                <td>{{$item -> id_golongan}}</td>
                                <td>{{$item -> nama_kelompok}}</td>
                                <td>{{$item -> deskripsi}}</td>
                                <td align="end"> <a href="{{ url('kelompok/' .$item->id_kelompok.'/edit')}}" class="btn btn-outline-success">
                                <span class="bi bi-pencil-square" style="font-size: 12px"></span></a>
                                &nbsp;&nbsp;
                                <form action="{{ url('kelompok/' .$item->id_kelompok)}}" method="post" class="d-inline" onsubmit="return confirm('Yakin Hapus Data')">
                                    @method('delete')
                                    @csrf
                                <button class="btn btn-outline-danger"><span class="bi bi-trash"></span></button>
                                </td>
                                </form></td>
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
</main>
@endsection