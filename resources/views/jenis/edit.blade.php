@extends('admin.admin')
@section('title', 'Ubah Data Jenis Barang')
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
                    <li class="breadcrumb-item active" aria-current="page">Ubah Data Jenis Barang</li>
                </ol>
            </div>
        </div> <!--end::Row-->
   </div> <!--end::Container-->
</div>
             
    <section  class="section dashboard mx-5">
        <div class="card card-warning card-outline mx-5"> <!--begin::Header-->
            <div class="card-header">
                <td>
                    {{-- @if(session('success'))
                        <script>
                            Swal.fire({
                                title: "success",
                                text: "{{ session('success') }}",
                                icon: "success"
                            });
                        </script>
                    @elseif(session('error'))
                        <script>
                            Swal.fire({
                                title: "Oops...",
                                text: "{{ session('error') }}",
                                icon: "error"
                            });
                        </script>
                    @endif --}}
                    @if (session('status'))
                    <div class="alert alert-warning">
                        {{ session('status') }}
                    </div>
                    @endif
                    
                    <div align="right"><a class="btn btn-warning btn-sm" href="{{ url('./jenis') }}">
                        <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">Back</span></a>
                    </div>
                </td>
            <div class="card-title">Ubah Data Jenis Barang</div>
        </div> <!--end::Header--> <!--begin::Form-->


        <form action="{{ url('jenis/' .$jenis->id_jenis) }}" method="post"  enctype="multipart/form-data">
            <!--begin::Body-->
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

                            <form action="{{ url('jenis/' .$jenis->id_jenis) }}" method="post"  enctype="multipart/form-data">
                            @method('put')                   
                            {{ csrf_field() }}
                            <p>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Id Jenis</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control"  readonly  value="{{ old('id_jenis',$jenis->id_jenis) }}"  name="id_jenis"  required autofocus>
                                        </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Jenis Barang</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="{{ old('jenis_barang',$jenis->jenis_barang) }}"  name="jenis_barang"  required autofocus>
                                        </div>
                                </div> 
                                
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">User Id</label>
                                        <div class="col-sm-10">
                                            {{ Auth::user()->name }}
                                        </div>
                                </div> 
                                
                                {{-- <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Time Update</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control"  readonly  value="{{ old('update_time',$jenis->update_time) }}"  name="update_time"  required autofocus>
                                        </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Id Update</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="{{ old('update_id',$jenis->update_id) }}"  name="update_id"  required autofocus>
                                        </div>
                                </div>       
                        </div> <!--end::Body--> <!--begin::Footer--> --}}

                                <div class="card-footer"> <button type="submit" class="btn btn-warning">Update</button> <button type="submit" class="btn float-end">Cancel</button> </div> <!--end::Footer-->
                            </form> <!--end::Form-->

                    </div> <!--end::Horizontal Form-->
                </div>
      </section> 
</main> 
@endsection