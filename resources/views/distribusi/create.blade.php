@extends('admin.admin')
@section('title', 'Data Distribusi')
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
                            Tambah Data Barang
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
                    <a class="btn btn-warning btn-sm" href="{{ url('./distribusi') }}">
                        <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">Back</span>
                    </a>
                </div>
                <div class="card-title">Tambah Data Barang</div>
            </div> 

            <form action="{{ url('distribusi') }}" enctype="multipart/form-data" method="post">
                {{ csrf_field() }}
                <div class="col-12">
                    <div class="card recent-sales overflow-auto">
                        <div class="card-body">
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="satuan">Satuan</label>
                                <div class="col-sm-10">
                                    <select class="form-control" id="satuan" name="satuan" required>
                                        <option value="">Pilih Satuan</option>
                                        @foreach ($satuan as $item)
                                            <option value="{{ $item->id_satuan }}">
                                                {{ $item->satuan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="id_barang">Barang</label>
                                <div class="col-sm-10">
                                    <select class="form-control" id="id_barang" name="id_barang" required>
                                        <option value="">Pilih Barang</option>
                                        @foreach ($barang as $item)
                                            <option value="{{ $item->id_barang }}">
                                                {{ $item->barang }}
                                            </option>
                                        @endforeach
                                    </select>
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
