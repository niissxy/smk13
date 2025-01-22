@extends('admin.admin')
@section('title', 'Data Purchase Order')
@section('content')
<main id="main" class="main">  
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Master Data</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah Data Purchase Order</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
             
    <section class="section dashboard mx-5">
        <div class="card card-warning card-outline mx-5">
            <div class="card-header">
                <td>
                    <div align="right">
                        <a class="btn btn-warning btn-sm" href="{{ url('./po') }}">
                            <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">Back</span>
                        </a>
                    </div>
                </td>
                <div class="card-title">Tambah Data Purchase Order</div>
            </div>

            <form action="{{ url('po') }}" method="post">
                @csrf
                <div class="card-body">
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="kode_po">Kode PO</label>
                        <div class="col-sm-4">
                            <input class="form-control @error('kode_po') is-invalid @enderror"
                                name="kode_po" required type="text"
                                value="{{ old('kode_po') }}">
                        </div>
                        <label class="col-sm-2 col-form-label" for="tgl_po">Tanggal PO</label>
                        <div class="col-sm-4">
                            <input class="form-control @error('tgl_po') is-invalid @enderror"
                                name="tgl_po" required type="date"
                                value="{{ old('tgl_po', date('Y-m-d')) }}">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="suplier">Suplier</label>
                            <div class="col-sm-4">
                                <select class="form-select" name="id_suplier" id="suplier">
                                    <option value="">-- Pilih Suplier --</option>
                                    <option value="suplier1" {{ old('id_suplier') == 'suplier1' ? 'selected' : '' }}>suplier 1</option>
                                    <option value="suplier2" {{ old('id_suplier') == 'suplier2' ? 'selected' : '' }}>suplier 2</option>
                                    <option value="suplier3" {{ old('id_suplier') == 'suplier3' ? 'selected' : '' }}>suplier 3</option>
                                </select>
                            </div>
                        <label class="col-sm-2 col-form-label" for="tgl_kirim">Tanggal Kirim</label>
                        <div class="col-sm-4">
                            <input class="form-control @error('tgl_kirim') is-invalid @enderror"
                                name="tgl_kirim" required type="date"
                                value="'tgl_kirim', date('Y-m-d')">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Tipe PO</label>
                        <div class="col-sm-4">
                            <select class="form-select" name="tipe_po" required>
                                <option value="">-- Pilih Tipe PO --</option>
                                <option value="Normal">Normal</option>
                                <option value="Urgent">Urgent</option>  
                            </select>    
                        </div>
                        <label class="col-sm-2 col-form-label">PIC Terima</label>
                        <div class="col-sm-4">
                            <input type="text" class="form-control" name="pic_terima" value="{{ Auth::user()->name }}" readonly>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Term Of Payment</label>
                        <div class="col-sm-4">
                            <select class="form-select" name="top" required>
                                <option value="">-- Pilih Term Of Payment --</option>
                                <option value="1 Hari">1 Hari</option>
                                <option value="7 Hari">7 Hari</option>  
                                <option value="14 Hari">14 Hari</option>
                                <option value="30 Hari">30 Hari</option>  
                            </select>    
                        </div>
                        <label class="col-sm-2 col-form-label">Tipe TOP</label>
                        <div class="col-sm-4">
                            <select class="form-select" name="tipe_top" required>
                                <option value="">-- Pilih Tipe Term Of Payment --</option>
                                <option value="Sebelum Terima Barang">Sebelum Terima Barang</option>
                                <option value="Setelah Terima Barang">Setelah Terima Barang</option>  
                            </select>    
                        </div>
                    </div>
                </div>

                <div class="card-header">
                    <button type="button" class="btn btn-outline-warning btn-sm" id="addRow">
                        <span class="bi bi-plus-circle" style="font-size: 16px"> Add More Row</span>
                    </button>
                </div>

                <div class="card-body table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Kode PR</th>
                                <th>Nama Barang</th>
                                <th>Satuan</th>
                                <th>Quantity PO</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="purchase_order">
                            <tr class="item-row">
                                <td>
                                    <input type="text" class="form-control kode-pr" name="kode_pr[]">
                                </td>
                                <td>
                                    <select class="form-select nama-barang" name="nama_barang[]" required>
                                        <option value="">Pilih Barang</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" class="form-control satuan" name="satuan[]" readonly>
                                </td>
                                <td>
                                    <input type="number" class="form-control qty" name="quantity[]" required>
                                </td>
                                <td>
                                    <input type="number" class="form-control harga" name="harga_beli[]" readonly>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-outline-danger btn-sm delete-row">
                                        <span class="bi bi-x-circle" style="font-size: 16px"></span>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-end"><strong>Disc %:</strong></td>
                                <td><input type="number" class="form-control disc" name="disc[]" readonly></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-end"><strong>Disc Nominal:</strong></td>
                                <td><input type="number" class="form-control disc-nominal" name="disc_nominal[]" readonly></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-end"><strong>Subtotal:</strong></td>
                                <td><input type="number" class="form-control subtotal" name="subtotal[]" readonly></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>                            
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">Save</button>
                    <button type="button" class="btn float-end">Cancel</button>
                </div>
            </form>
        </div>
    </section> 
</main> 
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const suplierSelect = document.getElementById('id_suplier');
    const poDetail = document.getElementById('po_detail');
    const addRowBtn = document.getElementById('addRow');
    const subtotalElement = document.getElementById('subtotal');
    const discountElement = document.getElementById('discount');
    const totalElement = document.getElementById('total');
    
    const suplierData = {
        suplier1: @json($suplier1Items), // Data barang untuk suplier 1
        suplier2: @json($suplier2Items), // Data barang untuk suplier 2
        suplier3: @json($suplier3Items), // Data barang untuk suplier 3
    };

    const suplierDiscounts = @json($suplier->pluck('diskon', 'nama_suplier'));

    // Fungsi untuk memperbarui dropdown Kode Barang berdasarkan Gudang yang dipilih
    function updateNamaBarang(selectElement) {
        const selectedSuplier = suplierSelect.value;
        selectElement.innerHTML = '<option value="">-- Pilih Nama Barang --</option>';

        if (suplierData[selectedSuplier]) {
            suplierData[selectedSuplier].forEach(item => {
                const option = document.createElement('option');
                option.value = item.nama_barang;
                option.textContent = ${item.nama_barang} - ${item.harga_beli};
                selectElement.appendChild(option);
            });
        }
    }

    // Fungsi untuk memperbarui data pada baris (nama barang, stok, harga jual)
    function updateRowData(selectElement) {
        const selectedKode = selectElement.value;
        const selectedSuplier = suplierSelect.value;
        const row = selectElement.closest('tr');
        const namaBarangInput = row.querySelector('input[name="nama_barang[]"]');
        const hargaInput = row.querySelector('input[name="harga_beli[]"]');
        const quantityInput = row.querySelector('input[name="quantity[]"]');

        if (suplierData[selectedSuplier]) {
            const po = suplierData[selectedSuplier].find(item => item.kode_barang === selectedKode);
            if (po) {
                namaBarangInput.value = po.nama_barang;
                hargaInput.value = po.harga_beli;
                quantityInput.value = ''; // Reset quantity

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
        const quantityInputs = poDetail.querySelectorAll('input[name="quantity[]"]');
        const hargaInputs = poDetail.querySelectorAll('input[name="harga_beli[]"]');

        for (let i = 0; i < quantityInputs.length; i++) {
            const quantity = parseFloat(quantityInputs[i].value) || 0;
            const harga = parseFloat(hargaInputs[i].value) || 0;

            subtotal += quantity * harga;
        }

        const discountPercentage = parseFloat(suplierDiscounts[suplierSelect.value]) || 0;
        const discount = (subtotal * discountPercentage) / 100;
        const total = subtotal - discount;

        subtotalElement.textContent = Subtotal: Rp ${subtotal.toFixed(2)};
        discountElement.textContent = Diskon (${discountPercentage}%): Rp ${discount.toFixed(2)};
        totalElement.textContent = Total: Rp ${total.toFixed(2)};

        // Set the hidden input fields to send the values to the backend
        document.getElementById('hiddenTotal').value = total.toFixed(2);
        document.getElementById('hiddenDiskon').value = discount.toFixed(2);
    }


    // Event listener untuk mengganti gudang
    suplierSelect.addEventListener('change', function () {
        const kodeBarangDropdowns = penjualanDetail.querySelectorAll('.kode_barang');
        kodeBarangDropdowns.forEach(dropdown => {
            updateKodeBarang(dropdown); // Update dropdown Kode Barang untuk setiap baris
            updateRowData(dropdown); // Update data baris pertama
        });
    });

    // Event listener untuk mengganti customer
    customerSelect.addEventListener('change', calculateTotals);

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
            <td><input type="number" class="form-control quantity" name="quantity[]"></td>
            <td><input type="text" class="form-control" name="harga_beli[]" readonly></td>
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
    const kodeBarangDropdowns = poDetail.querySelectorAll('.kode_barang');
    kodeBarangDropdowns.forEach(dropdown => {
        updateKodeBarang(dropdown);
    });

    // Pastikan row pertama juga mendapatkan data otomatis setelah halaman dimuat
    const firstKodeBarangDropdown = poDetail.querySelector('.kode_barang');
    if (firstKodeBarangDropdown) {
        updateRowData(firstKodeBarangDropdown); // Memastikan row pertama terisi otomatis
    }

});
</script>
@endpush