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
                                <select class="form-select" name="suplier" id="suplier">
                                    <option value="">-- Pilih Suplier --</option>
                                    <option value="suplier1" {{ old('suplier') == 'suplier1' ? 'selected' : '' }}>suplier 1</option>
                                    <option value="suplier2" {{ old('suplier') == 'suplier2' ? 'selected' : '' }}>suplier 2</option>
                                    <option value="suplier3" {{ old('suplier') == 'suplier3' ? 'selected' : '' }}>suplier 3</option>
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
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Satuan</th>
                                <th>Qty PO</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="purchase_order">
                            <tr class="item-row">
                                <td>
                                    <select class="form-select kode-barang" name="kode_barang[]" required>
                                        <option value="">Pilih Kode Barang</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" class="form-control nama-barang" name="nama_barang[]">
                                </td>
                                <td>
                                    <input type="text" class="form-control satuan" name="satuan[]" style="width: 60px;" readonly>
                                </td>
                                <td>
                                    <input type="number" class="form-control qty" name="quantity[]" style="width: 60px;" required>
                                </td>
                                <td>
                                    <input type="number" class="form-control harga" name="harga_beli[]" readonly>
                                </td>
                                <td>
                                    <input type="number" class="form-control subtotal" name="subtotal[]" readonly>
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
                                <td colspan="5" class="text-end"><strong>Disc % :</strong></td>
                                <td><input type="number" class="form-control disc" name="disc[]" readonly></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="5" class="text-end"><strong>Disc Nominal :</strong></td>
                                <td><input type="number" class="form-control disc-nominal" name="disc_nominal[]" readonly></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="5" class="text-end"><strong>Ongkir :</strong></td>
                                <td><input type="number" class="form-control ongkir" name="ongkir[]"></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="5" class="text-end"><strong>Total :</strong></td>
                                <td><input type="number" class="form-control total" name="total[]"></td>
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
    const suplierSelect = document.getElementById('suplier');
    const poDetail = document.getElementById('po_detail');
    const addRowBtn = document.getElementById('addRow');
    const nominalInput = document.querySelector('input[name="nominal"]');
    const kodePoInput = document.querySelector('input[name="kode_po"]');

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

    function updateKodePo(row) {
        const kodePoValue = kodePoInput.value;
        const kodePoInputRow = row.querySelector('input[name="kode_po[]"]');
        kodePoInputRow.value = kodePoValue;
    }

    // Fungsi untuk menghitung disc dan subtotal
    function calculateValues(row) {
        const hargaInput = row.querySelector('input[name="harga_beli[]"]');
        const discInput = row.querySelector('input[name="disc[]"]');
        const discNominalInput = row.querySelector('input[name="disc_nominal[]"]');
        const subtotalInput = row.querySelector('input[name="subtotal[]"]');

        const hargaBeli = parseFloat(hargaInput.value) || 0;
        const discPersen = parseFloat(discInput.value) || 0;

        // Hitung disc dalam Rp
        const discNominal = (hargaBeli * (discPersen / 100)).toFixed(2);
        discNominalInput.value = discNominal;

        // Hitung subtotal
        const subtotal = (quantityPo * (hargaBeli - discNominal)).toFixed(2);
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
    }

    // Fungsi untuk mengisi nama barang, satuan, harga, dan disc berdasarkan kode barang
    function updateRowData(selectElement) {
        const selectedKode = selectElement.value;
        const selectedSuplier = suplierSelect.value;
        const row = selectElement.closest('tr');
        const namaBarangInput = row.querySelector('input[name="nama_barang[]"]');
        const satuanInput = row.querySelector('input[name="satuan[]"]');
        const hargaInput = row.querySelector('input[name="harga_beli[]"]');
        const discInput = row.querySelector('input[name="disc[]"]');

        if (suplierData[selectedSuplier]) {
            const suplier = suplierData[selectedSuplier].find(item => item.kode_barang === selectedKode);
            if (suplier) {
                namaBarangInput.value = suplier.nama_barang;
                satuanInput.value = suplier.satuan; // Ambil satuan dari data barang
                hargaInput.value = suplier.harga_beli; // Ambil harga dari data suplier
                discInput.value = suplier.disc; // Ambil disc dari data suplier

                // Hitung nilai awal
                calculateValues(row);

                updateKodePo(row);
            } else {
                namaBarangInput.value = '';
                satuanInput.value = '';
                hargaInput.value = '';  
                discInput.value = '';
                row.querySelector('input[name="disc_nominal[]"]').value = '';
                row.querySelector('input[name="subtotal[]"]').value = '';
            }
        }
    }

    kodePoInput.addEventListener('input', function () {
        const allRows = poDetail.querySelectorAll('tr');
        allRows.forEach(row => {
            updateKodePo(row);
        });
    });

    // Event listener untuk dropdown suplier
    suplierSelect.addEventListener('change', function () {
        const allKodeBarangDropdowns = poDetail.querySelectorAll('.kode_barang');
        allKodeBarangDropdowns.forEach(dropdown => {
            updateKodeBarang(dropdown);
            // Reset nama, satuan, harga, dan disc saat suplier berubah
            const row = dropdown.closest('tr');
            row.querySelector('input[name="nama_barang[]"]').value = '';
            row.querySelector('input[name="satuan[]"]').value = '';
            row.querySelector('input[name="harga_beli[]"]').value = '';
            row.querySelector('input[name="disc[]"]').value = '';
            row.querySelector('input[name="disc_nominal[]"]').value = '';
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
            <td><input type="number" class="form-control" name="quantity[]" value="{{ $quantityPo ?? 0 }}" style="width: 80px;"></td>
            <td><input type="number" class="form-control" name="harga_beli[]" readonly></td>
            <td><input type="number" class="form-control" name="disc[]" readonly></td>
            <td><input type="number" class="form-control" name="disc_nominal[]" readonly></td>
            <td><input type="number" class="form-control" name="subtotal[]" readonly></td>
            <td>
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteRow(this)">
                    <span class="bi bi-x-circle" style="font-size: 16px"></span>
                </button>
            </td>`;
        poDetail.appendChild(newRow);

        // Tambahkan event listener untuk dropdown baru
        const newKodeBarangDropdown = newRow.querySelector('.kode_barang');
        updateKodeBarang(newKodeBarangDropdown);

        // Tambahkan event listener untuk mengisi nama barang, satuan, harga, dan disc
        newKodeBarangDropdown.addEventListener('change', function () {
            updateRowData(newKodeBarangDropdown);
        });

        // Tambahkan event listener untuk menghitung subtotal saat jumlah terima diubah
        const quantityPoInput = newRow.querySelector('input[name="quantity[]"]');
        quantityPoInput.addEventListener('input', function () {
            calculateValues(newRow);
        });
    });

    // Tambahkan event listener untuk semua dropdown kode barang saat ini
    poDetail.addEventListener('change', function (event) {
        if (event.target.classList.contains('kode_barang')) {
            updateRowData(event.target);
        }
    });

    // Tambahkan event listener untuk menghitung subtotal saat jumlah terima diubah
    poDetail.addEventListener('input', function (event) {
        if (event.target.name === 'quantity[]') {
            const row = event.target.closest('tr');
            calculateValues(row);
        }
    });
});

// Fungsi untuk menghapus baris
function deleteRow(button) {
    const row = button.closest('tr');
    row.remove();
}
</script>
@endpush