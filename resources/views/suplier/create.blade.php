@extends('admin.admin')
@section('title', 'Tambah Data Suplier')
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
                                <li class="breadcrumb-item active" aria-current="page">
                                    Tambah Data Suplier
                                </li>
                            </ol>
                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
            </div>
             
        <section  class="section dashboard mx-5">
        <div class="card card-warning card-outline mx-5"> <!--begin::Header-->
                                <div class="card-header">
                                  <td>
                                                  <div align="right"><a class="btn btn-warning btn-sm"
                                                          href="{{ url('./suplier') }}">
                                                          <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">
                                                              Back</span></a>
                                                  </div>
                                  </td>
                                    <div class="card-title">Tambah Data Suplier</div>
                                </div> <!--end::Header--> <!--begin::Form-->


                                <form action="{{ url('suplier') }}" enctype="multipart/form-data"
                                method="post"><!--begin::Body-->
                                    <!-- <div class="card-body">
                                        <div class="row mb-3"> <label for="name" class="col-sm-2 col-form-label">Kode Barang</label>
                                            <div class="col-sm-10"> 
                                            <input autofocus
                                              class="form-control @error('kode_barang') is-invalid @enderror"
                                              name="kode_barang" required type="text"
                                              value="{{ old('kode_barang') }}"> </div>
                                        </div> -->

                                        <div class="col-12">
                                        <div class="card recent-sales overflow-auto">
                                            <div class="card-body">

                                                <form action="{{ url('suplier') }}" enctype="multipart/form-data"
                                                    method="post">
                                                    {{ csrf_field() }}
                                                    <p>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Id
                                                            Suplier</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('id_suplier') is-invalid @enderror"
                                                                name="id_suplier" required type="text"
                                                                value="{{ old('id_suplier') }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Nama
                                                            Suplier</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('nama_suplier') is-invalid @enderror"
                                                                name="nama_suplier" required type="text"
                                                                value="{{ old('nama_suplier') }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Alamat Suplier</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('alamat_suplier') is-invalid @enderror"
                                                                name="alamat_suplier" required type="text"
                                                                value="{{ old('alamat_suplier') }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Telepon Suplier</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('telepon_suplier') is-invalid @enderror"
                                                                name="telepon_suplier" required type="text"
                                                                value="{{ old('telepon_suplier') }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Term Of Payment</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('top') is-invalid @enderror"
                                                                name="top" required type="text"
                                                                value="{{ old('top') }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Created At</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('created_at') is-invalid @enderror"
                                                                name="created_at" required type="text"
                                                                value="{{ old('created_at') }}">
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
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Updated At</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('updated_at') is-invalid @enderror"
                                                                name="updated_at" required type="text"
                                                                value="{{ old('updated_at') }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Updated Id</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('updated_id') is-invalid @enderror"
                                                                name="updated_id" required type="text"
                                                                value="{{ old('updated_id') }}">
                                                        </div>
                                                    </div>
                                                    
                                                   
                                                   
                                    </div> <!--end::Body--> <!--begin::Footer-->
                                    <div class="card-footer"> <button type="submit" class="btn btn-warning">Save</button> <button type="submit" class="btn float-end">Cancel</button> </div> <!--end::Footer-->
                                </form> <!--end::Form-->
                            </div> <!--end::Horizontal Form-->
                        </div>
      </section> 
</main> 
@endsection