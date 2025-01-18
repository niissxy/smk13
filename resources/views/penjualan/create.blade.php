@extends('admin.admin')
@section('title', 'Data Penjualan')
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
                                <li class="breadcrumb-item active" aria-current="page">Tambah Data Penjualan</li>
                            </ol>
                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
</div>
             
    <section  class="section dashboard mx-5">
        <div class="card card-warning card-outline mx-5"> <!--begin::Header-->
            <div class="card-header">
                <td>
                    <div align="right"><a class="btn btn-warning btn-sm" href="{{ url('./penjualan') }}">
                        <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">Back</span></a>
                    </div>
                </td>
                <div class="card-title">Tambah Data Penjualan</div>
            </div> <!--end::Header--> <!--begin::Form-->

                <form action="{{ url('penjualan') }}" enctype="multipart/form-data" method="post"><!--begin::Body-->
                    <!-- <div class="card-body">
                            <div class="row mb-3"> <label for="name" class="col-sm-2 col-form-label">Id Jenis</label>
                                <div class="col-sm-10"> 
                                    <input autofocus
                                        class="form-control @error('kode_penjualan') is-invalid @enderror"
                                        name="kode_penjualan" required type="text"
                                        value="{{ old('kode_penjualan') }}"> </div>
                    </div> -->

                    <div class="col-12">
                        <div class="card recent-sales overflow-auto">
                            <div class="card-body">
                                
                                <form action="{{ url('penjualan') }}" enctype="multipart/form-data" method="post">
                                {{ csrf_field() }}
                                <p>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="kode_barang">Kode Barang</label>
                                    <div class="col-sm-10">
                                        <input autofocus
                                            class="form-control @error('kode_barang') is-invalid @enderror"
                                            name="kode_barang" required type="text"
                                            value="{{ old('kode_barang') }}">
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="nama_barang">Nama Barang</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('nama_barang') is-invalid @enderror"
                                                name="nama_barang" required type="text"
                                                value="{{ old('nama_barang') }}">
                                        </div>
                                </div> 

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="stok_asal">Stok Asal</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('stok_asal') is-invalid @enderror"
                                                name="stok_asal" required type="text"
                                                value="{{ old('stok_asal') }}">
                                        </div>
                                </div> 

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="stok_tujuan">Stok Tujuan</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('stok_tujuan') is-invalid @enderror"
                                                name="stok_tujuan" required type="text"
                                                value="{{ old('stok_tujuan') }}">
                                        </div>
                                </div> 
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="quantity">Quantity</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('quantity') is-invalid @enderror"
                                                name="quantity" required type="text"
                                                value="{{ old('quantity') }}">
                                        </div>
                                </div> 
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="keterangan ">Keterangan</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('keterangan ') is-invalid @enderror"
                                                name="keterangan " required type="text"
                                                value="{{ old('keterangan ') }}">
                                        </div>
                                </div> 

                            </div> <!--end::Body--> <!--begin::Footer-->
                        <div class="card-footer"> <button type="submit" class="btn btn-warning">Save</button> <button type="submit" class="btn float-end">Cancel</button> </div> <!--end::Footer-->
                    </div> <!--end::Horizontal Form-->
                </form> <!--end::Form-->       
        </div>
    </section> 
</main> 
@endsection