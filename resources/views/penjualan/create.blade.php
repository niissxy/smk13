@extends('admin.admin')
@section('title', 'Data Penjualan')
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
                                <li class="breadcrumb-item active" aria-current="page">Tambah Data Penjualan</li>
                            </ol>
                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
</div>
             
    <section  class="section dashboard mx-5">
        <div class="card card-warning card-outline mx-5"> <!--begin::Header-->
            <div class="card-header">
                <td>
                    <div align="right"><a class="btn btn-warning btn-sm" href="{{ url('./penjualan') }}">
                        <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">Back</span></a>
                    </div>
                </td>
                <div class="card-title">Tambah Data Penjualan</div>
            </div> <!--end::Header--> <!--begin::Form-->

                <form action="{{ url('penjualan') }}" enctype="multipart/form-data" method="post"><!--begin::Body-->
                    <!-- <div class="card-body">
                            <div class="row mb-3"> <label for="name" class="col-sm-2 col-form-label">Id Jenis</label>
                                <div class="col-sm-10"> 
                                    <input autofocus
                                        class="form-control @error('kode_penjualan') is-invalid @enderror"
                                        name="kode_penjualan" required type="text"
                                        value="{{ old('kode_penjualan') }}"> </div>
                    </div> -->

                    <div class="col-12">
                        <div class="card recent-sales overflow-auto">
                            <div class="card-body">
                                
                                <form action="{{ url('penjualan') }}" enctype="multipart/form-data" method="post">
                                {{ csrf_field() }}
                                <p>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="kode">Kode</label>
                                    <div class="col-sm-10">
                                        <input autofocus
                                            class="form-control @error('kode') is-invalid @enderror"
                                            name="kode" required type="text"
                                            value="{{ old('kode') }}">
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="tanggal">Tanggal</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('tanggal') is-invalid @enderror"
                                                name="tanggal" required type="date"
                                                value="{{ old('tanggal') }}">
                                        </div>
                                </div> 

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="gudang_asal">Gudang Asal</label>
                                    <div class="col-sm-10">
                                        <select class="form-select" name="gudang_asal" id="gudang_asal">
                                            <option value="">-- Pilih Gudang --</option>
                                            <option value="gudang1">Gudang 1</option>
                                            <option value="gudang2">Gudang 2</option>
                                            <option value="gudang3">Gudang 3</option>
                                        </select>
                                    </div>
                                </div>
                                

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="customer_name">Customer</label>
                                    <div class="col-sm-10">
                                        <select class="form-control" id="customer_name" name="customer_name" required>
                                            <option value="">Pilih Customer</option>
                                            @foreach ($customers as $item)
                                                <option value="{{ $item->customer_name }}">
                                                    {{ $item->customer_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="keterangan">Keterangan</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('keterangan') is-invalid @enderror"
                                                name="keterangan" required type="text"
                                                value="{{ old('keterangan') }}">
                                        </div>
                                </div> 

                            </div> <!--end::Body--> <!--begin::Footer-->
                        <div class="card-footer"> <button type="submit" class="btn btn-warning">Save</button> </div> <!--end::Footer-->
                        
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
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Kode Barang</th>
                                        <th>Nama Barang</th>
                                        <th>Quantity</th>
                                        <th>Keterangan</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="penjualan_detail">
                                    <tr>
                                        <td> 
                                            <select class="form-select kode_barang" name="kode_barang[]" id="kode_barang">
                                                <option value="">-- Pilih Kode Barang --</option>
                                            </select>
                                        </td>
                                        <td><input type="text" class="form-control" name="nama_barang[]" readonly></td>
                                        <td><input type="number" class="form-control" name="quantity[]"></td>
                                        <td><input type="text" class="form-control" name="keterangan[]"></td>
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteRow(this)">
                                                <span class="bi bi-x-circle" style="font-size: 16px"></span>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>                            
                            
                        </div>
                    </div> <!--end::Horizontal Form-->
                </form> <!--end::Form-->       
        </div>
    </section> 
</main> 
@endsection
<script>
    document.addEventListener('DOMContentLoaded', function () {
    const gudangSelect = document.getElementById('gudang_asal');
    const penjualanDetail = document.getElementById('penjualan_detail');
    const addRowBtn = document.getElementById('addRow');

    const gudangData = {
        gudang1: @json($gudang1Items),
        gudang2: @json($gudang2Items),
        gudang3: @json($gudang3Items),
    };

    // Fungsi untuk memperbarui opsi kode barang
    function updateKodeBarang(selectElement) {
        const selectedGudang = gudangSelect.value;
        selectElement.innerHTML = '<option value="">-- Pilih Kode Barang --</option>'; // Reset options

        if (gudangData[selectedGudang]) {
            gudangData[selectedGudang].forEach(item => {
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
        const selectedGudang = gudangSelect.value;
        const namaBarangInput = selectElement.closest('tr').querySelector('input[name="nama_barang[]"]');

        if (gudangData[selectedGudang]) {
            const barang = gudangData[selectedGudang].find(item => item.kode_barang === selectedKode);
            namaBarangInput.value = barang ? barang.nama_barang : ''; // Isi nama barang atau kosongkan
        }
    }

    // Event listener untuk dropdown gudang utama
    gudangSelect.addEventListener('change', function () {
        const allKodeBarangDropdowns = penjualanDetail.querySelectorAll('.kode_barang');
        allKodeBarangDropdowns.forEach(dropdown => {
            updateKodeBarang(dropdown);
            updateNamaBarang(dropdown); // Perbarui nama barang jika gudang berubah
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
            <td><input type="number" class="form-control" name="quantity[]"></td>
            <td><input type="text" class="form-control" name="keterangan[]"></td>
            <td>
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteRow(this)">
                    <span class="bi bi-x-circle" style="font-size: 16px"></span>
                </button>
            </td>`;
        penjualanDetail.appendChild(newRow);

        // Tambahkan event listener untuk dropdown baru
        const newKodeBarangDropdown = newRow.querySelector('.kode_barang');
        updateKodeBarang(newKodeBarangDropdown);

        // Tambahkan event listener untuk mengisi nama barang
        newKodeBarangDropdown.addEventListener('change', function () {
            updateNamaBarang(newKodeBarangDropdown);
        });
    });

    // Tambahkan event listener untuk semua dropdown kode barang saat ini
    penjualanDetail.addEventListener('change', function (event) {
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

</script>
