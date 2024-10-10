@extends('admin.admin')
@section('title', 'Data Jenis Barang')
@section('content')
<main id="main" class="main">  
<div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Master Data</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Tambah Data Jenis Barang</li>
                            </ol>
                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
</div>
             
    <section  class="section dashboard mx-5">
        <div class="card card-warning card-outline mx-5"> <!--begin::Header-->
            <div class="card-header">
                <td>
                    <div align="right"><a class="btn btn-warning btn-sm" href="{{ url('./jenis') }}">
                        <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">Back</span></a>
                    </div>
                </td>
                <div class="card-title">Tambah Data Jenis Barang</div>
            </div> <!--end::Header--> <!--begin::Form-->

                <form action="{{ url('jenis') }}" enctype="multipart/form-data" method="post"><!--begin::Body-->
                    <!-- <div class="card-body">
                            <div class="row mb-3"> <label for="name" class="col-sm-2 col-form-label">Id Jenis</label>
                                <div class="col-sm-10"> 
                                    <input autofocus
                                        class="form-control @error('id_jenis') is-invalid @enderror"
                                        name="id_jenis" required type="text"
                                        value="{{ old('id_jenis') }}"> </div>
                    </div> -->

                    <div class="col-12">
                        <div class="card recent-sales overflow-auto">
                            <div class="card-body">
                                
                                <form action="{{ url('jenis') }}" enctype="multipart/form-data" method="post">
                                {{ csrf_field() }}
                                <p>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Id Jenis</label>
                                    <div class="col-sm-10">
                                        <input autofocus
                                            class="form-control @error('id_jenis') is-invalid @enderror"
                                            name="id_jenis" required type="text"
                                            value="{{ old('id_jenis') }}">
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Jenis Barang</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('jenis_barang') is-invalid @enderror"
                                                name="jenis_barang" required type="text"
                                                value="{{ old('jenis_barang') }}">
                                        </div>
                                </div> 

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">User Id</label>
                                        <div class="col-sm-10">
                                            {{ Auth::user()->name }}
                                        </div>
                                </div> 

                                {{-- <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Created Time</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('created_time') is-invalid @enderror"
                                                name="created_time" required type=""
                                                value="{{ old('created_time') }}">
                                        </div>
                                </div> 

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Created Id</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('created_id') is-invalid @enderror"
                                                name="created_id" required type="text"
                                                value="{{ old('created_id') }}">
                                        </div>
                                </div>  --}}

                            </div> <!--end::Body--> <!--begin::Footer-->
                        <div class="card-footer"> <button type="submit" class="btn btn-warning">Save</button> <button type="submit" class="btn float-end">Cancel</button> </div> <!--end::Footer-->
                    </div> <!--end::Horizontal Form-->
                </form> <!--end::Form-->       
        </div>
    </section> 
</main> 
@endsection