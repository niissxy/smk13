@extends('main') 
@section('title','Data Jenis Barang')
@section('breadcrumbs') 
<main id="main" class="main">  
    <div class="pagetitle"> 
        <nav>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="./jenis">Master Data</a></li>
            <li class="breadcrumb-item active">Jenis Barang</li>
          </ol>
        </nav>
      </div>  
        <section  class="section dashboard">
          <div class="col-12">
            <div class="row">  
                <div class="card top-selling overflow-auto">  
                    <div class="content mt-3">
                        <div class="animated fadeIn">  
                                <div class="card-header"> 
                                    <table width="100%"  class="fa fa-text-height" aria-hidden="true"   border="0" cellpadding="0" cellspacing="0"   class="fa fa-align-center" > 
                                        <tr>
                                         <td><h5 class="card-title">Tambah Jenis Barang</span></h5></td>
                                         <td> 
                                           <div align="right"><a href="{{ url('./jenis')}}" class="btn btn-success btn-sm" >
                                             <span class="bi bi-arrow-left-circle-fill" style="font-size:16px"> Back</span></a> 
                                           </div> 
                                         </td> 
                                          </tr>
                                        </table>

                                        <div class="col-12">
                                            <div class="card recent-sales overflow-auto">
                                            <div class="card-body">
                                            <form action="{{ url('jenis/' .$jenis ->id_jenis)}}" method="post" enctype="multipart/form-data">
                                                @method('put')
                                                  {{ csrf_field() }} 
                                                  <p>
                                                    <div class="row mb-3"> 
                                                        <label for="name" class="col-sm-2 col-form-label">Id Jenis</label>
                                                        <div class="col-sm-10">
                                                          <input type="text"  class="form-control @error('id_jenis') is-invalid @enderror" readonly value="{{ old('id_jenis',$jenis->id_jenis) }}"  name="id_jenis" >
                                                           </div>
                                                      </div> 
                        
                                                      <div class="row mb-3">
                                                        <label for="name" class="col-sm-2 col-form-label">Jenis Barang</label>
                                                        <div class="col-sm-10">
                                                          <input type="text" class="form-control @error('jenis_barang') is-invalid @enderror"   value="{{ old('jenis_barang',$jenis->jenis_barang) }}"  name="jenis_barang"  required autofocus>
                                                           </div>
                                                      </div>  
                                                    <button type="submit" class="btn btn-success" style="font-size:16px"><span class="bi bi-save2 green-color">Update</span></button>
                                                </form>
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
=======
@extends('main')
@section('title', 'Data Jenis')
@section('breadcrumbs')
    <main class="main" id="main">
        <div class="pagetitle">
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="./anggotas">Master Data</a></li>
                    <li class="breadcrumb-item active">Data Jenis</li>
                </ol>
            </nav>
        </div>
        <section class="section dashboard">
            <div class="col-12">
                <div class="row">
                    <div class="card top-selling overflow-auto">
                        <div class="content mt-3">
                            <div class="animated fadeIn">

                                @if (session('status'))
                                    <div class="alert alert-success">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                <div class="card-header">
                                    <table aria-hidden="true" border="0" cellpadding="0" cellspacing="0"
                                        class="fa fa-text-height" class="fa fa-align-center" width="100%">
                                        <tr>
                                            <td>
                                                <h5 class="card-title">Ubah Data Jenis Barang</span></h5>
                                            </td>
                                            <td>
                                                <div align="right"><a class="btn btn-success btn-sm"
                                                        href="{{ url('./jenis') }}">
                                                        <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">
                                                            Back</span></a>
                                                </div>
                                            </td>
                                        </tr>
                                    </table>

                                    <div class="col-12">
                                        <div class="card recent-sales overflow-auto">
                                            <div class="card-body">
                                                <form action="{{ url('jenis/' . $jenis->id_jenis) }}"
                                                    enctype="multipart/form-data" method="post">

                                                    @method('put')
                                                    {{ csrf_field() }}
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="id_jenis">Id
                                                            Jenis</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus class="form-control" name="id_jenis" readonly
                                                                required type="text"
                                                                value="{{ old('id_jenis', $jenis->id_jenis) }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="nik">Jenis
                                                            Barang</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus class="form-control" name="jenis_barang"
                                                                required type="text"
                                                                value="{{ old('jenis_barang', $jenis->jenis_barang) }}">
                                                        </div>
                                                    </div>


                                                    <button class="btn btn-success" style="font-size:16px"
                                                        type="submit"><span class="bi bi-pencil-square green-color"> Update
                                                        </span></button>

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
