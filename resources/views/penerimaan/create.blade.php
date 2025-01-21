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
                                    <label class="col-sm-2 col-form-label" for="suplier">Suplier</label>
                                    <div class="col-sm-10">
                                    <select class="form-control" id="suplier" name="suplier">
                                                                <option value=''>Pilih Suplier</option>
                                                                <option value='suplier1'>Suplier 1</option>
                                                                <option value='suplier2'>Suplier 2</option>
                                                                <option value='suplier3'>Suplier 3</option>   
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
                                                            {{ Auth::user()->name }}
                                                            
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

                                                    <!-- <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="name">Username</label>
                                                        <div class="col-sm-10">
                                                            {{ Auth::user()->name }}
                                                            
                                                        </div>
                                                    </div> -->
                                                   
                                    </div> <!--end::Body--> <!--begin::Footer-->
                                    <div class="card-footer"> <button type="submit" class="btn btn-warning">Save</button> <button type="submit" class="btn float-end">Cancel</button> </div> <!--end::Footer-->
                                </form> <!--end::Form-->
                            </div> <!--end::Horizontal Form-->
                        </div>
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
                                        <th>Diskon</th>
                                        <th>Diskon (Rp)</th>
                                        <th>Subtotal</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="penerimaan_detail">
                                    <tr>
                                    <td> 
                                            <select class="form-select kode_barang" name="kode_barang[]" id="kode_barang">
                                                <option value="">Pilih Kode Barang</option>
                                            </select>
                                        </td>
                                        <td><input type="text" class="form-control" name="nama_barang[]"></td>
                                        <td><input type="text" class="form-control" name="satuan[]"></td>
                                        <td><input type="date" class="form-control" name="exp_date[]"></td>
                                        <td><input type="text" class="form-control" name="kode_penerimaan[]"></td>
                                        <td><input type="number" class="form-control" name="jumlah_po[]"></td>
                                        <td><input type="number" class="form-control" name="belum_terima[]"></td>
                                        <td><input type="number" class="form-control" name="jumlah_terima[]"></td>
                                        <td><input type="double" class="form-control" name="harga[]"></td>
                                        <td><input type="number" class="form-control" name="diskon[]"></td>
                                        <td><input type="number" class="form-control" name="diskon_rp[]"></td>
                                        <td><input type="number" class="form-control" name="subtotal[]"></td>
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
      </section> 
</main> 
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const suplierSelect = document.getElementById('suplier');
        const penerimaanDetail = document.getElementById('penerimaan_detail');
        const addRowBtn = document.getElementById('addRow');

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

        // Fungsi untuk mengisi nama barang berdasarkan kode barang
        function updateNamaBarang(selectElement) {
            const selectedKode = selectElement.value;
            const selectedSuplier = suplierSelect.value;
            const namaBarangInput = selectElement.closest('tr').querySelector('input[name="nama_barang[]"]');
            const satuanInput = selectElement.closest('tr').querySelector('input[name="satuan[]"]');
            const diskonInput = selectElement.closest('tr').querySelector('input[name="diskon[]"]');

            if (suplierData[selectedSuplier]) {
                const barang = suplierData[selectedSuplier].find(item => item.kode_barang === selectedKode);
                namaBarangInput.value = barang ? barang.nama_barang : ''; // Isi nama barang atau kosongkan
                satuanInput.value = barang ? barang.satuan : '';
                diskonInput.value = barang ? barang.diskon : ''; 
            }
        }

        // Event listener untuk dropdown suplier
        suplierSelect.addEventListener('change', function () {
            const allKodeBarangDropdowns = penerimaanDetail.querySelectorAll('.kode_barang');
            allKodeBarangDropdowns.forEach(dropdown => {
                updateKodeBarang(dropdown);
                // Reset nama dan satuan saat suplier berubah
                dropdown.closest('tr').querySelector('input[name="nama_barang[]"]').value = '';
                dropdown.closest('tr').querySelector('input[name="satuan[]"]').value = '';
                dropdown.closest('tr').querySelector('input[name="diskon[]"]').value = '';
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
                <td><input type="text" class="form-control" name="nama_barang[]"></td>
                <td><input type="text" class="form-control" name="satuan[]"></td>
                <td><input type="date" class="form-control" name="exp_date[]"></td>
                <td><input type="text" class="form-control" name="kode_penerimaan[]"></td>
                <td><input type="number" class="form-control" name="jumlah_po[]"></td>
                <td><input type="number" class="form-control" name="belum_terima[]"></td>
                <td><input type="number" class="form-control" name="jumlah_terima[]"></td>
                <td><input type="double" class="form-control" name="harga[]"></td>
                <td><input type="number" class="form-control" name="diskon[]"></td>
                <td><input type="number" class="form-control" name="diskon_rp[]"></td>
                <td><input type="number" class="form-control" name="subtotal[]"></td>
                <td>
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteRow(this)">
                        <span class="bi bi-x-circle" style="font-size: 16px"></span>
                    </button>
                </td>`;
            penerimaanDetail.appendChild(newRow);

            // Tambahkan event listener untuk dropdown baru
            const newKodeBarangDropdown = newRow.querySelector('.kode_barang');
            updateKodeBarang(newKodeBarangDropdown);

            // Tambahkan event listener untuk mengisi nama barang
            newKodeBarangDropdown.addEventListener('change', function () {
                updateNamaBarang(newKodeBarangDropdown);
            });
        });

        // Tambahkan event listener untuk semua dropdown kode barang saat ini
        penerimaanDetail.addEventListener('change', function (event) {
            if (event.target.classList.contains('kode_barang')) {
                updateNamaBarang(event.target);
            }
        });
    });

    // Fungsi untuk menghapus baris
    function deleteRow(button) {
        const row = button.closest('tr');
        row.remove();
    }


        // Fungsi untuk menghitung diskon dan subtotal
        function calculateValues(row) {
            const jumlahTerima = row.querySelector('input[name="jumlah_terima[]"]');
            const harga = row.querySelector('input[name="harga[]"]');
            const diskon = row.querySelector('input[name="diskon[]"]');
            const diskonRp = row.querySelector('input[name="diskon_rp[]"]');
            const subtotal = row.querySelector('input[name="subtotal[]"]');

            const jumlahTerimaValue = parseFloat(jumlahTerima.value) || 0;
            const hargaValue = parseFloat(harga.value) || 0;
            const diskonValue = parseFloat(diskon.value) || 0;

            // Hitung diskon dalam bentuk Rp
            const diskonRpValue = (diskonValue / 100) * hargaValue;
            diskonRp.value = diskonRpValue.toFixed(2);

            // Hitung subtotal
            const subtotalValue = (hargaValue - diskonRpValue) * jumlahTerimaValue;
            subtotal.value = subtotalValue.toFixed(2);
        }

        // Tambahkan event listener untuk setiap input yang relevan
        penerimaanDetail.addEventListener('input', function (event) {
            const row = event.target.closest('tr');
            if (row) {
                calculateValues(row);
            }
        });
</script>
