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
                            <select id="suplier" class="form-select">
                                <option value="">-- Pilih Supplier --</option>
                                <option value="suplier1">Supplier 1</option>
                                <option value="suplier2">Supplier 2</option>
                                <option value="suplier3">Supplier 3</option>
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
                            <tr>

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
<script>
    document.addEventListener('DOMContentLoaded', function () {
    const suplierSelect = document.getElementById('suplier'); // Supplier dropdown
    const poDetailTable = document.getElementById('purchase_order'); // Table body for purchase order rows

    // Supplier items data passed from the server
    const suplierData = {
        suplier1: @json($suplier1Items),
        suplier2: @json($suplier2Items),
        suplier3: @json($suplier3Items),
    };

    // Function to update 'nama_barang' dropdown based on selected supplier
    function updateNamaBarangDropdown(selectElement) {
        const selectedSuplier = suplierSelect.value;
        selectElement.innerHTML = '<option value="">Pilih Barang</option>'; // Clear previous options

        if (suplierData[selectedSuplier]) {
            suplierData[selectedSuplier].forEach(item => {
                const option = document.createElement('option');
                option.value = item.nama_barang;
                option.textContent = `${item.nama_barang} - ${item.harga_beli}`;
                selectElement.appendChild(option);
            });
        }
    }

    // Function to handle row data update
    function updateRowData(selectElement) {
        const selectedItem = selectElement.value;
        const selectedSuplier = suplierSelect.value;
        const row = selectElement.closest('tr');
        const satuanInput = row.querySelector('.satuan');
        const hargaInput = row.querySelector('.harga');
        const quantityInput = row.querySelector('.qty');

        if (suplierData[selectedSuplier]) {
            const selectedItemData = suplierData[selectedSuplier].find(item => item.nama_barang === selectedItem);
            if (selectedItemData) {
                satuanInput.value = selectedItemData.satuan || '';
                hargaInput.value = selectedItemData.harga_beli || '';
                quantityInput.value = ''; // Reset quantity
            } else {
                satuanInput.value = '';
                hargaInput.value = '';
                quantityInput.value = '';
            }
        }
    }

    // Handle add row functionality
    document.getElementById('addRow').addEventListener('click', function () {
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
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
        `;
        poDetailTable.appendChild(newRow);

        // Add event listener to the new dropdown
        const newNamaBarangDropdown = newRow.querySelector('.nama-barang');
        updateNamaBarangDropdown(newNamaBarangDropdown); // Populate the new dropdown

        newNamaBarangDropdown.addEventListener('change', function () {
            updateRowData(newNamaBarangDropdown);
        });

        // Add event listener for the delete button
        newRow.querySelector('.delete-row').addEventListener('click', function () {
            newRow.remove();
        });
    });

    // Handle supplier change
    suplierSelect.addEventListener('change', function () {
        const kodeBarangDropdowns = poDetailTable.querySelectorAll('.nama-barang');
        kodeBarangDropdowns.forEach(dropdown => {
            updateNamaBarangDropdown(dropdown); // Update all dropdowns based on selected supplier
        });
    });

    // Initial setup: update existing rows
    const kodeBarangDropdowns = poDetailTable.querySelectorAll('.nama-barang');
    kodeBarangDropdowns.forEach(dropdown => {
        updateNamaBarangDropdown(dropdown);
    });
});


</script>