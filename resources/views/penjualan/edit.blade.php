@extends('admin.admin')
@section('title', 'Edit Data Penjualan')
@section('content')
<main id="main" class="main">
    <div class="app-content-header"> 
        <div class="container-fluid"> 
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Edit Data Penjualan</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Data Penjualan</li>
                    </ol>
                </div>
            </div> 
        </div>
    </div>
             
    <section class="section dashboard mx-5">
        <div class="card card-warning card-outline mx-5"> 
            <div class="card-header">
                <div align="right">
                    <a class="btn btn-warning btn-sm" href="{{ url('./penjualan') }}">
                        <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">Back</span>
                    </a>
                </div>
                <div class="card-title">Edit Data Penjualan</div>
            </div> 

            <form action="{{ route('penjualan.update', $penjualanHeader->kode) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="col-12">
                    <div class="card recent-sales overflow-auto">
                        <div class="card-body">
                            <!-- Kode Penjualan -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="kode">Kode</label>
                                <div class="col-sm-10">
                                    <input autofocus class="form-control @error('kode') is-invalid @enderror" name="kode" required type="text" value="{{ old('kode', $penjualanHeader->kode) }}">
                                </div>
                            </div>

                            <!-- Tanggal Penjualan -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="tanggal">Tanggal</label>
                                <div class="col-sm-10">
                                    <input autofocus class="form-control @error('tanggal') is-invalid @enderror" name="tanggal" required type="date" value="{{ old('tanggal', $penjualanHeader->tanggal) }}">
                                </div>
                            </div>

                            <!-- Gudang Asal -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="gudang_asal">Gudang Asal</label>
                                <div class="col-sm-10">
                                    <select class="form-select" name="gudang_asal" id="gudang_asal" onchange="filterBarangByGudang()">
                                        <option value="">-- Pilih Gudang --</option>
                                        <option value="gudang1" {{ $penjualanHeader->gudang_asal == 'gudang1' ? 'selected' : '' }}>Gudang 1</option>
                                        <option value="gudang2" {{ $penjualanHeader->gudang_asal == 'gudang2' ? 'selected' : '' }}>Gudang 2</option>
                                        <option value="gudang3" {{ $penjualanHeader->gudang_asal == 'gudang3' ? 'selected' : '' }}>Gudang 3</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Customer -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="customer_name">Customer</label>
                                <div class="col-sm-10">
                                    <select class="form-select" name="customer_name" id="customer_name">
                                        <option value="">-- Pilih Customer --</option>
                                        @foreach ($customers as $customer)
                                            <option value="{{ $customer->customer_name }}" data-diskon="{{ $customer->diskon }}" {{ old('customer_name', $penjualanHeader->customer_name) == $customer->customer_name ? 'selected' : '' }}>
                                                {{ $customer->customer_name }} - Diskon {{ $customer->diskon }}%
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Keterangan -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="keterangan_header">Keterangan</label>
                                <div class="col-sm-10">
                                    <input autofocus class="form-control @error('keterangan_header') is-invalid @enderror" name="keterangan_header" type="text" value="{{ old('keterangan_header', $penjualanHeader->keterangan_header) }}">
                                </div>
                            </div>
                        </div>

                        <div class="card-header">
                            <button type="button" class="btn btn-outline-warning btn-sm add_item_btn" id="addRow">
                                <span class="bi bi-plus-circle" style="font-size: 16px"> Add More Row</span>
                            </button>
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
                                    @foreach ($penjualanDetail as $detail)
                                    <tr>
                                        <td>
                                            <select class="form-select kode_barang" name="kode_barang[]">
                                                <option value="">{{ $detail->kode_barang }} - {{ $detail->nama_barang }}</option>
                                                @foreach ($barangItems as $item)
                                                    <option value="{{ $item->kode_barang }}" {{ old('kode_barang') == $item->kode_barang ? 'selected' : '' }}>
                                                        {{ $item->kode_barang }} - {{ $item->nama_barang }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>                                                                                    
                                        <td><input type="text" class="form-control nama_barang" name="nama_barang[]" value="{{ old('nama_barang', $detail->nama_barang) }}" readonly></td>
                                        <td><input type="number" class="form-control stok" name="stok[]" value="{{ old('stok', $detail->stok) }}" readonly></td>
                                        <td><input type="number" class="form-control quantity" name="quantity[]" value="{{ old('quantity', $detail->quantity) }}"></td>
                                        <td><input type="text" class="form-control harga" name="harga[]" value="{{ old('harga', $detail->harga) }}" readonly></td>
                                        <td><input type="text" class="form-control" name="keterangan[]" value="{{ old('keterangan', $detail->keterangan_detail) }}"></td>
                                        <td>
                                            <!-- Menyimpan stok lama -->
                                            <input type="hidden" class="stok_lama" name="stok_lama[]" value="{{ old('stok', $detail->stok) }}">
                                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteRow(this)">
                                                <span class="bi bi-x-circle" style="font-size: 16px"></span>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <!-- Menampilkan informasi Subtotal, Diskon, dan Total -->
                            <div class="mt-3">
                                <p id="subtotal">Subtotal: Rp <span id="subtotal-value">{{ number_format($penjualanHeader->total, 0, ',', '.') }}</span></p>
                                <p id="diskon">Diskon: Rp <span id="diskon-value">{{ number_format(0, 0, ',', '.') }}</span></p>
                                <p id="total">Total: Rp <span id="total-value">{{ number_format($penjualanHeader->total, 0, ',', '.') }}</span></p>
                            </div>

                            
                            
                            
                            

                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning">Save Changes</button>
                    </div>
                </div>
            </form>       
        </div>
    </section> 
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    const penjualanDetailTable = document.getElementById('penjualan_detail');
    const subtotalEl = document.getElementById('subtotal-value');
    const diskonEl = document.getElementById('diskon-value');
    const totalEl = document.getElementById('total-value');
    
    // Ambil diskon persen dari PHP (saat page load)
    let diskonPersen = parseFloat('{{ $diskonPersen }}');
    const barangData = @json($barangItems);  // Mengambil data barang yang sudah ada di Blade

    // Fungsi untuk memperbarui kolom nama_barang, stok, dan harga
    function updateBarangDetails(row, kodeBarang) {
        const barang = barangData.find(item => item.kode_barang === kodeBarang);

        if (barang) {
            row.querySelector('.nama_barang').value = barang.nama_barang;
            row.querySelector('.stok').value = barang.stok;
            row.querySelector('.harga').value = barang.harga_jual;
        } else {
            row.querySelector('.nama_barang').value = '';
            row.querySelector('.stok').value = '';
            row.querySelector('.harga').value = '';
        }
        calculateSubtotal(); // Update subtotal setelah mengubah barang
    }

    // Event listener untuk perubahan kode_barang
    penjualanDetailTable.addEventListener('change', function (e) {
        if (e.target.classList.contains('kode_barang')) {
            const row = e.target.closest('tr');
            const kodeBarang = e.target.value;
            updateBarangDetails(row, kodeBarang);
        }
    });

    // Fungsi untuk menghitung subtotal
    function calculateSubtotal() {
        let subtotal = 0;
        const rows = penjualanDetailTable.querySelectorAll('tr');

        rows.forEach(row => {
            const quantity = parseInt(row.querySelector('.quantity').value) || 0;
            const harga = parseFloat(row.querySelector('.harga').value) || 0;
            subtotal += quantity * harga;
        });

        // Update subtotal display
        subtotalEl.textContent = subtotal.toLocaleString();
        calculateTotal(subtotal);
    }

    // Fungsi untuk menghitung total setelah diskon
    function calculateTotal(subtotal) {
        const diskon = subtotal * (diskonPersen / 100);
        diskonEl.textContent = diskon.toLocaleString();

        const total = subtotal - diskon;
        totalEl.textContent = total.toLocaleString();
    }

    // Event listener untuk perubahan quantity atau harga
    penjualanDetailTable.addEventListener('input', function (e) {
        if (e.target.classList.contains('quantity') || e.target.classList.contains('harga')) {
            calculateSubtotal();
        }
    });

    // Event listener untuk perubahan customer
    const customerSelect = document.getElementById('customer_name');
    customerSelect.addEventListener('change', function () {
        const selectedOption = customerSelect.options[customerSelect.selectedIndex];
        const diskonFromCustomer = parseFloat(selectedOption.getAttribute('data-diskon'));

        if (!isNaN(diskonFromCustomer)) {
            diskonPersen = diskonFromCustomer;  // Update diskon persen dari customer yang dipilih
        } else {
            diskonPersen = 0;  // Default ke 0 jika customer tidak ditemukan
        }

        // Update diskon dan total setelah customer diubah
        diskonEl.textContent = (parseFloat(subtotalEl.textContent.replace(/[^0-9.-]+/g, "")) * (diskonPersen / 100) || 0).toLocaleString();
        calculateSubtotal();  // Update subtotal dan total
    });

    // Fungsi untuk menambah row baru
    document.getElementById('addRow').addEventListener('click', function() {
        const newRow = `
            <tr>
                <td>
                    <select class="form-select kode_barang" name="kode_barang[]">
                        <option value="">-- Pilih Kode Barang --</option>
                        ${barangData.map(item => `
                            <option value="${item.kode_barang}">
                                ${item.kode_barang} - ${item.nama_barang}
                            </option>
                        `).join('')}
                    </select>
                </td>
                <td><input type="text" class="form-control nama_barang" name="nama_barang[]" readonly></td>
                <td><input type="number" class="form-control stok" name="stok[]" readonly></td>
                <td><input type="number" class="form-control quantity" name="quantity[]"></td>
                <td><input type="text" class="form-control harga" name="harga[]" readonly></td>
                <td><input type="text" class="form-control" name="keterangan[]"></td>
                <input type="hidden" name="deleted_items[]" class="deleted-item" value="0">
                <td>
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="markDeleteRow(this)">
                        <span class="bi bi-x-circle" style="font-size: 16px"></span>
                    </button>
                </td>
            </tr>
        `;
        document.getElementById('penjualan_detail').insertAdjacentHTML('beforeend', newRow);
    });

    // Inisialisasi perhitungan pertama kali
    calculateSubtotal();
});

// Fungsi untuk menghapus row (harus di luar DOMContentLoaded karena dipanggil dari onclick)
// Modifikasi fungsi deleteRow
// Fungsi untuk menghapus row (harus di luar DOMContentLoaded karena dipanggil dari onclick)
function deleteRow(button) {
    const row = button.closest('tr');
    const penjualanDetail = document.getElementById('penjualan_detail');
    
    if (penjualanDetail.childElementCount > 1) {
        // Simpan informasi barang yang dihapus
        const kodeBarang = row.querySelector('.kode_barang').value;
        const quantity = row.querySelector('.quantity').value;
        
        if (kodeBarang) {
            // Tambahkan input hidden untuk item yang dihapus
            const deletedInput = document.createElement('input');
            deletedInput.type = 'hidden';
            deletedInput.name = 'deleted_items[]';
            deletedInput.value = JSON.stringify({
                kode_barang: kodeBarang,
                quantity: quantity
            });
            document.querySelector('form').appendChild(deletedInput);
        }
        
        // Hapus row
        row.remove();
        
        // Update perhitungan
        updateCalculations();
    } else {
        alert('Minimal harus ada satu item!');
    }
}

// Fungsi untuk update perhitungan
function updateCalculations() {
    const subtotalEl = document.getElementById('subtotal-value');
    const diskonEl = document.getElementById('diskon-value');
    const totalEl = document.getElementById('total-value');
    const rows = document.getElementById('penjualan_detail').querySelectorAll('tr');
    
    let subtotal = 0;
    
    rows.forEach(row => {
        const quantity = parseInt(row.querySelector('.quantity').value) || 0;
        const harga = parseFloat(row.querySelector('.harga').value) || 0;
        subtotal += quantity * harga;
    });
    
    // Update subtotal
    subtotalEl.textContent = subtotal.toLocaleString();
    
    // Hitung diskon
    const customerSelect = document.querySelector('#customer_name');
    const selectedOption = customerSelect.options[customerSelect.selectedIndex];
    const diskonPersen = parseFloat(selectedOption.getAttribute('data-diskon') || 0);
    const diskon = subtotal * (diskonPersen / 100);
    
    // Update diskon dan total
    diskonEl.textContent = diskon.toLocaleString();
    totalEl.textContent = (subtotal - diskon).toLocaleString();
}

// Fungsi untuk filter barang berdasarkan gudang
function filterBarangByGudang() {
    const selectedGudang = document.getElementById('gudang_asal').value;
    const filteredBarang = barangData.filter(item => item.gudang === selectedGudang);
    
    // Update semua dropdown kode_barang
    const kodeBarangSelects = document.querySelectorAll('.kode_barang');
    kodeBarangSelects.forEach(select => {
        // Simpan nilai yang dipilih sebelumnya
        const previousValue = select.value;
        
        // Buat opsi baru
        select.innerHTML = `
            <option value="">-- Pilih Kode Barang --</option>
            ${filteredBarang.map(item => `
                <option value="${item.kode_barang}" ${previousValue === item.kode_barang ? 'selected' : ''}>
                    ${item.kode_barang} - ${item.nama_barang}
                </option>
            `).join('')}
        `;
    });
}






</script>





@endsection
