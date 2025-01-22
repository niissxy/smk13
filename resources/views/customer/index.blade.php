@extends('admin.admin')
@section('title', 'Data Customer')
@section('content')
    <main class="main mt-2 mx-5" id="main">
        <div class="pagetitle">
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="./customer">Master Data</a></li>
                    <li class="breadcrumb-item active">Data Customer</li>
                </ol>
            </nav>
        </div>

        <section class="section dashboard">
            <div class="col-12">
                <div class="row">
                    <div class="card top-selling overflow-auto">
                        <div class="content mt-3">
                            <div class="animated fadeIn">
                                <div class="card-header">
                                    <table border="0" cellpading="0" cellspacing="0" width="100%">
                                        <tr>
                                            <td>
                                                <div align="left">
                                                    <a class="btn btn-warning btn-sm" href="{{ url('customer/create') }}">
                                                    <span class="bi bi-plus-circle" style="font-size:16px">Tambah Data</span></a>
                                                </div>
                                            </td>
                                            <td>
                                                <h5 class="text-end">Data Customer</span></h5>
                                            </td>
                                        </tr>
                                    </table>

                                </div>
                                <div class="card-body table=responsive">
                                    <table class="table table-borderless datatable">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>ID Customer</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Nomor Telepon</th>
                                                <th>Alamat</th>
                                                <th>Diskon</th>
                                                <th class="text-end">Fungsi
                                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($customers as $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $item->customer_id }}</td>
                                                    <td>{{ $item->customer_name }}</td>
                                                    <td>{{ $item->email }}</td>
                                                    <td>{{ $item->nomor_telepon }}</td>
                                                    <td><textarea class="form-control" rows="3" readonly>{{ $item->alamat }}</textarea></td>
                                                    <td>{{ $item->diskon }}</td>
                                                    <td align="end">
                                                        <a class="btn btn-outline-success"
                                                            href="{{ url('customer/' . $item->customer_id . '/edit') }}">
                                                            <span class="bi bi-pencil-square"
                                                                style="font-size:12px"></span></a>
                                                        &nbsp;&nbsp;
                                                        <button class="btn btn-outline-danger bi bi-trash"
                                                            onclick="confirmDelete('{{ $item->customer_id }}')">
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
            <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"
                integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
            <script>
                function confirmDelete(customer_id) {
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
                            form.action = "{{ route('customer.destroy', ':customer_id') }}".replace(':customer_id', customer_id);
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
    </main>
@endsection

