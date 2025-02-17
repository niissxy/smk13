@extends('admin.admin')
@section('title', 'Ubah Data User')
@section('content')
    <main class="main" id="main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Master Data</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li aria-current="page" class="breadcrumb-item active">
                                Ubah Data User
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="section dashboard mx-5 mt-2">
            <div class="card card-warning card-outline mx-5">
                <div class="card-header">
                    <td>
                        @if (session('status'))
                            <div class="alert alert-warning">
                                {{ session('status') }}
                            </div>
                        @endif
                        <div align="right"><a class="btn btn-warning btn-sm" href="{{ url('./user') }}">
                                <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">
                                    Back</span></a>
                        </div>
                    </td>
                    <div class="card-title">Edit Data User</div>
                </div>

                <div class="col-12">
                    <div class="card recent-sales overflow-auto">
                        <div class="card-body">
                            <form action="{{ url('user/' . $users->id) }}" enctype="multipart/form-data" method="post">

                                @method('put')
                                {{ csrf_field() }}
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="id">Id</label>
                                    <div class="col-sm-10">
                                        <input autofocus class="form-control" name="id" readonly required
                                            type="text" value="{{ old('id', $users->id) }}">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Name</label>
                                    <div class="col-sm-10">
                                        <input autofocus class="form-control" name="name" required type="text"
                                            value="{{ old('name', $users->name) }}">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="email">Email</label>
                                    <div class="col-sm-10">
                                        <input autofocus class="form-control" name="email" required type="text"
                                            value="{{ old('email', $users->email) }}">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="level_akses">Level Akses</label>
                                    <div class="col-sm-10">
                                        <input autofocus class="form-control" name="level_akses" required type="text"
                                            value="{{ old('level_akses', $users->level_akses) }}">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="motto">Motto</label>
                                    <div class="col-sm-10">
                                        <input autofocus class="form-control" name="motto" required type="text"
                                            value="{{ old('motto', $users->motto) }}">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="phone">Phone</label>
                                    <div class="col-sm-10">
                                        <input autofocus class="form-control" name="phone" required type="text"
                                            pattern="^[1-9][0-9]*$" value="{{ old('phone', $users->phone) }}">
                                        <small class="text-muted">Note: Don't add 0 in front of phone number, it will be added automatically as +62</small>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="picture">Picture</label>
                                    <div class="col-sm-10">
                                        <input autofocus class="form-control" name="picture" type="file"
                                            value="{{ old('picture', $users->picture ? asset('lte/src/assets/img/' . $users->picture) : '') }}">
                                        @if ($users->picture)
                                            <p class="text-muted">Current picture: {{ $users->picture }}</p>
                                        @endif
                                    </div>
                                </div>


                                <div class="card-footer">
                                    <button class="btn btn-warning" type="submit">Save</button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
