@extends('admin.admin')
@section('title', 'Edit Data Penjualan')
@section('content')

<main id="main" class="main">  
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Edit Data Penjualan</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Edit Data Penjualan</li>
                </ol>
            </div>
        </div>
    </div>

    <section class="section dashboard mx-5">
        <div class="card card-warning card-outline mx-5">
            <div class="card-header">
                <a class="btn btn-warning btn-sm" href="{{ url('./penjualan') }}">
                    <span class="bi bi-arrow-left-circle-fill"> Back</span>
                </a>
            </div>

            <form action="{{ url('penjualan/' . $penjualanHeader->kode) }}" method="post" id="penjualanForm">
                @csrf
                @method('PUT')

                <!-- Penjualan Header -->
                <div class="card-body">
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Tanggal</label>
                        <div class="col-sm-10">
                            <input class="form-control" name="tanggal" type="date" value="{{ $penjualanHeader->tanggal }}" required>
                        </div>
                    </div> 

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Gudang Asal</label>
                        <div class="col-sm-10">
                            <select class="form-select" name="gudang_asal" required>
                                <option value="">-- Pilih Gudang --</option>
                                <option value="gudang" {{ $penjualanHeader->gudang_asal == 'gudang' ? 'selected' : '' }}>Gudang Utama</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Customer</label>
                        <div class="col-sm-10">
                            <select class="form-select" name="customer_name">
                                <option value="">Pilih Customer</option>
                                @foreach ($customers as $item)
                                    <option value="{{ $item->customer_name }}" {{ $penjualanHeader->customer_name == $item->customer_name ? 'selected' : '' }}>
                                        {{ $item->customer_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Keterangan</label>
                        <div class="col-sm-10">
                            <input class="form-control" name="keterangan_header" type="text" value="{{ $penjualanHeader->keterangan_header }}">
                        </div>
                    </div>
                </div>
                <!-- Penjualan Detail -->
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
                            </tr>
                        </thead>
                        <tbody id="penjualan_detail">
                            @foreach($penjualanDetail as $detail)
                            <tr>
                                <td style="vertical-align: middle;">
                                    <input type="hidden" name="kode_barang[{{ $detail->id }}]" value="{{ $detail->kode_barang }}">
                                    {{ $detail->kode_barang }}
                                </td>
                                <td style="vertical-align: middle;">
                                    {{ $detail->nama_barang }}
                                </td>
                                <td class="stok-display" style="vertical-align: middle;">
                                    {{ $detail->stok }}
                                </td>
                                <td>
                                    <input type="hidden" name="detail_id[]" value="{{ $detail->id }}">
                                    <input type="number" 
                                        name="quantity[{{ $detail->id }}]" 
                                        value="{{ old('quantity.' . $detail->id, $detail->quantity) }}" 
                                        class="form-control quantity"
                                        data-detail-id="{{ $detail->id }}"
                                        data-kode-barang="{{ $detail->kode_barang }}"
                                        required>
                                </td>
                                <td>    
                                    <input type="number" 
                                           class="form-control harga" 
                                           name="harga[{{ $detail->kode_barang }}]" 
                                           value="{{ $detail->harga }}" 
                                           min="0"
                                           required>
                                </td>
                                <td>
                                    <input type="text" 
                                        name="keterangan_detail[{{ $detail->id }}]" 
                                        value="{{ old('keterangan_detail.' . $detail->id, $detail->keterangan_detail) }}" 
                                        class="form-control"
                                        data-detail-id="{{ $detail->id }}">
                                </td>
                                <td style="vertical-align: middle;">
                                    <input type="hidden" class="kode-barang" value="{{ $detail->kode_barang }}">
                                    <button type="button" class="btn btn-outline-danger btn-sm delete-row-btn">
                                        <span class="bi bi-x-circle" style="font-size: 16px;"></span>
                                    </button>
                                </td>
                                
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Total Section -->
                <div class="card-body">
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Diskon (%)</label>
                        <div class="col-sm-10">
                            <input type="number" 
                                   class="form-control" 
                                   id="diskon_persen" 
                                   name="diskon_persen" 
                                   value="{{ $penjualanHeader->diskon_persen }}"
                                   min="0"
                                   max="100">
                        </div>
                    </div>                            

                    <p>Subtotal: Rp <span id="subtotal-value">0</span></p>
                    <p>Diskon: Rp <span id="discount-value">0</span></p>
                    <p>Total: Rp <span id="total-value">0</span></p>

                    <input type="hidden" id="hiddenSubtotal" name="subtotal">
                    <input type="hidden" id="hiddenDiskon" name="diskon">
                    <input type="hidden" id="hiddenTotal" name="total">
                </div>

                <!-- Save Button -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-success">Save</button>
                </div>
            </form>
        </div>
    </section>
</main>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('penjualanForm');
    const quantityInputs = document.querySelectorAll('.quantity');
    const discountInput = document.getElementById('diskon_persen');

    // Fungsi untuk menghapus baris dan menambahkan kode_barang yang dihapus ke input hidden
    function deleteRow(event) {
        const row = event.target.closest('tr');
        const kodeBarang = row.querySelector('.kode-barang').value;  // Pastikan value bukan kosong

        console.log("Kode Barang yang akan dihapus:", kodeBarang); // Debugging

        if (kodeBarang) {
            // Tambahkan kode_barang yang dihapus ke input hidden
            const deletedRowInput = document.createElement('input');
            deletedRowInput.type = 'hidden';
            deletedRowInput.name = 'deleted_barang[]';
            deletedRowInput.value = kodeBarang;
            form.appendChild(deletedRowInput);

            row.remove(); // Hapus row dari tabel
            calculateTotals(); // Update subtotal dan total setelah baris dihapus
        } else {
            console.error("Kode barang tidak ditemukan di baris!");
        }
    }

    // Tambahkan event listener pada tombol delete untuk setiap baris
    document.querySelectorAll('.delete-row-btn').forEach(button => {
        button.addEventListener('click', deleteRow);
    });

    document.querySelectorAll('.quantity').forEach(input => {
        input.addEventListener('input', function() {
            const detailId = this.dataset.detailId; // Ambil detail_id dari data attribute
            const kodeBarang = this.dataset.kodeBarang; // Tetap simpan kode_barang jika diperlukan
            const newQuantity = parseFloat(this.value) || 0;

            console.log(`Update quantity untuk detail_id: ${detailId}, kode_barang: ${kodeBarang}, quantity: ${newQuantity}`);

            // Update hanya baris yang sesuai
            calculateTotals();
        });
    });


    // Fungsi untuk menghitung subtotal dan total
    function calculateTotals() {
        let subtotal = 0;
        let total = 0;
        document.querySelectorAll('#penjualan_detail tr').forEach(row => {
            const quantity = parseFloat(row.querySelector('.quantity').value) || 0;
            const harga = parseFloat(row.querySelector('.harga').value) || 0;
            subtotal += quantity * harga;
        });

        // Menghitung diskon berdasarkan persentase
        const discountPercentage = parseFloat(discountInput.value) || 0;
        const discount = (subtotal * discountPercentage) / 100;
        total = subtotal - discount;

        // Update elemen yang menampilkan subtotal, diskon, dan total
        document.getElementById('subtotal-value').textContent = subtotal.toLocaleString('id-ID');
        document.getElementById('discount-value').textContent = discount.toLocaleString('id-ID');
        document.getElementById('total-value').textContent = total.toLocaleString('id-ID');

        // Update nilai hidden input untuk dikirim ke server
        document.getElementById('hiddenSubtotal').value = subtotal;
        document.getElementById('hiddenDiskon').value = discount;
        document.getElementById('hiddenTotal').value = total;
    }

    // Event listener untuk update totals saat quantity atau diskon berubah
    quantityInputs.forEach(input => {
        input.addEventListener('input', calculateTotals);
    });

    discountInput.addEventListener('input', calculateTotals);

    calculateTotals(); // Inisialisasi perhitungan totals saat halaman dimuat
});







</script>
