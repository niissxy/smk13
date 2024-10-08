@extends('admin.admin')
@section('title', 'Data Jenis Barang')
@section('content')
<main id="main" class=" mt-2 mx-5">
    <div class="pagetitle">
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="./jenis">Master Data</a></li>
                <li class="breadcrumb-item active">Data Jenis Barang</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard ">
        <div class="col-12">
            <div class="row">
                <div class="card top-selling overflow-auto">
                    <div class="content mt-3">
                        <div class="animated fadeIn">
                            {{-- @if (session('status'))
                            <script>
                                @if(session('success'))
                                    Swal.fire({
                                        title: "success",
                                        text: "{{ session('success') }}",
                                        icon: "success"
                                    });
                                @elseif(session('error'))
                                    Swal.fire({
                                        title: "Oops...",
                                        text: "{{ session('error') }}",
                                        icon: "error"
                                    });
                                @endif
                            </script>
                            @endif --}}

                            <div class="card-header">
                                <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                    <tr>
                                        <td>
                                            <a class="btn btn-warning btn-sm" href="{{ url('jenis/create') }}">
                                                <span class="bi bi-plus-circle" style="font-size:16px"> Tambah Data</span></a>
                                        </td>
                                        <td>
                                            <div align="right">

                                                <h5 class="text-end">Data Jenis Barang</span></h5>
                                            </div>

                                    </tr>
                                </table>

                            </div>

                            <div class="card-body table-responsive">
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
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $item->id_jenis }}</td>
                                                    <td>{{ $item->jenis_barang }}</td>
                                                    <td align="end">
                                                        <a class="btn btn-outline-success"
                                                            href="{{ url('jenis/' . $item->id_jenis . '/edit') }}">
                                                            <span class="bi bi-pencil-square"
                                                                style="font-size:12px"></span></a>
                                                        &nbsp;&nbsp;
                                                        <form action="{{ url('jenis/' . $item->id_jenis) }}" class="d-inline"
                                                            method="post" onsubmit="return confirm('Yakin Hapus Data')">
                                                            @method('delete')
                                                            @csrf
                                                            <button class="btn btn-outline-danger"><span
                                                                    class="bi bi-trash"></span></button>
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

    </main>
@endsection
