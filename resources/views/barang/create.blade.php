@extends('admin.admin')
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
                                    Tambah Data Barang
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
                                                          href="{{ url('./barang') }}">
                                                          <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">
                                                              Back</span></a>
                                                  </div>
                                  </td>
                                    <div class="card-title">Tambah Data Barang</div>
                                </div> <!--end::Header--> <!--begin::Form-->


                                <form action="{{ url('barang') }}" enctype="multipart/form-data"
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

                                                <form action="{{ url('barang') }}" enctype="multipart/form-data"
                                                    method="post">
                                                    {{ csrf_field() }}
                                                    <p>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Kode
                                                            Barang</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('kode_barang') is-invalid @enderror"
                                                                name="kode_barang" required type="text"
                                                                value="{{ old('kode_barang') }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Nama
                                                            Barang</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('nama_barang') is-invalid @enderror"
                                                                name="nama_barang" required type="text"
                                                                value="{{ old('nama_barang') }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Satuan</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('satuan') is-invalid @enderror"
                                                                name="satuan" required type="text"
                                                                value="{{ old('satuan') }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Stok</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('stok') is-invalid @enderror"
                                                                name="stok" required type="text"
                                                                value="{{ old('stok') }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Harga
                                                            Jual</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('harga_jual') is-invalid @enderror"
                                                                name="harga_jual" required type="text"
                                                                value="{{ old('harga_jual') }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">jenis barang</label>
                                                        <div class="col-sm-10">
                                                        <select class="form-control" id="id_jenis"  
                                                          name="id_jenis">
                                                          @foreach ($jenis as $item)
                                                            <option value='{{$item -> id_jenis}}'>
                                                            {{$item -> id_jenis}} - {{$item -> jenis_barang}}</option>
                                                            @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Username</label>
                                                        <div class="col-sm-10">
                                                        <select class="form-control" id="user"  
                                                          name="user_id">
                                                          @foreach ($pengguna as $item)
                                                            <option value='{{$item -> user_id}}'>
                                                            {{$item -> user_id}} - {{$item -> nm_user}}</option>
                                                            @endforeach
                                                            </select>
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