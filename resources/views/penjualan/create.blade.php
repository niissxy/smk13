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
                                    <label class="col-sm-2 col-form-label" for="tanggal">Tanggal</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('tanggal') is-invalid @enderror"
                                                name="tanggal" required type="date"
                                                value="{{ old('tanggal', '') }}">
                                        </div>
                                </div> 

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="gudang_asal">Gudang Asal</label>
                                    <div class="col-sm-10">
                                        <select class="form-select" name="gudang_asal" id="gudang_asal">
                                            <option value="">-- Pilih Gudang --</option>
                                            <option value="gudang" {{ old('gudang_asal') == 'Gudang Utama' ? 'selected' : '' }}>Gudang Utama</option>
                                        </select>
                                    </div>
                                </div>
                                

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="customer_name">Customer</label>
                                    <div class="col-sm-10">
                                        <select class="form-control" id="customer_name" name="customer_name" required>
                                            <option value="">Pilih Customer</option>
                                            @foreach ($customers as $item)
                                                <option value="{{ $item->customer_name }}" {{ old('customer_name') == $item->customer_name ? 'selected' : '' }}>{{ $item->customer_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="keterangan_header">Keterangan</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('keterangan_header') is-invalid @enderror"
                                                name="keterangan_header" required type="text"
                                                value="{{ old('keterangan_header', '') }}">
                                        </div>
                                </div> 

                            </div> <!--end::Body--> <!--begin::Footer-->
                        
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
                                        <th>Stok</th>
                                        <th>Quantity</th>
                                        <th>Harga</th>
                                        <th>Keterangan</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="penjualan_detail">
                                    <tr>
                                        {{-- <td>
                                            <select class="form-select kode_barang" name="kode_barang[]">
                                                <option value="">-- Pilih Kode Barang --</option>
                                            </select>
                                        </td>
                                        <td><input type="text" class="form-control" name="nama_barang[]" readonly></td>
                                        <td><input type="number" class="form-control" name="stok[]" readonly></td>
                                        <td><input type="number" class="form-control quantity" name="quantity[]"></td>
                                        <td><input type="text" class="form-control" name="harga[]" readonly></td>
                                        <td><input type="text" class="form-control" name="keterangan[]"></td>
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteRow(this)">
                                                <span class="bi bi-x-circle" style="font-size: 16px"></span>
                                            </button>
                                        </td> --}}
                                    </tr>
                                </tbody>
                                
                            </table>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="diskon_persen">Diskon (%)</label>
                                <div class="col-sm-10">
                                    <input type="number" 
                                        class="form-control" 
                                        id="diskon_persen" 
                                        name="diskon_persen" 
                                        value="diskon">
                                </div>
                            </div>                            
                            
                            <div class="mt-3">
                                <p id="subtotal">Subtotal: Rp <span id="subtotal-value" >{{ number_format(0, 0, '.', ',') }}</span></p>
                                <p id="discount">Diskon: Rp <span id="discount-value">{{ number_format(0, 0, '.', ',') }}</span></p>
                                <p id="total">Total: Rp <span id="total-value">{{ number_format(0, 0, '.', ',') }}</span></p>
                                <input type="hidden" id="hiddenSubtotal" name="subtotal">
                                <input type="hidden" id="hiddenDiskonPersen" name="diskon_persen">
                                <input type="hidden" id="hiddenDiskon" name="diskon">
                                <input type="hidden" id="hiddenTotal" name="total">

                            </div>
                            <!-- Main Save Button -->
                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">Save</button>
                            </div>
                            
                            
                        </div>
                    </div> <!--end::Horizontal Form-->
                </form> <!--end::Form-->     
                @if(session()->has('error'))
                    <script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: '{{ session('error') }}'
                        });
                    </script>
                @endif  
        </div>
    </section> 
</main> 
@endsection
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 
<script>
document.addEventListener('DOMContentLoaded', function () {
    const gudangSelect = document.getElementById('gudang_asal');
    const customerSelect = document.getElementById('customer_name');
    const penjualanDetail = document.getElementById('penjualan_detail');
    const addRowBtn = document.getElementById('addRow');
    const subtotalElement = document.getElementById('subtotal');
    const discountElement = document.getElementById('discount');
    const totalElement = document.getElementById('total');
    
    const gudangData = {
        gudang: @json($gudangItems)
    };

    // Data stok berdasarkan Gudang (pastikan ini sesuai dengan struktur data yang dikirim dari backend)
    const stokData = {
        gudang: @json($stokGudang)
    };

    const customerDiscounts = @json($customers->pluck('diskon', 'customer_name'));

    // Fungsi untuk memperbarui dropdown Kode Barang berdasarkan Gudang yang dipilih
    function updateKodeBarang(selectElement) {
        const selectedGudang = gudangSelect.value;
        selectElement.innerHTML = '<option value="">-- Pilih Kode Barang --</option>';

        if (gudangData[selectedGudang]) {
            let selectedItems = [];
            const kodeBarangDropdowns = penjualanDetail.querySelectorAll('.kode_barang');
            // Ambil barang yang sudah dipilih di baris lainnya
            kodeBarangDropdowns.forEach(dropdown => {
                if (dropdown.value) {
                    selectedItems.push(dropdown.value); // Masukkan barang yang sudah dipilih ke dalam array
                }
            });

            // Hanya tampilkan barang yang belum dipilih
            gudangData[selectedGudang].forEach(item => {
                if (!selectedItems.includes(item.kode_barang)) { // Jika barang belum dipilih
                    const option = document.createElement('option');
                    option.value = item.kode_barang;
                    option.textContent = `${item.kode_barang} - ${item.nama_barang}`;
                    selectElement.appendChild(option);
                }
            });
        }
    }

    // Fungsi untuk memperbarui data pada baris (nama barang, stok, harga jual)
    function updateRowData(selectElement) {
        const selectedKode = selectElement.value;
        const selectedGudang = gudangSelect.value;
        const row = selectElement.closest('tr');
        const namaBarangInput = row.querySelector('input[name="nama_barang[]"]');
        const stokInput = row.querySelector('input[name="stok[]"]');
        const hargaInput = row.querySelector('input[name="harga[]"]');
        const quantityInput = row.querySelector('input[name="quantity[]"]');

        if (gudangData[selectedGudang]) {
            const barang = gudangData[selectedGudang].find(item => item.kode_barang === selectedKode);
            if (barang) {
                namaBarangInput.value = barang.nama_barang;
                hargaInput.value = barang.harga_jual;
                quantityInput.value = ''; // Reset quantity

                // Ambil stok dari xtb_stok sesuai dengan Gudang yang dipilih
                const stokGudang = stokData[selectedGudang];
                const stok = stokGudang.find(item => item.kode_barang === selectedKode);
                stokInput.value = stok ? stok.stok : 0; // Jika stok tidak ditemukan, set ke 0
            } else {
                namaBarangInput.value = '';
                stokInput.value = '';
                hargaInput.value = '';
                quantityInput.value = '';
            }
        }

        calculateTotals(); // Update totals saat data berubah
    }

    // Fungsi untuk menghitung total
    function calculateTotals() {
        let subtotal = 0;
        const quantityInputs = penjualanDetail.querySelectorAll('input[name="quantity[]"]');
        const hargaInputs = penjualanDetail.querySelectorAll('input[name="harga[]"]');

        for (let i = 0; i < quantityInputs.length; i++) {
            const quantity = parseFloat(quantityInputs[i].value) || 0;
            const harga = parseFloat(hargaInputs[i].value) || 0;
            subtotal += quantity * harga;
        }

        // Get discount percentage from input
        const discountInput = document.getElementById('diskon_persen');
        let discountPercentage = parseFloat(discountInput.value) || 0;

        // Menghitung diskon dan total
        const discount = (subtotal * discountPercentage) / 100;
        const total = subtotal - discount;

        // Update display values
        document.getElementById('subtotal-value').textContent = subtotal.toLocaleString('id-ID');
        document.getElementById('discount-value').textContent = discount.toLocaleString('id-ID');
        document.getElementById('total-value').textContent = total.toLocaleString('id-ID');

        // Update hidden inputs
        document.getElementById('hiddenSubtotal').value = subtotal.toFixed(2);
        document.getElementById('hiddenTotal').value = total.toFixed(2);
        document.getElementById('hiddenDiskon').value = discount.toFixed(2);
        document.getElementById('hiddenDiskonPersen').value = discountPercentage;
    }

    // Add event listener for discount input (allow custom discount changes)
    const discountInput = document.getElementById('diskon_persen');
    discountInput.addEventListener('input', calculateTotals);

    // Update customer selection event to show discount but not reset the input value
    customerSelect.addEventListener('change', function() {
        const defaultDiscount = parseFloat(customerDiscounts[this.value]) || 0;

        // Only set default discount if input is empty, otherwise keep user input
        if (discountInput.value === '') {
            discountInput.value = defaultDiscount;
        }
        calculateTotals();
    });

    // Event listener untuk mengganti gudang
    gudangSelect.addEventListener('change', function () {
        const kodeBarangDropdowns = penjualanDetail.querySelectorAll('.kode_barang');
        kodeBarangDropdowns.forEach(dropdown => {
            updateKodeBarang(dropdown); // Update dropdown Kode Barang untuk setiap baris
            updateRowData(dropdown); // Update data baris pertama
        });
    });

    // Event listener untuk menambah row baru
    addRowBtn.addEventListener('click', function () {
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td>
                <select class="form-select kode_barang" name="kode_barang[]">
                    <option value="">-- Pilih Kode Barang --</option>
                </select>
            </td>
            <td><input type="text" class="form-control" name="nama_barang[]" readonly></td>
            <td><input type="number" class="form-control" name="stok[]" readonly></td>
            <td><input type="number" class="form-control quantity" name="quantity[]"></td>
            <td><input type="text" class="form-control" name="harga[]" readonly></td>
            <td><input type="text" class="form-control" name="keterangan_detail[]"></td>
            <td>
                <button type="button" class="btn btn-outline-danger btn-sm delete-row-btn">
                    <span class="bi bi-x-circle" style="font-size: 16px"></span>
                </button>
            </td>`;
        penjualanDetail.appendChild(newRow);

        const newKodeBarangDropdown = newRow.querySelector('.kode_barang');
        updateKodeBarang(newKodeBarangDropdown); // Update dropdown Kode Barang untuk row baru

        // Event listener untuk memilih Kode Barang pada row baru
        newKodeBarangDropdown.addEventListener('change', function () {
            updateRowData(newKodeBarangDropdown);
        });

        // Event listener untuk mengubah quantity pada row baru
        newRow.querySelector('input[name="quantity[]"]').addEventListener('input', calculateTotals);

        // Delegasi Event Listener untuk tombol delete row
        newRow.querySelector('.delete-row-btn').addEventListener('click', function() {
            deleteRow(newRow);
        });
    });

    // Fungsi untuk menghapus row
    function deleteRow(row) {
        row.remove();
        calculateTotals(); // Update total setelah baris dihapus
    }

    // Update kode barang dan data row pertama setelah halaman dimuat
    const kodeBarangDropdowns = penjualanDetail.querySelectorAll('.kode_barang');
    kodeBarangDropdowns.forEach(dropdown => {
        updateKodeBarang(dropdown);
    });

    // Pastikan row pertama juga mendapatkan data otomatis setelah halaman dimuat
    const firstKodeBarangDropdown = penjualanDetail.querySelector('.kode_barang');
    if (firstKodeBarangDropdown) {
        updateRowData(firstKodeBarangDropdown); // Memastikan row pertama terisi otomatis
    }
});



</script>
