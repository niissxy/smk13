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
                                    value="{{ old('tgl_penerimaan.0', '') }}">
                            </div>
                            <label class="col-sm-2 col-form-label" for="kode_penerimaan">Kode Penerimaan</label>
                            <div class="col-sm-4">
                                <input autofocus
                                    class="form-control @error('kode_penerimaan') is-invalid @enderror"
                                    name="kode_penerimaan" required type="text"
                                    value="{{ old('kode_penerimaan.0', '') }}">

                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="suplier">Suplier</label>
                            <div class="col-sm-4">
                                <select class="form-select" name="suplier" id="suplier">
                                    <option value="">-- Pilih Suplier --</option>
                                    <option value="suplier1">Suplier 1</option>
                                    <option value="suplier2">Suplier 2</option>
                                    <option value="suplier3">Suplier 3</option>
                                </select>
                            </div>
                            <label class="col-sm-2 col-form-label" for="kode_po">Kode PO</label>
                            <div class="col-sm-4">
                            <select class="form-control" id="kode_po" name="kode_po" required>
                                <option value="">Pilih Kode PO</option>
                                @foreach ($poDetails as $item), ($po as $item)
                                <option value="{{ $item->kode_po }}" data-jumlah-po="{{ $item->jumlah_po }}">
                                 {{ $item->kode_po }} - {{ $item->kode_barang }}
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
                                    value="{{ old('tgl_faktur.0', '') }}">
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
                                                   
                                    </div> <!--end::Body--> <!--begin::Footer-->
                                    <div class="card-footer"> 
                                    @csrf
                                    <form action="{{ route('penerimaan.index') }}" method="POST"><button type="submit" class="btn btn-warning">Save</button></form> <a href="{{ route('penerimaan.index') }}"><button type="button" class="btn float-end">Cancel</button></a> 
                                    </form>
                                    </div>
                                     <!--end::Footer-->
                                        <div class="card-header">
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
                                    <tr>
                                      <td> 
                                            <select class="form-select kode_barang" name="kode_barang[]" id="kode_barang" value="{{ old('kode_barang.0', '') }}" style="width: 100px;">
                                                <option value="">Pilih Kode Barang</option>
                                            </select>
                                        </td>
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
                        </div>
                       
                                </form> <!--end::Form-->
                            </div> <!--end::Horizontal Form-->
      </section> 
</main> 
@endsection

<script>
 document.addEventListener('DOMContentLoaded', function () {
    const suplierSelect = document.getElementById('suplier');
    const penerimaanDetail = document.getElementById('penerimaan_detail');
    const addRowBtn = document.getElementById('addRow');
    const nominalInput = document.querySelector('input[name="nominal"]');
    const kodePenerimaanInput = document.querySelector('input[name="kode_penerimaan"]');
    const kodePoSelects = document.querySelectorAll('.kode_po');

    const poDetails = @json($poDetails);

    const suplierData = {
        suplier1: @json($suplier1Items),
        suplier2: @json($suplier2Items),
        suplier3: @json($suplier3Items),
    };

    // Fungsi untuk memperbarui opsi kode barang
    function updateKodeBarang(selectElement) {
        const selectedSuplier = suplierSelect.value;
        selectElement.innerHTML = '<option value="">-- Pilih Kode Barang --</option>'; // Reset options

        if (suplierData[selectedSuplier]) {
            suplierData[selectedSuplier].forEach(item => {
                const option = document.createElement('option');
                option.value = item.kode_barang;
                option.textContent = `${item.kode_barang} - ${item.nama_barang}`;
                selectElement.appendChild(option);
            });
        }
    }

    function updateKodePenerimaan(row) {
        const kodePenerimaanValue = kodePenerimaanInput.value;
        const kodePenerimaanInputRow = row.querySelector('input[name="kode_penerimaan[]"]');
        kodePenerimaanInputRow.value = kodePenerimaanValue;
    }

    // Fungsi untuk menghitung diskon dan subtotal
    function calculateValues(row) {
        const hargaInput = row.querySelector('input[name="harga_beli[]"]');
        const diskonInput = row.querySelector('input[name="diskon[]"]');
        const diskonRpInput = row.querySelector('input[name="diskon_rp[]"]');
        const jumlahTerimaInput = row.querySelector('input[name="jumlah_terima[]"]');
        const subtotalInput = row.querySelector('input[name="subtotal[]"]');

        const hargaBeli = parseFloat(hargaInput.value) || 0;
        const diskonPersen = parseFloat(diskonInput.value) || 0;
        const jumlahTerima = parseFloat(jumlahTerimaInput.value) || 0;

        // Hitung diskon dalam Rp
        const diskonRp = (hargaBeli * (diskonPersen / 100)).toFixed(2);
        diskonRpInput.value = diskonRp;

        // Hitung subtotal
        const subtotal = (jumlahTerima * (hargaBeli - diskonRp)).toFixed(2);
        subtotalInput.value = subtotal;

        // Update total nominal
        updateTotalNominal();
    }

    // Fungsi untuk menghitung total nominal
    function updateTotalNominal() {
        let totalNominal = 0;
        const subtotalInputs = document.querySelectorAll('input[name="subtotal[]"]');

        subtotalInputs.forEach(input => {
            totalNominal += parseFloat(input.value) || 0;
        });

        nominalInput.value = totalNominal.toFixed(2); // Set nilai nominal
        console.log("Total Nominal Updated: ", nominalInput.value); // Debugging
    }

    // Fungsi untuk mengisi nama barang, satuan, harga, dan diskon berdasarkan kode barang
    function updateRowData(selectElement) {
        const selectedKode = selectElement.value;
        const selectedSuplier = suplierSelect.value;
        const row = selectElement.closest('tr');
        const namaBarangInput = row.querySelector('input[name="nama_barang[]"]');
        const satuanInput = row.querySelector('input[name="satuan[]"]');
        const hargaInput = row.querySelector('input[name="harga_beli[]"]');
        const diskonInput = row.querySelector('input[name="diskon[]"]');

        if (suplierData[selectedSuplier]) {
            const suplier = suplierData[selectedSuplier].find(item => item.kode_barang === selectedKode);
            if (suplier) {
                namaBarangInput.value = suplier.nama_barang;
                satuanInput.value = suplier.satuan; // Ambil satuan dari data barang
                hargaInput.value = suplier.harga_beli; // Ambil harga dari data suplier
                diskonInput.value = suplier.diskon; // Ambil diskon dari data suplier

                // Hitung nilai awal
                calculateValues(row);

                updateKodePenerimaan(row);
            } else {
                namaBarangInput.value = '';
                satuanInput.value = '';
                hargaInput.value = '';  
                diskonInput.value = '';
                row.querySelector('input[name="diskon_rp[]"]').value = '';
                row.querySelector('input[name="subtotal[]"]').value = '';
            }
        }
    }

    kodePenerimaanInput.addEventListener('input', function () {
        const allRows = penerimaanDetail.querySelectorAll('tr');
        allRows.forEach(row => {
            updateKodePenerimaan(row);
        });
    });

    // Event listener untuk dropdown suplier
    suplierSelect.addEventListener('change', function () {
        const allKodeBarangDropdowns = penerimaanDetail.querySelectorAll('.kode_barang');
        allKodeBarangDropdowns.forEach(dropdown => {
            updateKodeBarang(dropdown);
            // Reset nama, satuan, harga, dan diskon saat suplier berubah
            const row = dropdown.closest('tr');
            row.querySelector('input[name="nama_barang[]"]').value = '';
            row.querySelector('input[name="satuan[]"]').value = '';
            row.querySelector('input[name="harga_beli[]"]').value = '';
            row.querySelector('input[name="diskon[]"]').value = '';
            row.querySelector('input[name="diskon_rp[]"]').value = '';
            row.querySelector('input[name="subtotal[]"]').value = '';
        });
    });

    // Tambah baris baru
    addRowBtn.addEventListener('click', function () {
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td>
                <select class="form-select kode_barang" name="kode_barang[]">
                    <option value="">-- Pilih Kode Barang --</option>
                </select>
            </td>
            <td><input type="text" class="form-control" name="nama_barang[]" readonly></td>
            <td><input type="text" class="form-control" name="satuan[]" readonly></td>
            <td><input type="date" class="form-control" name="exp_date[]"></td>
            <td><input type="text" class="form-control" name="kode_penerimaan[]"></td>
            <td><input type="number" class="form-control" name="jumlah_po[]" value="0" style="width: 80px;"></td>
            <td><input type="number" class="form-control" name="belum_terima[]" style="width: 80px;"></td>
            <td><input type="number" class="form-control" name="jumlah_terima[]" style="width: 80px;"></td>
            <td><input type="number" class="form-control" name="harga_beli[]" readonly></td>
            <td><input type="number" class="form-control" name="diskon[]" readonly></td>
            <td><input type="number" class="form-control" name="diskon_rp[]" readonly></td>
            <td><input type="number" class="form-control" name="subtotal[]" readonly></td>
            <td>
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteRow(this)">
                    <span class="bi bi-x-circle" style="font-size: 16px"></span>
                </button>
            </td>`;
        penerimaanDetail.appendChild(newRow);

        // Tambahkan event listener untuk dropdown baru
        const newKodeBarangDropdown = newRow.querySelector('.kode_barang');
        updateKodeBarang(newKodeBarangDropdown);

        // Tambahkan event listener untuk mengisi nama barang, satuan, harga, dan diskon
        newKodeBarangDropdown.addEventListener('change', function () {
            updateRowData(newKodeBarangDropdown);
        });

        // Tambahkan event listener untuk menghitung subtotal saat jumlah terima diubah
        const jumlahTerimaInput = newRow.querySelector('input[name="jumlah_terima[]"]');
        jumlahTerimaInput.addEventListener('input', function () {
            calculateValues(newRow);
        });
    });

    // Tambahkan event listener untuk semua dropdown kode barang saat ini
    penerimaanDetail.addEventListener('change', function (event) {
        if (event.target.classList.contains('kode_barang')) {
            updateRowData(event.target);
        }
    });

    // Tambahkan event listener untuk menghitung subtotal saat jumlah terima diubah
    penerimaanDetail.addEventListener('input', function (event) {
        if (event.target.name === 'jumlah_terima[]') {
            const row = event.target.closest('tr');
            calculateValues(row);
        }
    });
});

 // Fungsi untuk update jumlah_po berdasarkan kode_po yang dipilih
 function updateJumlahPo(selectElement) {
        const kodePo = selectElement.value; // Mendapatkan nilai kode_po yang dipilih
        const row = selectElement.closest('tr'); // Mendapatkan baris yang terkait

        // Cari jumlah_po berdasarkan kode_po
        const poDetail = poDetails.find(po => po.kode_po === kodePo);
        
        // Jika ditemukan, update jumlah_po
        if (poDetail) {
            const jumlahPoInput = row.querySelector('input[name="jumlah_po[]"]');
            jumlahPoInput.value = poDetail.jumlah_po; // Set jumlah_po ke input
        }
    }

    // Event listener untuk setiap perubahan kode_po
    kodePoSelects.forEach(selectElement => {
        selectElement.addEventListener('change', function () {
            updateJumlahPo(selectElement); // Update jumlah_po saat kode_po dipilih
        });
    });

    // Tambahkan event listener untuk dropdown kode_po baru
    const newKodePoSelect = newRow.querySelector('.kode_po');
        newKodePoSelect.addEventListener('change', function () {
            updateJumlahPo(newKodePoSelect); // Update jumlah_po saat kode_po dipilih
        });

// Fungsi untuk menghapus baris
function deleteRow(button) {
    const row = button.closest('tr');
    row.remove();

    // Memperbarui total nominal setelah baris dihapus
    updateTotalNominal();
    console.log("Row deleted, updating total nominal.");
}
</script>
