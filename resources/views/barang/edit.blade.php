@extends('admin.admin')
@section('title', 'Ubah Data Barang')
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
                        Ubah Data Barang
                    </li>
                </ol>
            </div>
        </div> 
    </div> 
</div>

        <section  class="section dashboard mx-5 mt-2">
          <div class="card card-warning card-outline mx-5"> 
            <div class="card-header">
              <td>
                @if (session('status'))
                    <div class="alert alert-warning">
                        {{ session('status') }}
                    </div>
                @endif
                              <div align="right"><a class="btn btn-warning btn-sm"
                                      href="{{ url('./barang') }}">
                                      <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">
                                          Back</span></a>
                              </div>
              </td>
                <div class="card-title">Tambah Data Barang</div>
            </div> 
                       
                     
                                

                                 <div class="col-12">
                                    <div class="card recent-sales overflow-auto">
                                    <div class="card-body">  
                                        <form action="{{ url('barang/' .$barang->kode_barang) }}" method="post"  enctype="multipart/form-data">
                                    
                                            @method('put')
                                            {{ csrf_field() }}
                                            <div class="row mb-3">
                                              <label for="id_jenis" class="col-sm-2 col-form-label">Kode Barang</label>
                                              <div class="col-sm-10">
                                                  <input type="text" class="form-control"  readonly  value="{{ old('kode_barang',$barang->kode_barang) }}"  name="kode_barang"  required autofocus>
                                                </div>
                                            </div> 
                                              <div class="row mb-3">
                                                  <label for="nik" class="col-sm-2 col-form-label">Nama Barang</label>
                                                  <div class="col-sm-10">
                                                      <input type="text" class="form-control"    value="{{ old('nama_barang',$barang->nama_barang) }}"  name="nama_barang"  required autofocus>
                                                    </div>
                                                </div> 
                                                <div class="row mb-3">
                                                  <label for="nik" class="col-sm-2 col-form-label">Satuan</label>
                                                  <div class="col-sm-10">
                                                      <input type="text" class="form-control"    value="{{ old('satuan',$barang->satuan) }}"  name="satuan"  required autofocus>
                                                    </div>
                                                </div> 
                                                <div class="row mb-3">
                                                  <label for="nik" class="col-sm-2 col-form-label">Stok</label>
                                                  <div class="col-sm-10">
                                                      <input type="text" class="form-control"    value="{{ old('stok',$barang->stok) }}"  name="stok"  required autofocus>
                                                    </div>
                                                </div> 
                                                <div class="row mb-3">
                                                  <label for="nik" class="col-sm-2 col-form-label">Harga Jual</label>
                                                  <div class="col-sm-10">
                                                      <input type="text" class="form-control"    value="{{ old('harga_jual',$barang->harga_jual) }}"  name="harga_jual"  required autofocus>
                                                    </div>
                                                </div> 
                                                <div class="row mb-3">
                                                  <label for="nik" class="col-sm-2 col-form-label">Id Jenis</label>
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
                                                  <label for="nik" class="col-sm-2 col-form-label">User ID</label>
                                                  <div class="col-sm-10">
                                                    <select class="form-control" id="user"  
                                                    name="user_id">
                                                    @foreach ($pengguna as $item)
                                                      <option value='{{$item -> user_id}}'>
                                                      {{$item -> user_id}} - {{$item -> nm_user}}</option>
                                                      @endforeach
                                                      </select>
                                                </div> 
                   
                             
                                                <div class="card-footer"> 
                                                  <button type="submit" class="btn btn-warning">Save</button> 
                                                </div>
                             
                                           </form> 
                                            </div> 
                                        </div> 
                                    </div>
                                </div>
                                     
                                 
                                  </div>
                           
                        </div> 
                    </div> 
                </div>
            </div>
        </div>
      </section> 
</main> 
@endsection