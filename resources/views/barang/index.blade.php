@extends('admin.admin')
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
                                    Data Barang
                                </li>
                            </ol>
                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
            </div>

      <section  class="section dashboard mt-2 mx-5">
        <div class="col-12">
          <div class="row">  
              <div class="card top-selling overflow-auto">  
                  <div class="content mt-3">
                      <div class="animated fadeIn">  
                        
                      <div class="card-header"> 
                                    <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                        <tr>
                                          <td><h5 class="card-title">Data Barang</span></h5></td>
                                          <td> 
                                            <div align="right">   
                                              <a href="{{ url('barang/show')}}"  class="btn btn-warning btn-sm"  role="button" aria-disabled="true">
                                                <span class="bi bi-printer" style="font-size:16px"> Print Data</span> </a>  
                                              
                                                 <a href="{{ url('barang/create')}}" class="btn btn-warning btn-sm">
                                                <span class="bi bi-plus-circle" style="font-size:16px"> New</span></a> 
                                              </div> 
             
                                        </tr>
                                     </table>
                                     
                                </div>
                      <div class="card-body table-responsive"> 
                                  <table class="table table-borderless datatable">
                                              <thead>
                                                  <tr>
                                                  <th>No.</th>
                                                  <th>Kode Barang</th> 
                                                  <th>Nama Barang</th> 
                                                  <th>Satuan</th> 
                                                  <th>Stok</th>
                                                  <th>Harga Jual</th>
                                                  <th>Id Jenis</th>
                                                  <th>User Id</th>
                                                  <th>Ubah</th>
                                                  <th>Hapus</th>
                                                 </tr>
                                              </thead>
                                              <tbody>
                                                @foreach ($barang as $item)
                                                <tr>
                                                    <td>{{$loop -> iteration}}</td>
                                                    <td>{{$item -> kode_barang}}</td> 
                                                    <td>{{$item -> nama_barang}}</td>
                                                    <td>{{$item -> satuan}}</td>
                                                    <td>{{$item -> stok}}</td>
                                                    <td>{{$item -> harga_jual}}</td>
                                                    <td>{{$item -> id_jenis}}</td>
                                                    <td>{{$item -> user_id}}</td>  
                                                    <td> <a href="{{ url('barang/' .$item->kode_barang.'/edit')}}" class="btn btn-warning btn-sm" >
                                                      <span class="bi bi-pencil-square" style="font-size:12px"></span></a></td>
                                                    <td> <form action="{{ url('barang/' .$item->kode_barang)}}" method="post" class="d-inline" onsubmit="return confirm('Yakin Hapus Data')">
                                                        @method('delete')
                                                        @csrf
                                                        <button class="btn btn-warning btn-sm"><span class="bi bi-trash"></span></button> 
                                                         </td>
                                                        </form></td>
                                                </tr>
                                                @endforeach
                                              </tbody>
                                                  
                                   </table>
                                </div>
                         
                      </div> 
                  </div> 
              </div>
          </div>
      </div>
    </section> 
      
</main> 
@endsection