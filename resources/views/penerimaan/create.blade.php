@extends('admin.admin')
@section('title', 'Tambah Data Penerimaan Barang')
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
                                    Tambah Data Penerimaan Barang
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
                                                  <div align="right"><a class="btn btn-warning btn-sm"
                                                          href="{{ url('./penerimaan') }}">
                                                          <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">
                                                              Back</span></a>
                                                  </div>
                                  </td>
                                    <div class="card-title">Tambah Data Penerimaan</div>
                                </div> <!--end::Header--> <!--begin::Form-->


                                <form action="{{ url('penerimaan') }}" enctype="multipart/form-data"
                                method="post"><!--begin::Body-->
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

                                                <form action="{{ url('penerimaan') }}" enctype="multipart/form-data"
                                                    method="post">
                                                    {{ csrf_field() }}
                                                    <p>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Tanggal
                                                            Penerimaan</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('tgl_penerimaan') is-invalid @enderror"
                                                                name="tgl_penerimaan" required type="date"
                                                                value="{{ old('tgl_penerimaan') }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Kode Penerimaan</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('kode_penerimaan') is-invalid @enderror"
                                                                name="kode_penerimaan" required type="text"
                                                                value="{{ old('kode_penerimaan') }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="id_jenis">Suplier</label>
                                                    <div class="col-sm-10">
                                                        <select class="form-control" id="id_suplier" name="id_suplier" required>
                                                            <option value="">Pilih Suplier</option>
                                                                @foreach ($suplier as $item)
                                                            <option value="{{ $item->id_suplier }}">
                                                        {{ $item->nama_suplier }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                                </div>
                                                </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="id_jenis">Kode PO</label>
                                                    <div class="col-sm-10">
                                                    <select class="form-control" id="kode_po" name="kode_po" required>
                                                        <option value="">Pilih Kode PO</option>
                                                            @foreach ($po as $item)
                                                        <option value="{{ $item->kode_po }}">
                                                        {{ $item->kode_po }}
                                                    </option>
                                                    @endforeach
                                                    </select>
                                                    </div>
                                                    </div>
                                                    <!-- <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Kode PO</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('kode_po') is-invalid @enderror"
                                                                name="kode_po" required type="text"
                                                                value="{{ old('kode_po') }}">
                                                        </div>
                                                    </div> -->
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">No Faktur</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('no_faktur') is-invalid @enderror"
                                                                name="no_faktur" required type="text"
                                                                value="{{ old('no_faktur') }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Tanggal Faktur</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('tgl_faktur') is-invalid @enderror"
                                                                name="tgl_faktur" required type="date"
                                                                value="{{ old('tgl_faktur') }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">User</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('user') is-invalid @enderror"
                                                                name="user" required type="text"
                                                                value="{{ old('user') }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Nominal</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('nominal') is-invalid @enderror"
                                                                name="nominal" required type="text"
                                                                value="{{ old('nominal') }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Tipe Penerimaan</label>
                                                        <div class="col-sm-10">
                                                            <input autofocus
                                                                class="form-control @error('tipe_penerimaan') is-invalid @enderror"
                                                                name="tipe_penerimaan" required type="text"
                                                                value="{{ old('tipe_penerimaan') }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label for="top" class="col-sm-2 col-form-label">Tipe Pembayaran</label>
                                                        <div class="col-sm-10">
                                                            <select class="form-control" id="top" name="top">
                                                                <option value=''>Pilih Tipe Pembayaran</option>
                                                                <option value=''>Cash</option>
                                                                <option value=''>Non Cash</option>  
                                                            </select>    
                                                        </div>
                                                    </div>              

                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Username</label>
                                                        <div class="col-sm-10">
                                                            {{ Auth::user()->name }}
                                                            
                                                        </div>
                                                    </div>
                                                   
                                    </div> <!--end::Body--> <!--begin::Footer-->
                                    <div class="card-footer"> <button type="submit" class="btn btn-warning">Save</button> <button type="submit" class="btn float-end">Cancel</button> </div> <!--end::Footer-->
                                </form> <!--end::Form-->
                            </div> <!--end::Horizontal Form-->
                        </div>

                        <div class="card-body table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Kode Barang</th>
                                        <th>Nama Barang</th>
                                        <th>Satuan</th>
                                        <th>Exp Date</th>
                                        <th>Kode Penerimaan</th>
                                        <th>Jumlah PO</th>
                                        <th>Belum Terima</th>
                                        <th>Jumlah Terima</th>
                                        <th>Harga</th>
                                        <th>Diskon</th>
                                        <th>Diskon (Rp)</th>
                                        <th>Subtotal</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="penerimaan_detail">
                                    <tr>
                                        <td><input type="text" class="form-control" name="kode_barang[]"></td>
                                        <td><input type="text" class="form-control" name="nama_barang[]"></td>
                                        <td><input type="text" class="form-control" name="satuan[]"></td>
                                        <td><input type="date" class="form-control" name="exp_date[]"></td>
                                        <td><input type="text" class="form-control" name="kode_penerimaan[]"></td>
                                        <td><input type="text" class="form-control" name="jumlah_po[]"></td>
                                        <td><input type="text" class="form-control" name="belum_terima[]"></td>
                                        <td><input type="text" class="form-control" name="jumlah_terima[]"></td>
                                        <td><input type="text" class="form-control" name="harga[]"></td>
                                        <td><input type="text" class="form-control" name="diskon[]"></td>
                                        <td><input type="text" class="form-control" name="diskon_rp[]"></td>
                                        <td><input type="text" class="form-control" name="subtotal[]"></td>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>                            
                        </div>
      </section> 
</main> 
@endsection