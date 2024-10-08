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

                                @if (session('success'))
                                    <script>
                                        Swal.fire({
                                            title: "Success!",
                                            text: "{{ session('success') }}",
                                            icon: "success"
                                        });
                                    </script>
                                @endif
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
                                                <th class="text-end">Fungsi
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
                                                    <td align="end">
                                                        <a class="btn btn-outline-success"
                                                            href="{{ url('user/' . $item->id . '/edit') }}">
                                                            <span class="bi bi-pencil-square"
                                                                style="font-size:12px"></span></a>
                                                        &nbsp;&nbsp;
                                                        <form action="{{ url('user/' . $item->id) }}" class="d-inline"
                                                            method="post">
                                                            @method('delete')
                                                            @csrf
                                                            <button class="btn btn-outline-danger delete"
                                                                data-id="{{ $item->id }}">
                                                                <span class="bi bi-trash"></span>
                                                            </button>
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
        <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
            crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            $(function() {
                $(document).on('click', '.delete', function(e) {
                    e.preventDefault();
                    var id = $(this).data('id');
                    var link = $(this).attr("href");

                    Swal.fire({
                        title: "Are you sure?",
                        text: "You won't be able to revert this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, delete it!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: "{{ url('user') }}" + '/' + id,
                                type: "DELETE",
                                data: {
                                    "_token": "{{ csrf_token() }}"
                                },
                                success: function(response) {
                                    Swal.fire({
                                        title: "Deleted!",
                                        text: "Your file has been deleted.",
                                        icon: "success"
                                    });
                                    setTimeout(function() {
                                        window.location.reload();
                                    }, 2000);
                                },
                                error: function(xhr, status, error) {
                                    console.log(xhr.responseText);
                                    Swal.fire({
                                        title: "Error!",
                                        text: "Something went wrong.",
                                        icon: "error"
                                    });
                                }
                            });
                        }
                    });
                });
            });
        </script>
    </main>
@endsection

