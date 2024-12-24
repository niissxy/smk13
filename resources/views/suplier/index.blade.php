@extends('admin.admin')
@section('title', 'Data Suplier')
@section('content')
<main id="main" class="main mt-2 mx-5">
    <div class="pagetitle">
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="./suplier">Master Data</a></li>
                <li class="breadcrumb-item active">Data Suplier</li>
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
            function confirmDelete(id_suplier) {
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
                        form.action = "{{ route('suplier.destroy', ':id_suplier') }}".replace(':id_suplier', id_suplier);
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
                                @auth
                                    @if (Auth::user()->level_akses >=2)
                                    <div align="">
                                        <a href="{{url('suplier/create')}}" class="btn btn-warning btn-sm">
                                            <span class="bi bi-plus-circle" style="font-size: 16px"> Tambah Data</span> </a>
                                    </div>
                                    @endif
                                @endauth
                                </td>
                                <td><h5 class="text-end">Data Suplier</span></h5></td>
                            </tr>
                        </table>

                    </div>
                <div class="card-body table=responsive">
                    <table class="table table-borderless datatable">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Id Suplier</th>
                                <th>Nama Suplier</th>
                                <th>Alamat Suplier</th>
                                <th>Telepon Suplier</th>
                                <th>Term Of Payment</th>
                                <th class="text-end">Fungsi
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($suplier as $item)
                            <tr>
                                <td>{{$loop -> iteration}}</td>
                                <td>{{$item -> id_suplier}}</td>
                                <td>{{$item -> nama_suplier}}</td>
                                <td>{{$item -> alamat_suplier}}</td>
                                <td>{{$item -> telepon_suplier}}</td>
                                <td>{{$item -> top}}</td>
                                <td align="end"> <a href="{{ url('suplier/' .$item->id_suplier.'/edit')}}" class="btn btn-outline-success">
                                <span class="bi bi-pencil-square" style="font-size: 12px"></span></a>
                                &nbsp;&nbsp;
                                    @csrf
                                    <button class="btn btn-outline-danger bi bi-trash"
                                    onclick="confirmDelete('{{ $item->id_suplier }}')"></button>
                                </td>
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
</main>
@endsection