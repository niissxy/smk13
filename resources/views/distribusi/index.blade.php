@extends('admin.admin')
@section('title', 'Data Distribusi')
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
                                Data Distribusi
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
                                                <h5 class="card-title">Data Distribusi</h5>
                                            </td>
                                            <td>
                                                <div align="right">
                                                    <a class="btn btn-warning btn-sm" href="{{ url('distribusi/create') }}">
                                                        <span class="bi bi-plus-circle" style="font-size:16px"> New</span></a>
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="card-body table-responsive">
                                    <table class="table table-borderless datatable">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Kode</th>
                                                <th>Tanggal</th>
                                                <th>Gudang Asal/Pengirim</th>
                                                <th>Gudang Penerima/Tujuan</th> 
                                                <th>Keterangan</th>
                                                <th class="text-end">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($distribusi as $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $item->kode }}</td>
                                                    <td>{{ date('d/m/Y', strtotime($item->tanggal)) }}</td>
                                                    <td>{{ $item->gudang_asal }}</td>
                                                    <td>{{ $item->gudang_tujuan }}</td>
                                                    <td>{{ $item->keterangan_header }}</td>
                                                    <td align="end">
                                                        <a class="btn btn-outline-success"
                                                            href="{{ url('distribusi/' . $item->kode . '/edit') }}">
                                                            <span class="bi bi-pencil-square" ></span></a>
                                                        &nbsp;&nbsp;
                                                        <button class="btn btn-outline-danger bi bi-trash"
                                                            onclick="confirmDelete('{{ $item->kode }}')">
                                                        </button>
                                                        &nbsp;&nbsp;
                                                        <a href="{{ route('distribusi.show', $item->kode) }}" class="btn btn-outline-primary bi bi-printer">
                                                        </a>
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
                function confirmDelete(kode) {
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
                            $.ajax({
                                url: "{{ url('distribusi') }}/" + kode,
                                type: 'DELETE',
                                data: {
                                    "_token": "{{ csrf_token() }}",
                                },
                                success: function (response) {
                                    console.log(response);  // Debugging log
                                    Swal.fire({
                                        title: 'Berhasil!',
                                        text: response.message,
                                        icon: 'success',
                                    }).then(() => {
                                        location.reload();  // Reload halaman setelah berhasil
                                    });
                                },
                                error: function (xhr, status, error) {
                                    console.log(xhr.responseText);  // Debugging error
                                    Swal.fire({
                                        title: 'Gagal!',
                                        text: 'Gagal menghapus data. ' + xhr.status + ': ' + xhr.statusText,
                                        icon: 'error',
                                    });
                                }
                            });
                        }
                    });
                }
            </script>
            

    </main>
@endsection
