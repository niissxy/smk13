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


                                <form action="{{ url('./penerimaan') }}" enctype="multipart/form-data"
                                method="post">
                                {{ csrf_field() }}
                                        <div class="card-body">
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="tgl_penerimaan">Tanggal Penerimaan</label>
                            <div class="col-sm-4">
                                <input autofocus
                                    class="form-control @error('tgl_penerimaan') is-invalid @enderror"
                                    name="tgl_penerimaan" required type="date"
                                    value="{{ old('tgl_penerimaan.0', date('Y-m-d')) }}">
                            </div>
                            <label class="col-sm-2 col-form-label" for="kode_penerimaan">Kode Penerimaan</label>
                            <div class="col-sm-4">
                                <input autofocus
                                    class="form-control @error('kode_penerimaan') is-invalid @enderror"
                                    name="kode_penerimaan" required type="text"
                                    value="{{ $newKode }}">

                            </div>
                        </div>
                        
                        <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="suplier">Suplier</label>
    <div class="col-sm-4">
        <input autofocus
            class="form-control @error('suplier') is-invalid @enderror"
            name="suplier" required type="text"
            id="suplier" readonly>
    </div>
                            <label class="col-sm-2 col-form-label" for="kode_po">Kode PO</label>
                            <div class="col-sm-4">
                            <select class="form-control" id="kode_po" name="kode_po" required>
                            <option value="">Pilih Kode PO</option>
                            @php
                                $uniquePo = collect($po)->unique('kode_po');
                            @endphp
                                @foreach ($po as $item)
                            <option value="{{ $item->kode_po }}" data-suplier="{{ $item->suplier }}" data-ongkir="{{ $item->ongkir ?? 0 }}" >
                                {{ $item->kode_po }} 
                            </option>
                            @endforeach
                            </select>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="no_faktur">No Faktur</label>
                            <div class="col-sm-4">
                                <input autofocus
                                    class="form-control @error('no_faktur') is-invalid @enderror"
                                    name="no_faktur" required type="text"
                                    value="{{ old('no_faktur.0', '') }}">
                            </div>
                            <label class="col-sm-2 col-form-label" for="tgl_faktur">Tanggal Faktur</label>
                            <div class="col-sm-4">
                                <input autofocus
                                    class="form-control @error('tgl_faktur') is-invalid @enderror"
                                    name="tgl_faktur" required type="date"
                                    value="{{ old('tgl_faktur.0', date('Y-m-d')) }}">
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
                                    value="{{ old('nominal.0', '') }}" readonly>
                            </div>
                            </div>
                            <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="tipe_penerimaan">Tipe Penerimaan</label>
                            <div class="col-sm-4">
                            <select class="form-select" name="tipe_penerimaan" id="tipe_penerimaan">
                                    <option value="">-- Pilih Tipe Penerimaan --</option>
                                    <option value="Purchase Order">Purchase Order</option>
                                    <option value="Transfer Masuk">Transfer Masuk</option>
                                </select>
                            </div>
                            <label class="col-sm-2 col-form-label" for="tipe_pembayaran">Tipe Pembayaran</label>
                            <div class="col-sm-4">
                                <select class="form-select" name="tipe_pembayaran" id="tipe_pembayaran">
                                    <option value="">-- Pilih Tipe Pembayaran --</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Non Cash">Non Cash</option>
                                </select>
                            </div>
                            </div>
                            <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="gudang">Gudang Penerima</label>
                            <div class="col-sm-4">
                            <select class="form-select" name="gudang" id="gudang">
                                    <option value="">-- Pilih Gudang Penerima --</option>
                                    <option value="gudang1">Gudang 1</option>
                                    <option value="gudang2">Gudang 2</option>
                                    <option value="gudang3">Gudang 3</option>
                                    <option value="gudang_utama">Gudang Utama</option>
                                </select>
                            </div>
                            <label class="col-sm-2 col-form-label" for="ongkir">Ongkir</label>
                            <div class="col-sm-4">
                                <input autofocus
                                    class="form-control @error('ongkir') is-invalid @enderror"
                                    name="ongkir" id="ongkir" required type="text"
                                    value="{{ old('ongkir.0', '') }}" readonly>
                            </div>
                            </div>
                                                   
                                    </div> <!--end::Body--> <!--begin::Footer-->
                                    
                                     <!--end::Footer-->
                                        <!-- <div class="card-header">
                            <table width="100%" border="0" cellpading="0" cellspacing="0">
                                <tr>
                                    <td>
                                        <div align="">
                                            <button type="button" class="btn btn-outline-warning btn-sm add_item_btn" id="addRow">
                                                <span class="bi bi-plus-circle" style="font-size: 16px"> Add More Row</span>
                                            </button>
                                        </form>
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
                                    <tr>
                                      <!-- <td> 
                                    <select class="form-select kode_barang" name="kode_barang[]" id="kode_barang" style="width: 100px;">
                                        <option value="">Pilih Kode Barang</option>
                                        @foreach ($poDetails as $po)
                                        <option value="{{ $po->kode_barang }}">{{ $po->kode_barang }}</option>
                                        @endforeach
                                    </select> -->

                                        </td>
                                        <td><input type="text" class="form-control" name="kode_barang[]" value="{{ old('kode_barang.0', '') }}" style="width: 100px;" readonly></td>
                                        <td><input type="text" class="form-control" name="nama_barang[]" value="{{ old('nama_barang.0', '') }}" style="width: 100px;" readonly></td>
                                        <td><input type="text" class="form-control" name="satuan[]" value="{{ old('satuan.0', '') }}" readonly></td>
                                        <td><input type="date" class="form-control" name="exp_date[]" value="{{ old('exp_date.0', '') }}"></td>
                                        <td><input type="text" class="form-control" name="kode_penerimaan[]" value="{{ old('kode_penerimaan.0', '') }}" readonly></td>
                                        <td><input type="number" class="form-control" name="jumlah_po[]" value="{{ $jumlahPo ?? 0 }}" style="width: 80px;"></td>
                                        <td><input type="number" class="form-control" name="belum_terima[]" value="{{ old('belum_terima.0', '') }}" style="width: 80px;"></td>
                                        <td><input type="number" class="form-control" name="jumlah_terima[]" value="{{ old('jumlah_terima.0', '') }}" style="width: 80px;"></td>
                                        <td><input type="number" class="form-control" name="harga_beli[]" value="{{ old('harga_beli.0', '') }}" style="width: 100px;" readonly></td>
                                        <td><input type="number" class="form-control" name="diskon[]" value="{{ old('diskon.0', '') }}" readonly></td>
                                        <td><input type="number" class="form-control" name="diskon_rp[]" value="{{ old('diskon_rp.0', '') }}" style="width: 100px;" readonly></td>
                                        <td><input type="number" class="form-control" name="subtotal[]" value="{{ old('subtotal.0', '') }}" style="width: 100px;" readonly></td>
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
                        <div class="card-footer"> 
                            @csrf
                            <form action="{{ route('penerimaan.index') }}" method="POST"><button type="submit" class="btn btn-warning">Save</button></form> <a href="{{ route('penerimaan.index') }}"><button type="button" class="btn float-end">Cancel</button></a> 
                            </form>
                        </div>
                        </div>
                       
                                </form> <!--end::Form-->
                            </div> <!--end::Horizontal Form-->
      </section> 
</main> 
@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {
    const kodePoSelect = document.getElementById('kode_po');
    const penerimaanDetail = document.getElementById('penerimaan_detail');
    const nominalInput = document.querySelector('input[name="nominal"]');
    const subtotalInput = document.querySelector('input[name="subtotal"]');
    const hargaBeliInput = document.querySelector('input[name="harga_beli[]"]');
    const diskonRpInput = document.querySelector('input[name="diskon_rp[]"]');
    const suplierInput = document.getElementById('suplier');
    const ongkirInput = document.getElementById('ongkir');
    const kodePenerimaanInput = document.querySelector('input[name="kode_penerimaan"]');


    kodePoSelect.addEventListener('change', function () {
        const selectedKodePo = this.value;
        penerimaanDetail.innerHTML = '';
        const selectedOption = this.options[this.selectedIndex];
        const suplier = selectedOption.getAttribute('data-suplier');
        const ongkir = selectedOption.getAttribute('data-ongkir');
        const poDetails = @json($poDetails);

        poDetails.forEach(po => {
            if (po.kode_po === selectedKodePo) {
                const newRow = document.createElement('tr');
                newRow.innerHTML = `
                    <td><input type="text" class="form-control" name="kode_barang[]" value="${po.kode_barang}" required readonly></td>
                    <td><input type="text" class="form-control" name="nama_barang[]" value="${po.nama_barang}" required readonly></td>
                    <td><input type="text" class="form-control" name="satuan[]" value="${po.satuan}" required readonly></td>
                    <td><input type="date" class="form-control" name="exp_date[]"></td>
                    <td><input type="text" class="form-control" name="kode_penerimaan[]" value="${kodePenerimaanInput.value}" readonly></td>
                    <td><input type="number" class="form-control" name="qty_po[]" value="${po.qty_po}" readonly></td>
                    <td><input type="number" class="form-control" name="belum_terima[]" value="0"></td>
                    <td><input type="number" class="form-control" name="jumlah_terima[]" value="0"></td>
                    <td><input type="text" class="form-control" name="harga_beli[]" value="${formatRupiah(po.harga_beli)}" readonly></td>
                    <td><input type="number" class="form-control" name="diskon[]" value="${po.diskon}" readonly></td>
                    <td><input type="text" class="form-control" name="diskon_rp[]" value="${formatRupiah(po.diskon_rp)}" readonly></td>
                    <td><input type="text" class="form-control" name="subtotal[]" value="${formatRupiah(0)}" readonly></td>
                    <td>
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteRow(this)">
                            <span class="bi bi-x-circle" style="font-size: 16px"></span>
                        </button>
                    </td>
                `;
                penerimaanDetail.appendChild(newRow);
            }
        });

        calculateTotalNominal();
    });

    kodePoSelect.addEventListener('change', function () {
    const selectedOption = this.options[this.selectedIndex]; // Ambil option yang dipilih
    if (!selectedOption) return;

    const suplier = selectedOption.getAttribute('data-suplier') || '';
    const ongkir = selectedOption.getAttribute('data-ongkir') || '0';

    console.log('Ongkir dari data-ongkir:', ongkir); // Debug

    suplierInput.value = suplier;
    ongkirInput.value = formatRupiah(parseFloat(ongkir)); // Tampilkan ongkir yang benar
});


    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(angka);
    }

    
  // Fungsi untuk menghitung subtotal dan total nominal
  function calculateSubtotal(row) {
        const jumlahTerima = row.querySelector('input[name="jumlah_terima[]"]');
        const hargaBeli = row.querySelector('input[name="harga_beli[]"]');
        const diskonRp = row.querySelector('input[name="diskon_rp[]"]');
        const subtotal = row.querySelector('input[name="subtotal[]"]');

        const jumlah = parseFloat(jumlahTerima.value) || 0;
        const harga = parseFloat(hargaBeli.value.replace(/\./g, '').replace('Rp', '').trim()) || 0;
        const diskon = parseFloat(diskonRp.value.replace(/\./g, '').replace('Rp', '').trim()) || 0;

        // Hitung subtotal: (jumlah_terima * harga_beli) - diskon_rp
        const hasilSubtotal = (jumlah * harga) - diskon;
        subtotal.value = formatRupiah(hasilSubtotal > 0 ? hasilSubtotal : 0); // Tidak boleh negatif

        // Update total nominal
        calculateTotalNominal();
    }

    function calculateTotalNominal() {
    let total = 0;
    document.querySelectorAll('input[name="subtotal[]"]').forEach(subtotal => {
        total += parseFloat(subtotal.value.replace(/[^\d]/g, '')) || 0;
    });

    const ongkir = parseFloat(ongkirInput.value.replace(/[^\d]/g, '')) || 0;
    total += ongkir;

    nominalInput.value = formatRupiah(total);
}

document.addEventListener('input', function (event) {
    if (event.target.matches('input[name="jumlah_terima[]"]')) {
        calculateSubtotal(event.target.closest('tr'));
    }
});
    // Before form submission, strip formatting from numeric fields
    document.querySelector('form').addEventListener('submit', function (event) {
        // Prevent default submission to debug
        event.preventDefault();

        // Strip formatting from nominal
        nominalInput.value = nominalInput.value.replace(/\./g, '').replace('Rp', '').trim();

        // Strip formatting from subtotal inputs
        const subtotalInputs = penerimaanDetail.querySelectorAll('input[name="subtotal[]"]');
        subtotalInputs.forEach(input => {
            input.value = input.value.replace(/\./g, '').replace('Rp', '').trim();
        });

        // Strip formatting from harga_beli inputs
        const hargaBeliInputs = penerimaanDetail.querySelectorAll('input[name="harga_beli[]"]');
        hargaBeliInputs.forEach(input => {
            input.value = input.value.replace(/\./g, '').replace('Rp', '').trim();
        });

        // Strip formatting from diskon_rp inputs
        const diskonRpInputs = penerimaanDetail.querySelectorAll('input[name="diskon_rp[]"]');
        diskonRpInputs.forEach(input => {
            input.value = input.value.replace(/\./g, '').replace('Rp', '').trim();
        });

    });
    calculateTotalNominal();
    updateKodePenerimaan();
});
   
</script>
