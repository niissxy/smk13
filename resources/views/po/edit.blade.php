@extends('admin.admin')
@section('title', 'Ubah Data Purchase Order')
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
                    <li class="breadcrumb-item active" aria-current="page">Ubah Data Purchase Order</li>
                </ol>
            </div>
        </div> <!--end::Row-->
   </div> <!--end::Container-->
</div>
             
    <section  class="section dashboard mx-5">
        <div class="card card-warning card-outline mx-5"> <!--begin::Header-->
            <div class="card-header">
                <td>
                    @if(session('success'))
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
                    @endif
                    {{-- @if (session('status'))
                    <div class="alert alert-warning">
                        {{ session('status') }}
                    </div>
                    @endif --}}

                    <div align="right"><a class="btn btn-warning btn-sm" href="{{ url('./po') }}">
                        <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">Back</span></a>
                    </div>
                </td>
            <div class="card-title">Ubah Data Purchase Order</div>
        </div> <!--end::Header--> <!--begin::Form-->


        <form action="{{ url('po/' .$po->kode_po) }}" method="post"  enctype="multipart/form-data">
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

                            <form action="{{ url('po/' .$po->kode_po) }}" method="post"  enctype="multipart/form-data">
                            @method('put')                   
                            {{ csrf_field() }}
                            <p>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Kode PO</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control"  readonly  value="{{ old('kode_po',$po->kode_po) }}"  name="kode_po"  required autofocus>
                                        </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Tanggal PO</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" readonly value="{{ old('tgl_po',$po->tgl_po) }}"  name="tgl_po"  required autofocus>
                                        </div>
                                </div> 
                                
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Tanggal Kirim</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" readonly value="{{ old('tgl_kirim',$po->tgl_kirim) }}"  name="tgl_kirim"  required autofocus>
                                        </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Suplier</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" readonly value="{{ old('suplier',$po->suplier) }}"  name="suplier"  required autofocus>
                                        </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Tipe PO</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" readonly value="{{ old('tipe_po',$po->tipe_po) }}"  name="tipe_po"  required autofocus>
                                        </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Term Of Payment</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" readonly value="{{ old('top',$po->top) }}"  name="top"  required autofocus>
                                        </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Tipe TOP</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" readonly value="{{ old('tipe_top',$po->tipe_top) }}"  name="tipe_top"  required autofocus>
                                        </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">PIC Terima</label>
                                        <div class="col-sm-10">
                                            {{ Auth::user()->name }}
                                        </div>
                                </div> 
                                
                                {{-- <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Time Update</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control"  readonly  value="{{ old('update_time',$po->update_time) }}"  name="update_time"  required autofocus>
                                        </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Id Update</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="{{ old('update_id',$po->update_id) }}"  name="update_id"  required autofocus>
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