@extends('admin.admin')
@section('title', 'Data Purchase Order')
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
                                <li class="breadcrumb-item active" aria-current="page">Tambah Data Purchase Order</li>
                            </ol>
                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
</div>
             
    <section  class="section dashboard mx-5">
        <div class="card card-warning card-outline mx-5"> <!--begin::Header-->
            <div class="card-header">
                <td>
                    <div align="right"><a class="btn btn-warning btn-sm" href="{{ url('./po') }}">
                        <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">Back</span></a>
                    </div>
                </td>
                <div class="card-title">Tambah Data Purchase Order</div>
            </div> <!--end::Header--> <!--begin::Form-->

                <form action="{{ url('po') }}" enctype="multipart/form-data" method="post"><!--begin::Body-->
                    <!-- <div class="card-body">
                            <div class="row mb-3"> <label for="name" class="col-sm-2 col-form-label">Id po</label>
                                <div class="col-sm-10"> 
                                    <input autofocus
                                        class="form-control @error('kode_po') is-invalid @enderror"
                                        name="kode_po" required type="text"
                                        value="{{ old('kode_po') }}"> </div>
                    </div> -->

                    <div class="col-12">
                        <div class="card recent-sales overflow-auto">
                            <div class="card-body">
                                
                                <form action="{{ url('po') }}" enctype="multipart/form-data" method="post">
                                {{ csrf_field() }}
                                <p>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Kode PO</label>
                                    <div class="col-sm-10">
                                        <input autofocus
                                            class="form-control @error('kode_po') is-invalid @enderror"
                                            name="kode_po" required type="text"
                                            value="{{ old('kode_po') }}">
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Tanggal PO</label>
                                    <div class="col-sm-10">
                                        <input autofocus
                                            class="form-control @error('tgl_po') is-invalid @enderror"
                                            name="tgl_po" required type="date"
                                            value="{{ old('tgl_po', date('Y-m-d')) }}">
                                    </div>
                                </div>                    

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Tanggal Kirim</label>
                                    <div class="col-sm-10">
                                        <input autofocus
                                            class="form-control @error('tgl_kirim') is-invalid @enderror"
                                            name="tgl_kirim" required type="text"
                                            value="{{ old('tgl_kirim , date('Y-m-d')') }}">
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">Suplier</label>
                                    <div class="col-sm-10">
                                        <input autofocus
                                            class="form-control @error('suplier') is-invalid @enderror"
                                            name="suplier" required type="text"
                                            value="{{ old('suplier') }}">
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label for="tipe_po" class="col-sm-2 col-form-label">Tipe PO</label>
                                    <div class="col-sm-10">
                                        <select class="form-control" id="tipe_po" name="tipe_po">
                                            <option value=''>Pilih Tipe PO</option>
                                            <option value='Normal'>Normal</option>
                                            <option value='Urgent'>Urgent</option>  
                                        </select>    
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label for="top" class="col-sm-2 col-form-label">Term Of Payment</label>
                                    <div class="col-sm-10">
                                        <select class="form-control" id="top" name="top">
                                            <option value=''>Pilih Term Of Payment</option>
                                            <option value='1'>1 Hari</option>
                                            <option value='2'>7 Hari</option>  
                                            <option value='3'>14 Hari</option>
                                            <option value='4'>30 Hari</option>  
                                        </select>    
                                    </div>
                                </div> 

                                <div class="row mb-3">
                                    <label for="tipe_top" class="col-sm-2 col-form-label">Tipe TOP</label>
                                    <div class="col-sm-10">
                                        <select class="form-control" id="tipe_top" name="tipe_top">
                                            <option value=''>Pilih Term Of Payment</option>
                                            <option value='Sebelum Terima Barang'>Sebelum Terima Barang</option>
                                            <option value='Setelah Terima Barang'>Setelah Terima Barang</option>  
                                        </select>    
                                    </div>
                                </div> 

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="name">PIC Terima</label>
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