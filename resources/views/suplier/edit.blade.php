@extends('admin.admin')
@section('title', 'Ubah Data Suplier')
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
                                    Ubah Data Suplier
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
                                  @if (session('success'))
                                  <script>
                                    Swal.fire({
                                        title: 'Success!',
                                        text: "{{ session('success') }}",
                                        icon: 'success',
                                        confirmButtonText: 'OK'
                                    });
                                  </script>
                                  @elseif (session('error'))
                                  <script>
                                    Swal.fire({
                                        title: 'Error',
                                        text: "{{ session('error') }}",
                                        icon: 'success',
                                        confirmButtonText: 'OK'
                                    })
                                  </script>
                                 @endif
                                                  <div align="right"><a class="btn btn-warning btn-sm"
                                                          href="{{ url('./suplier') }}">
                                                          <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">
                                                              Back</span></a>
                                                  </div>
                                  </td>
                                    <div class="card-title">Ubah Data Suplier</div>
                                </div> <!--end::Header--> <!--begin::Form-->


                                <form action="{{ url('suplier/' .$suplier->id_suplier) }}" method="post"  enctype="multipart/form-data">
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

                                            <form action="{{ url('suplier/' .$suplier->id_suplier) }}" method="post"  enctype="multipart/form-data">
                                                    @method('put')                   
                                                    {{ csrf_field() }}
                                                    <p>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Id
                                                            Suplier</label>
                                                        <div class="col-sm-10">
                                                        <input type="text" class="form-control"  readonly  value="{{ old('id_suplier',$suplier->id_suplier) }}"  name="id_suplier"  required autofocus>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Nama
                                                            Suplier</label>
                                                        <div class="col-sm-10">
                                                        <input type="text" class="form-control" value="{{ old('nama_suplier',$suplier->nama_suplier) }}"  name="nama_suplier"  required autofocus>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Alamat Suplier</label>
                                                        <div class="col-sm-10">
                                                        <input type="text" class="form-control" value="{{ old('alamat_suplier',$suplier->alamat_suplier) }}"  name="alamat_suplier"  required autofocus>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Telepon Suplier</label>
                                                        <div class="col-sm-10">
                                                        <input type="text" class="form-control" value="{{ old('telepon_suplier',$suplier->telepon_suplier) }}"  name="telepon_suplier"  required autofocus>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label for="top" class="col-sm-2 col-form-label">Term Of Payment</label>
                                                        <div class="col-sm-10">
                                                            <select class="form-control" id="top" name="top">
                                                                <!-- <option value="{{ old('top',$suplier->top) }}" >{{ old('top') }}</option> -->
                                                                <option value='1 Hari' {{ old('top', $suplier->top) == '1 Hari' ? 'selected' : '' }}>1 Hari</option>
                                                                <option value='7 Hari' {{ old('top', $suplier->top) == '7 Hari' ? 'selected' : '' }}>7 Hari</option>  
                                                                <option value='14 Hari' {{ old('top', $suplier->top) == '14 Hari' ? 'selected' : '' }}>14 Hari</option>
                                                                <option value='30 Hari' {{ old('top', $suplier->top) == '30 Hari' ? 'selected' : '' }}>30 Hari</option>     
                                                            </select>    
                                                        </div>
                                                    </div> 
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Diskon Suplier</label>
                                                        <div class="col-sm-10">
                                                        <input type="text" class="form-control" value="{{ old('diskon_suplier',$suplier->diskon_suplier) }}"  name="diskon_suplier"  required autofocus>
                                                        </div>
                                                    </div> 
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Username</label>
                                                        <div class="col-sm-10">
                                                            {{ Auth::user()->name }}
                                                            
                                                        </div>
                                                    </div>
                                                    
                                                   
                                    </div> <!--end::Body--> <!--begin::Footer-->
                                    <div class="card-footer"> <button type="submit" class="btn btn-warning">Update</button> <button type="submit" class="btn float-end">Cancel</button> </div> <!--end::Footer-->
                                </form> <!--end::Form-->
                            </div> <!--end::Horizontal Form-->
                        </div>
      </section> 
</main> 
@endsection