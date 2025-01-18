@extends('admin.admin')
@section('title', 'Data Customer')
@section('content')
<main id="main" class="main">  
    <div class="app-content-header"> 
        <div class="container-fluid"> 
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Master Data</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Tambah Data Customer
                        </li>
                    </ol>
                </div>
            </div> 
        </div> 
    </div>
         
    <section class="section dashboard mx-5 mt-2">
        <div class="card card-warning card-outline mx-5"> 
            <div class="card-header">
                <div align="right">
                    <a class="btn btn-warning btn-sm" href="{{ url('./customer') }}">
                        <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">Back</span>
                    </a>
                </div>
                <div class="card-title">Tambah Data Customer</div>
            </div> 

            <form action="{{ url('customer') }}" enctype="multipart/form-data" method="post">
                {{ csrf_field() }}
                <div class="col-12">
                    <div class="card recent-sales overflow-auto">
                        <div class="card-body">
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="customer_id">ID Customer</label>
                                <div class="col-sm-10">
                                    <input autofocus
                                        class="form-control @error('customer_id') is-invalid @enderror"
                                        name="customer_id" required type="text"
                                        value="{{ old('customer_id') }}">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="customer_name">Name</label>
                                <div class="col-sm-10">
                                    <input autofocus
                                        class="form-control @error('customer_name') is-invalid @enderror"
                                        name="customer_name" required type="text"
                                        value="{{ old('customer_name') }}">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="email">Email</label>
                                <div class="col-sm-10">
                                    <input autofocus
                                        class="form-control @error('email') is-invalid @enderror"
                                        name="email" required type="text"
                                        value="{{ old('email') }}">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="nomor_telepon">Nomor Telepon</label>
                                <div class="col-sm-10">
                                    <input autofocus
                                        class="form-control @error('nomor_telepon') is-invalid @enderror"
                                        name="nomor_telepon" required type="text"
                                        value="{{ old('nomor_telepon') }}">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="alamat">Alamat</label>
                                <div class="col-sm-10">
                                    <input autofocus
                                        class="form-control @error('alamat') is-invalid @enderror"
                                        name="alamat" required type="text"
                                        value="{{ old('alamat') }}">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="diskon">Diskon</label>
                                <div class="col-sm-10">
                                    <input autofocus
                                        class="form-control @error('diskon') is-invalid @enderror"
                                        name="diskon" required type="text"
                                        value="{{ old('diskon') }}">
                                </div>
                            </div>
                        </div> 
                        <div class="card-footer"> 
                            <button type="submit" class="btn btn-warning">Save</button>
                        </div>
                    </div> 
                </div>
            </form> 
        </div> 
    </section> 
</main> 
@endsection
