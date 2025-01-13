@extends('admin.admin')
@section('title', 'Data Satuan')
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
                            Tambah Data Satuan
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
                    <a class="btn btn-warning btn-sm" href="{{ url('./satuan') }}">
                        <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">Back</span>
                    </a>
                </div>
                <div class="card-title">Tambah Data Satuan</div>
            </div> 

            <form action="{{ url('satuan') }}" enctype="multipart/form-data" method="post">
                {{ csrf_field() }}
                <div class="col-12">
                    <div class="card recent-sales overflow-auto">
                        <div class="card-body">
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="id_satuan">Id Satuan</label>
                                <div class="col-sm-10">
                                    <input autofocus
                                        class="form-control @error('id_satuan') is-invalid @enderror"
                                        name="id_satuan" required type="text"
                                        value="{{ old('id_satuan') }}">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="satuan">Satuan</label>
                                <div class="col-sm-10">
                                    <input autofocus
                                        class="form-control @error('satuan') is-invalid @enderror"
                                        name="satuan" required type="text"
                                        value="{{ old('satuan') }}">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="deskripsi">Deskripsi</label>
                                <div class="col-sm-10">
                                    <input autofocus
                                        class="form-control @error('deskripsi') is-invalid @enderror"
                                        name="deskripsi" required type="text"
                                        value="{{ old('deskripsi') }}">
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
