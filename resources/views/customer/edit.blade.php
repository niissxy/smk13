@extends('admin.admin')
@section('title', 'Data Customer')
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
                                <li class="breadcrumb-item active" aria-current="page">Tambah Data Customer</li>
                            </ol>
                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
</div>
             
    <section  class="section dashboard mx-5">
        <div class="card card-warning card-outline mx-5"> <!--begin::Header-->
            <div class="card-header">
                <td>
                    <div align="right"><a class="btn btn-warning btn-sm" href="{{ url('./customer') }}">
                        <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">Back</span></a>
                    </div>
                </td>
                <div class="card-title">Tambah Data Customer</div>
            </div> <!--end::Header--> <!--begin::Form-->

                <form action="{{ url('customer/' .$customers->customer_id) }}" method="post"  enctype="multipart/form-data">
                    <!-- <div class="card-body">
                            <div class="row mb-3"> <label for="name" class="col-sm-2 col-form-label">Id customer</label>
                                <div class="col-sm-10"> 
                                    <input autofocus
                                        class="form-control @error('customer_id') is-invalid @enderror"
                                        name="customer_id" required type="text"
                                        value="{{ old('customer_id') }}"> </div>
                    </div> -->

                    <div class="col-12">
                        <div class="card recent-sales overflow-auto">
                            <div class="card-body">
                                
                                <form action="{{ url('customer/' .$customers->customer_id) }}" method="post"  enctype="multipart/form-data">
                            @method('put')                   
                            {{ csrf_field() }}
                                {{ csrf_field() }}
                                <p>
                                    <div class="row mb-3">
                                        <label class="col-sm-2 col-form-label" for="name">ID Customer</label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control"  readonly  value="{{ old('customer_id',$customers->customer_id) }}"  name="customer_id"  required autofocus>
                                            </div>
                                    </div>
                                
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="customer_name">Name</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('customer_name') is-invalid @enderror"
                                                name="customer_name" required type="text"
                                            value="{{ old('customer_name', $customers->customer_name) }}">
                                        </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="email">Email</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('email') is-invalid @enderror"
                                                name="email" required type="text"
                                                value="{{ old('email', $customers->email) }}">
                                        </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="nomor_telepon">Nomor Telepon</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('nomor_telepon') is-invalid @enderror"
                                                name="nomor_telepon" required type="text"
                                                value="{{ old('nomor_telepon', $customers->nomor_telepon) }}">
                                        </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="alamat">Alamat</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('alamat') is-invalid @enderror"
                                                name="alamat" required type="text"
                                                value="{{ old('alamat', $customers->alamat) }}">
                                        </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="diskon">Diskon</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('diskon') is-invalid @enderror"
                                                name="diskon" required type="text"
                                                value="{{ old('diskon', $customers->diskon) }}">
                                        </div>
                                </div>
                            </div> <!--end::Body--> <!--begin::Footer-->
                        <div class="card-footer"> 
                            <button type="submit" class="btn btn-warning">Save</button>
                            <a href="{{ url('/customer') }}" class="btn btn-danger">Cancel</a>
                        </div> <!--end::Footer-->
                    </div> <!--end::Horizontal Form-->
                </form> <!--end::Form-->       
        </div>
    </section> 
</main> 
@endsection