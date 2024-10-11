@extends('admin.admin')
@section('title', 'Ubah Data Satuan')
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
                        Ubah Data Satuan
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
                                      href="{{ url('./satuan') }}">
                                      <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">
                                          Back</span></a>
                              </div>
              </td>
                <div class="card-title">Tambah Data Satuan</div>
            </div> 
                       
                     
                                

                                 <div class="col-12">
                                    <div class="card recent-sales overflow-auto">
                                    <div class="card-body">  
                                        <form action="{{ url('satuan/' .$satuan->id_satuan) }}" method="post"  enctype="multipart/form-data">
                                    
                                            @method('put')
                                            {{ csrf_field() }}
                                            <div class="row mb-3">
                                              <label for="id_jenis" class="col-sm-2 col-form-label">Id Satuan</label>
                                              <div class="col-sm-10">
                                                <input type="text" class="form-control"  readonly  value="{{ old('id_satuan',$satuan->id_satuan) }}" name="id_satuan"  required autofocus>
                                              </div>
                                            </div> 
                                            <div class="row mb-3">
                                              <label for="nik" class="col-sm-2 col-form-label">Satuan</label>
                                              <div class="col-sm-10">
                                                  <input type="text" class="form-control"    value="{{ old('satuan',$satuan->satuan) }}"  name="satuan"  required autofocus>
                                                </div>
                                            </div> 
                                              <div class="row mb-3">
                                                  <label for="nik" class="col-sm-2 col-form-label">Deskripsi</label>
                                                  <div class="col-sm-10">
                                                      <input type="text" class="form-control"    value="{{ old('deskripsi',$satuan->deskripsi) }}"  name="deskripsi"  required autofocus>
                                                    </div>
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