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
                                @include('sweetalert::alert')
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
                                                        @method('delete')
                                                        @csrf
                                                        <a class="btn btn-outline-danger bi bi-trash" data-confirm-delete="true"
                                                            href="{{ route('user.destroy', $item->id) }}"></a>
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
