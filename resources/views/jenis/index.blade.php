@extends('admin.admin')
@section('title', 'Data Jenis Barang')
@section('content')
<main id="main" class="main mt-2 mx-5">
    <div class="pagetitle">
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="./jenis">Master Data</a></li>
                <li class="breadcrumb-item active">Data Jenis Barang</li>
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
                                            <a href="{{url('jenis/create')}}" class="btn btn-warning btn-sm">
                                                <span class="bi bi-plus-circle" style="font-size: 16px"> Tambah Data</span> </a>
                                        </div>
                                    </td>
                                    <td><h5 class="text-end">Data Jenis Barang</span></h5></td>
                                    </tr>
                                </table>
                            </div>

                            <div class="card-body table=responsive">
                                <table class="table table-borderless datatable">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Id jenis</th>
                                            <th>Jenis Barang</th>
                                            <th class="text-end">
                                                Fungsi
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($jenis as $item)
                                        <tr>
                                            <td>{{$loop -> iteration}}</td>
                                            <td>{{$item -> id_jenis}}</td>
                                            <td>{{$item -> jenis_barang}}</td>
                                            <td align="end"> 
                                                <a href="{{ url('jenis/' .$item->id_jenis.'/edit')}}" class="btn btn-outline-success">
                                                <span class="bi bi-pencil-square" style="font-size: 12px"></span></a>
                                                &nbsp;&nbsp;
                                                {{-- <form action="{{ url('jenis/' .$item->id_jenis)}}" method="post" class="d-inline" onsubmit="return confirm('Yakin Hapus Data')">
                                                @method('delete')
                                                @csrf
                                                <button class="btn btn-outline-danger"><span class="bi bi-trash"></span></button>
                                                </form> --}}
                                                <button class="btn btn-outline-danger bi bi-trash"
                                                    onclick="confirmDelete('{{ $item->id_jenis}}')">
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
    function confirmDelete(id_jenis) {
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
                form.action = "{{ route('jenis.destroy', ':id_jenis') }}".replace(':id_jenis', id_jenis);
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