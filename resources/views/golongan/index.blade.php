@extends('admin.admin')
@section('title', 'Data Golongan Barang')
@section('content')
<main id="main" class="main mt-2 mx-5">
    <div class="pagetitle">
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="./golongan">Master Data</a></li>
                <li class="breadcrumb-item active">Data Golongan Barang</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="col-12">
            <div class="row">
                <div class="card top-selling overflow-auto">
                    <div class="content mt-3">
                        <div class="animated fadeIn">
                            @if (session('success'))
                            <script>
                                Swal.fire({
                                    title: 'Success!',
                                    text: "{{ session('success') }}",
                                    icon: 'success',
                                    confirmButtonText: 'Ok'
                                });
                            </script>
                            @elseif (session('error'))
                            <script>
                                Swal.fire({
                                    title: 'Error',
                                    text: "{{ session('error') }}",
                                    icon: 'error',
                                    confirmButtonText:'Ok'
                                });
                            </script>
                            @endif
                            <div class="card-header">
                                <table width="100%" border="0" cellpading="0" cellspacing="0">
                                    <tr>
                                    <td>
                                        <div align="">
                                            <a href="{{url('golongan/create')}}" class="btn btn-warning btn-sm">
                                                <span class="bi bi-plus-circle" style="font-size: 16px"> Tambah Data</span> </a>
                                        </div>
                                    </td>
                                    <td><h5 class="text-end">Data Golongan Barang</span></h5></td>
                                    </tr>
                                </table>
                            </div>

                            <div class="card-body table=responsive">
                                <table class="table table-borderless datatable">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Id Golongan</th>
                                            <th>Golongan Barang</th>
                                            <th class="text-end">
                                                Fungsi
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($golongan as $item)
                                        <tr>
                                            <td>{{$loop -> iteration}}</td>
                                            <td>{{$item -> id_golongan}}</td>
                                            <td>{{$item -> nama_golongan}}</td>
                                            <td align="end"> 
                                                <a href="{{ url('golongan/' .$item->id_golongan.'/edit')}}" class="btn btn-outline-success">
                                                <span class="bi bi-pencil-square" style="font-size: 12px"></span></a>
                                                &nbsp;&nbsp;
                                                <button class="btn btn-outline-danger bi bi-trash"
                                                    onclick="confirmDelete('{{ $item->id_golongan}}')">
                                                </button>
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

<script>
    function confirmDelete(id_golongan) {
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
                form.action = "{{ route('golongan.destroy', ':id_golongan') }}".replace(':id_golongan', id_golongan);
                form.method = 'POST';
                form.innerHTML = `
                    @csrf
                    @method('DELETE')
                    `;
                document.body.appendChild(form);
                form.submit();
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