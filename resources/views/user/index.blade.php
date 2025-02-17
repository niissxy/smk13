@extends('admin.admin')
@section('title', 'Data User')
@section('content')
    <main class="main mt-2 mx-5" id="main">
        <div class="pagetitle">
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="./user">Master Data</a></li>
                    <li class="breadcrumb-item active">Data User</li>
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
                                                <h5 class="text-start">Data User</span></h5>
                                            </td>
                                        </tr>
                                    </table>

                                </div>
                                <div class="card-body table=responsive">
                                    <table class="table table-borderless datatable">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Id</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Password</th>
                                                <th>Level Akses</th>
                                                <th class="text-center">Fungsi
                                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($users as $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $item->id }}</td>
                                                    <td>{{ $item->name }}</td>
                                                    <td>{{ $item->email }}</td>
                                                    <td>{{ $item->password }}</td>
                                                    <td>{{ $item->level_akses }}</td>
                                                    <td align="end">
                                                        <a href="{{ url('user/' . $item->id . '/detail') }}" class="btn btn-outline-warning">
                                                            <span class="bi bi-file-person" style="font-size: 12px"></span></a>
                                                        &nbsp;&nbsp;
                                                        <a class="btn btn-outline-success"
                                                            href="{{ url('user/' . $item->id . '/edit') }}">
                                                            <span class="bi bi-pencil-square" style="font-size:12px"></span></a>
                                                        &nbsp;&nbsp;
                                                        <button class="btn btn-outline-danger bi bi-trash"
                                                            onclick="confirmDelete('{{ $item->id }}')">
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

