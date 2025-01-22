@extends('admin.admin')
@section('title', 'Edit Data Penerimaan Barang')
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
                                    Edit Data Penerimaan Barang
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
                                    <div class="card-title">Edit Data Penerimaan</div>
                                </div> <!--end::Header--> <!--begin::Form-->


                                <form action="{{ url('penerimaan') }}" enctype="multipart/form-data"
                                method="post">
                                {{ csrf_field() }}
                                        <div class="card-body">
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="tgl_penerimaan">Tanggal Penerimaan</label>
                            <div class="col-sm-4">
                                <input autofocus
                                    class="form-control @error('tgl_penerimaan') is-invalid @enderror"
                                    name="tgl_penerimaan" required type="date"
                                    value="{{ old('tgl_penerimaan',$penerimaanBarang->tgl_penerimaan) }}">
                            </div>
                            <label class="col-sm-2 col-form-label" for="kode_penerimaan">Kode Penerimaan</label>
                            <div class="col-sm-4">
                                <input autofocus
                                    class="form-control @error('kode_penerimaan') is-invalid @enderror"
                                    name="kode_penerimaan" required type="text"
                                    value="{{ old('kode_penerimaan',$penerimaanBarang->kode_penerimaan) }}">
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="suplier">Suplier</label>
                            <div class="col-sm-4">
                                <select class="form-select" name="suplier" id="suplier">
                                <option value="suplier1" {{ $penerimaanBarang->suplier == 'suplier1' ? 'selected' : '' }}>Suplier 1</option>
                                <option value="suplier2" {{ $penerimaanBarang->suplier == 'suplier2' ? 'selected' : '' }}>Suplier 2</option>
                                <option value="suplier3" {{ $penerimaanBarang->suplier == 'suplier3' ? 'selected' : '' }}>Suplier 3</option> 
                                </select>
                            </div>
                            <label class="col-sm-2 col-form-label" for="kode_po">Kode PO</label>
                            <div class="col-sm-4">
                            <input autofocus
                                    class="form-control @error('kode_po') is-invalid @enderror"
                                    name="kode_po" required type="text"
                                    value="{{ old('kode_po',$penerimaanBarang->kode_po) }}">
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="no_faktur">No Faktur</label>
                            <div class="col-sm-4">
                                <input autofocus
                                    class="form-control @error('no_faktur') is-invalid @enderror"
                                    name="no_faktur" required type="text"
                                    value="{{ old('no_faktur',$penerimaanBarang->no_faktur) }}">
                            </div>
                            <label class="col-sm-2 col-form-label" for="tgl_faktur">Tanggal Faktur</label>
                            <div class="col-sm-4">
                                <input autofocus
                                    class="form-control @error('tgl_faktur') is-invalid @enderror"
                                    name="tgl_faktur" required type="date"
                                    value="{{ old('tgl_faktur',$penerimaanBarang->tgl_faktur) }}">
                            </div>
                        </div>

                            <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="pic_penerimaan">PIC Penerimaan</label>
                            <div class="col-sm-4">
                            <input type="text" class="form-control" name="pic_penerima" value="{{ Auth::user()->name }}" readonly>
                            </div>
                            <label class="col-sm-2 col-form-label" for="nominal">Nominal</label>
                            <div class="col-sm-4">
                                <input autofocus
                                    class="form-control @error('nominal') is-invalid @enderror"
                                    name="nominal" required type="text"
                                    value="{{ old('nominal',$penerimaanBarang->nominal) }}">
                            </div>
                            </div>
                            <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="tipe_penerimaan">Tipe Penerimaan</label>
                            <div class="col-sm-4">
                            <select class="form-select" name="tipe_penerimaan" id="tipe_penerimaan">
                                <option value="">-- Pilih Tipe Penerimaan --</option>
                                <option value='Purchase Order' {{ old('tipe_penerimaan', $penerimaanBarang->tipe_penerimaan) == 'Purchase Order' ? 'selected' : '' }}>Purchase Order</option>
                                <option value='Transfer Masuk' {{ old('tipe_penerimaan', $penerimaanBarang->tipe_penerimaan) == 'Transfer Masuk' ? 'selected' : '' }}>Transfer Masuk</option> 
                                </select>
                            </div>
                            <label class="col-sm-2 col-form-label" for="tipe_pembayaran">Tipe Pembayaran</label>
                            <div class="col-sm-4">
                                <select class="form-select" name="tipe_pembayaran" id="tipe_pembayaran">
                                    <option value="">-- Pilih Tipe Pembayaran --</option>
                                    <option value='Cash' {{ old('tipe_pembayaran', $penerimaanBarang->tipe_pembayaran) == 'Cash' ? 'selected' : '' }}>Cash</option>
                                    <option value='Non Cash' {{ old('tipe_pembayaran', $penerimaanBarang->tipe_pembayaran) == 'Non Cash' ? 'selected' : '' }}>Non Cash</option> 
                                </select>
                            </div>
                                                   
                                    </div> <!--end::Body--> <!--begin::Footer-->
                                    <div class="card-footer"> <button type="submit" class="btn btn-warning">Save</button> <button type="submit" class="btn float-end">Cancel</button> </div> <!--end::Footer-->
                                    <div class="card-header">
                            <table width="100%" border="0" cellpading="0" cellspacing="0">
                                <tr>
                                    <td>
                                        <div align="">
                                            <button type="button" class="btn btn-outline-warning btn-sm add_item_btn" id="addRow">
                                                <span class="bi bi-plus-circle" style="font-size: 16px"> Add More Row</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="card-body table-responsive">
                            <table class="table" id="table">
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
                                        <th>Diskon%</th>
                                        <th>Diskon (Rp)</th>
                                        <th>Subtotal</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="penerimaan_detail">
                                @foreach ($penerimaanDetail as $detail)
                                    <tr>
                                    <td> 
                                    <select class="form-select kode_barang" name="kode_barang[]">
                                                <option value="">{{ $detail->kode_barang }} - {{ $detail->nama_barang }}</option>
                                                @foreach ($penerimaanBarang as $item)
                                                    <option value="{{ $item->kode_barang }}" {{ old('kode_barang') == $item->kode_barang ? 'selected' : '' }}>
                                                        {{ $item->kode_barang }} - {{ $item->nama_barang }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td><input type="text" class="form-control" name="nama_barang[]" value="{{ old('nama_barang', $detail->nama_barang) }}" style="width: 100px;" readonly></td>
                                        <td><input type="text" class="form-control" name="satuan[]" value="{{ old('satuan', $detail->satuan) }}" readonly></td>
                                        <td><input type="date" class="form-control" name="exp_date[]" value="{{ old('exp_date', $detail->exp_date) }}"></td>
                                        <td><input type="text" class="form-control" name="kode_penerimaan[]" value="{{ old('kode_penerimaan', $detail->kode_penerimaan) }}" readonly></td>
                                        <td><input type="number" class="form-control" name="jumlah_po[]" value="{{ $jumlahPo ?? 0 }}" value="{{ old('jumlah_po', $detail->jumlah_po) }}" style="width: 80px;"></td>
                                        <td><input type="number" class="form-control" name="belum_terima[]" value="{{ old('belum_terima', $detail->belum_terima) }}" style="width: 80px;"></td>
                                        <td><input type="number" class="form-control" name="jumlah_terima[]" value="{{ old('jumlah_terima', $detail->jumlah_terima) }}" style="width: 80px;"></td>
                                        <td><input type="number" class="form-control" name="harga_beli[]" value="{{ old('harga_beli', $detail->harga_beli) }}" style="width: 100px;" readonly></td>
                                        <td><input type="number" class="form-control" name="diskon[]" value="{{ old('diskon', $detail->diskon) }}" readonly></td>a
                                        <td><input type="number" class="form-control" name="diskon_rp[]" value="{{ old('diskon_rp', $detail->diskon_rp) }}" style="width: 100px;" readonly></td>
                                        <td><input type="number" class="form-control" name="subtotal[]" value="{{ old('subtotal', $detail->subtotal) }}" style="width: 100px;" readonly></td>
                                        <td>
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteRow(this)">
                        <span class="bi bi-x-circle" style="font-size: 16px"></span>
                    </button>
                </td>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>                            
                        </div>
                        </div>
                       
                                </form> <!--end::Form-->
                            </div> <!--end::Horizontal Form-->
      </section> 
</main> 
@endsection