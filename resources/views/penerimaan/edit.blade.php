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


        <form action="{{ route('penerimaan.update', $penerimaan->kode_penerimaan) }}" enctype="multipart/form-data"
            method="post">
            {{ csrf_field() }}
            @method('PUT')
            <div class="card-body">
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="tgl_penerimaan">Tanggal Penerimaan</label>
                    <div class="col-sm-4">
                        <input autofocus
                            class="form-control @error('tgl_penerimaan') is-invalid @enderror"
                            name="tgl_penerimaan" required type="date"
                            value="{{ old('tgl_penerimaan', $penerimaan->tgl_penerimaan) }}" readonly>
                    </div>
                    <label class="col-sm-2 col-form-label" for="kode_penerimaan">Kode Penerimaan</label>
                    <div class="col-sm-4">
                        <input autofocus
                            class="form-control @error('kode_penerimaan') is-invalid @enderror"
                            name="kode_penerimaan" required type="text"
                            value="{{ old('kode_penerimaan',$penerimaan->kode_penerimaan) }}" readonly>
                    </div>
                </div>
                        
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="suplier">Suplier</label>
                    <div class="col-sm-4">
                    <input autofocus
                    class="form-control @error('suplier') is-invalid @enderror"
                    name="suplier" required type="text"
                    id="suplier" value="{{ old('suplier',$penerimaan->suplier) }}" readonly>
                    </div>
                    <label class="col-sm-2 col-form-label" for="kode_po">Kode PO</label>
                    <div class="col-sm-4">
                    <input autofocus
                            class="form-control @error('kode_po') is-invalid @enderror"
                            name="kode_po" required type="text"
                            value="{{ old('kode_po',$penerimaan->kode_po) }}" readonly>
                    </div>
                </div>
                        
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="no_faktur">No Faktur</label>
                    <div class="col-sm-4">
                        <input autofocus
                            class="form-control @error('no_faktur') is-invalid @enderror"
                            name="no_faktur" required type="text"
                            value="{{ old('no_faktur',$penerimaan->no_faktur) }}" readonly>
                    </div>
                    <label class="col-sm-2 col-form-label" for="tgl_faktur">Tanggal Faktur</label>
                    <div class="col-sm-4">
                        <input autofocus
                            class="form-control @error('tgl_faktur') is-invalid @enderror"
                            name="tgl_faktur" required type="date"
                            value="{{ old('tgl_faktur',$penerimaan->tgl_faktur) }}" readonly>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="pic_penerima">PIC Penerimaan</label>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" name="pic_penerima" value="{{ Auth::user()->name }}" readonly>
                    </div>
                    <label class="col-sm-2 col-form-label" for="nominal">Nominal</label>
                    <div class="col-sm-4">
                        <input autofocus
                            class="form-control @error('nominal') is-invalid @enderror"
                            name="nominal" required type="text"
                            value="{{ old('nominal',$penerimaan->nominal) }}">
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="tipe_penerimaan">Tipe Penerimaan</label>
                    <div class="col-sm-4">
                        <select class="form-select" name="tipe_penerimaan" id="tipe_penerimaan">
                            <option value="">-- Pilih Tipe Penerimaan --</option>
                            <option value='Purchase Order' {{ old('tipe_penerimaan', $penerimaan->tipe_penerimaan) == 'Purchase Order' ? 'selected' : '' }}>Purchase Order</option>
                            <option value='Transfer Masuk' {{ old('tipe_penerimaan', $penerimaan->tipe_penerimaan) == 'Transfer Masuk' ? 'selected' : '' }}>Transfer Masuk</option> 
                            </select>
                    </div>
                    <label class="col-sm-2 col-form-label" for="tipe_pembayaran">Tipe Pembayaran</label>
                    <div class="col-sm-4">
                        <select class="form-select" name="tipe_pembayaran" id="tipe_pembayaran">
                            <option value="">-- Pilih Tipe Pembayaran --</option>
                            <option value='Cash' {{ old('tipe_pembayaran', $penerimaan->tipe_pembayaran) == 'Cash' ? 'selected' : '' }}>Cash</option>
                            <option value='Non Cash' {{ old('tipe_pembayaran', $penerimaan->tipe_pembayaran) == 'Non Cash' ? 'selected' : '' }}>Non Cash</option> 
                        </select>
                    </div>                        
                </div> <!--end::Body--> <!--begin::Footer-->
                <div class="card-footer">
                <form action="{{ route('penerimaan.update', $penerimaan->kode_penerimaan) }}" method="POST">
                @csrf
                @method('PUT')
                    <button type="submit" class="btn btn-warning">Save Changes</button>
                </form>
                </div>
                <!-- <div class="card-header">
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
                </div> -->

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
                        @foreach ($penerimaanDetails as $detail)
                            <tr>
                                <td><input type="text" class="form-control" name="kode_barang[]" value="{{ old('kode_barang', $detail->kode_barang) }}" style="width: 100px;" readonly></td>
                                <td><input type="text" class="form-control" name="nama_barang[]" value="{{ old('nama_barang', $detail->nama_barang) }}" style="width: 100px;" readonly></td>
                                <td><input type="text" class="form-control" name="satuan[]" value="{{ old('satuan', $detail->satuan) }}" readonly></td>
                                <td><input type="date" class="form-control" name="exp_date[]" value="{{ old('exp_date', $detail->exp_date) }}"></td>
                                <td><input type="text" class="form-control" name="kode_penerimaan[]" value="{{ old('kode_penerimaan', $detail->kode_penerimaan) }}" readonly></td>
                                <td><input type="number" class="form-control" name="qty_po[]" value="{{ old('qty_po',$detail->qty_po) }}" style="width: 80px;"></td>
                                <td><input type="number" class="form-control" name="belum_terima[]" value="{{ old('belum_terima', $detail->belum_terima) }}" style="width: 80px;"></td>
                                <td><input type="number" class="form-control" name="jumlah_terima[]" value="{{ old('jumlah_terima', $detail->jumlah_terima) }}" style="width: 80px;"></td>
                                <td><input type="text" class="form-control" name="harga_beli[]" value="{{ number_format ($detail->harga_beli, 0, ',', '.') }}" style="width: 100px;" readonly></td>
                                <td><input type="number" class="form-control" name="diskon[]" value="{{ old('diskon', $detail->diskon) }}" readonly></td>
                                <td><input type="text" class="form-control" name="diskon_rp[]" value="{{ number_format ($detail->diskon_rp, 0, ',', '.') }}" style="width: 100px;" readonly></td>
                                <td><input type="text" class="form-control" name="subtotal[]" value="{{ number_format ($detail->subtotal, 0, ',', '.') }}" style="width: 100px;" readonly></td>
                                <td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>                            
                </div>
            </div>    
        </form> <!--end::Form-->
    </section> 
</main> 
@endsection
<script>
document.addEventListener('DOMContentLoaded', function () {
    const kodePoSelect = document.getElementById('kode_po');
    const penerimaanDetail = document.getElementById('penerimaan_detail');
    const nominalInput = document.querySelector('[name="nominal"]');
    const subtotalInputs = document.querySelectorAll('input[name="subtotal[]"]');
    const hargaBeliInputs = document.querySelectorAll('input[name="harga_beli[]"]');
    const diskonRpInputs = document.querySelectorAll('input[name="diskon_rp[]"]');

    // Fungsi untuk memformat angka dengan pemisah ribuan
    function formatNumber(number) {
        return new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(number);
    }

    // Fungsi untuk memformat input dan menghilangkan karakter selain angka
    function formatInputValue(input) {
        let value = input.value.replace(/[^\d,-]/g, ''); // Hapus karakter non-digit
        input.value = formatNumber(parseFloat(value) || 0);  // Format dengan pemisah ribuan
    }

    // Format nilai nominal
    nominalInput.addEventListener('input', function () {
        formatInputValue(this);
    });

    // // Format harga beli, diskon, dan subtotal saat input berubah
    // hargaBeliInputs.forEach(input => {
    //     input.addEventListener('input', function () {
    //         formatInputValue(this);
    //     });
    // });

    // diskonRpInputs.forEach(input => {
    //     input.addEventListener('input', function () {
    //         formatInputValue(this);
    //     });
    // });

    // subtotalInputs.forEach(input => {
    //     input.addEventListener('input', function () {
    //         formatInputValue(this);
    //     });
    // });

    // Hitung total nominal saat subtotal berubah
    function calculateTotalNominal() {
        let totalNominal = 0;
        subtotalInputs.forEach(input => {
            totalNominal += parseFloat(input.value.replace(/[^\d,-]/g, '')) || 0;
        });
        nominalInput.value = formatNumber(totalNominal);
    }

    // Event listener untuk memperbarui total nominal ketika subtotal berubah
    penerimaanDetail.addEventListener('input', function (event) {
        if (event.target.name === 'subtotal[]') {
            calculateTotalNominal();
        }
    });

    // Format total nominal pada halaman load
    calculateTotalNominal();
});

</script>