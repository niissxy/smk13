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

                <form action="{{ url('po') }}" enctype="multipart/form-data" method="post">
                    {{ csrf_field() }}
                    <div class="card-body">
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="kode_po">Kode PO</label>
                            <div class="col-sm-4">
                                <input class="form-control @error('kode_po') is-invalid @enderror" name="kode_po" id="kode_po" required
                                    maxlength="10" type="text" value="{{ $kodePo }}" readonly>
                                @error('kode_po')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <label class="col-sm-2 col-form-label" for="tgl_po">Tanggal PO</label>
                            <div class="col-sm-4">
                                <input class="form-control @error('tgl_po') is-invalid @enderror" name="tgl_po" required
                                    type="date" value="{{ old('tgl_po', date('Y-m-d')) }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="suplier">Suplier</label>
                            <div class="col-sm-4">
                                <select id="suplier" class="form-select" name="suplier" id="suplier">
                                    <option value="">-- Pilih Suplier --</option>
                                    <option value="suplier1">Suplier 1</option>
                                    <option value="suplier2">Suplier 2</option>
                                    <option value="suplier3">Suplier 3</option>
                                </select>
                            </div>
                            <label class="col-sm-2 col-form-label" for="tgl_kirim">Tanggal Kirim</label>
                            <div class="col-sm-4">
                                <input class="form-control @error('tgl_kirim') is-invalid @enderror" name="tgl_kirim"
                                    required type="date">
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
                                <input type="text" class="form-control" name="pic_terima"
                                    value="{{ old('pic_terima') }}">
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
                                    <th>Qty PO</th>
                                    <th>Harga</th>
                                    <th>Disc %</th>
                                    <th>Disc Nominal</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="purchase_order">
                                <tr>

                                </tr>
                            </tbody>
                            <tfoot>
                                <!-- Input Ongkir -->
                                <tr>
                                    <td colspan="7" class="text-end"><strong>Ongkir :</strong></td>
                                    <td>
                                        <input type="number" class="form-control ongkir" value="0" required>
                                        <input type="hidden" class="ongkir_raw" name="ongkir" value="0">
                                        <!-- Untuk dikirim ke database -->
                                    </td>
                                    <td></td>
                                </tr>

                                <!-- Total -->
                                <tr>
                                    <td colspan="7" class="text-end"><strong>Total :</strong></td>
                                    <td>
                                        <input type="text" class="form-control total_display" readonly>
                                        <!-- Tampilan -->
                                        <input type="hidden" class="total_raw" name="total" readonly>
                                        <!-- Untuk dikirim ke database -->
                                    </td>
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
    document.addEventListener('DOMContentLoaded', function() {
        const suplierSelect = document.getElementById('suplier'); // Supplier dropdown
        const poDetailTable = document.getElementById('purchase_order'); // Table body for purchase order rows
        const ongkirInput = document.querySelector('.ongkir');
        const ongkirHidden = document.querySelector('.ongkir_raw');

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
                    option.textContent = `${item.nama_barang} - ${item.harga_beli} `;
                    selectElement.appendChild(option);
                });
            }
        }

        function calculateValues(row) {
            const hargaInput = row.querySelector('input[name="harga_beli[]"]');
            const diskonInput = row.querySelector('input[name="diskon[]"]');
            const diskonRpInput = row.querySelector('input[name="diskon_rp[]"]');
            const jumlahTerimaInput = row.querySelector('input[name="qty_po[]"]');
            const subtotalInput = row.querySelector('input[name="subtotal[]"]');
            const subtotalDisplay = row.querySelector('.subtotal_display');

            const hargaBeli = parseFloat(hargaInput.value) || 0;
            const diskonPersen = parseFloat(diskonInput.value) || 0;
            const jumlahTerima = parseFloat(jumlahTerimaInput.value) || 0;

            const diskonRp = (hargaBeli * (diskonPersen / 100)).toFixed(2);
            diskonRpInput.value = diskonRp;

            const subtotal = (jumlahTerima * (hargaBeli - diskonRp)).toFixed(2);
            subtotalInput.value = subtotal;

            subtotalDisplay.value = formatRupiah(subtotal);

            updateTotalNominal();
        }

        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(angka);
        }

        function updateTotalNominal() {
            let totalNominal = 0;

            // Hitung total dari subtotal
            document.querySelectorAll('.subtotal_raw').forEach(input => {
                totalNominal += parseFloat(input.value) || 0;
            });

            // Ambil nilai ongkir
            let ongkir = parseFloat(ongkirHidden.value) || 0;
            let total = totalNominal + ongkir;

            // Update input total
            document.querySelector('.total_raw').value = total;
            document.querySelector('.total_display').value = formatRupiah(total);
        }

        // Pastikan saat form di-submit, nilai hidden terupdate
        document.querySelector('form').addEventListener('submit', function() {
            ongkirHidden.value = ongkirInput.value || 0;
        });

        // Inisialisasi awal
        ongkirHidden.value = ongkirInput.value || 0;

        // Fungsi untuk menangani input angka
        function handleInputNumber(inputSelector, hiddenSelector) {
            let inputElement = document.querySelector(inputSelector);
            let hiddenElement = document.querySelector(hiddenSelector);

            inputElement.addEventListener('input', function() {
                // Ambil nilai dari input number dan simpan di hidden input
                let rawValue = this.value;
                hiddenElement.value = rawValue || 0;

                // Update total nominal setelah perubahan
                updateTotalNominal();
            });

            // Set nilai saat halaman dimuat
            let rawValue = parseFloat(hiddenElement.value) || 0;
            inputElement.value = rawValue;
        }

        // Jalankan script saat halaman selesai dimuat
        ongkirInput.addEventListener('input', function() {
            // Ambil nilai numerik dari input
            let rawValue = parseFloat(this.value) || 0;

            // Update hidden input dengan nilai numerik
            ongkirHidden.value = rawValue;

            // Perbarui total nominal
            updateTotalNominal();
        });


        poDetailTable.addEventListener('input', function(event) {
            if (event.target.name === 'qty_po[]' || event.target.name === 'ongkir[]') {
                const row = event.target.closest('tr');
                calculateValues(row); // Recalculate row values on quantity or ongkir change
            }
        });

        poDetailTable.addEventListener('click', function(event) {
            if (event.target.classList.contains('delete-row')) {
                const row = event.target.closest('tr');
                row.remove();
                updateTotalNominal(); // Update total after row removal
            }
        });

        // Function to handle row data update
        function updateRowData(selectElement) {
            const selectedItem = selectElement.value;
            const selectedSuplier = suplierSelect.value;
            const row = selectElement.closest('tr');
            const satuanInput = row.querySelector('.satuan');
            const hargaFormatInput = document.querySelector('.harga_format');
            const hargaInput = row.querySelector('.harga');
            const diskonInput = row.querySelector('.diskon');
            const diskonRpFormatInput = row.querySelector('.diskon_rp_format'); // Format tampilan
            const diskonRpInput = row.querySelector('.diskon_rp');
            const quantityInput = row.querySelector('.qty_po');

            if (suplierData[selectedSuplier]) {
                const selectedItemData = suplierData[selectedSuplier].find(item => item.nama_barang ===
                    selectedItem);
                if (selectedItemData) {
                    let harga = selectedItemData.harga_beli || 0;
                    hargaInput.value = harga; // Simpan angka asli
                    hargaFormatInput.value = 'Rp ' + parseFloat(harga).toLocaleString('id-ID');
                    diskonInput.value = selectedItemData.diskon || '';
                    satuanInput.value = selectedItemData.satuan || '';
                    let diskonPersen = parseFloat(selectedItemData.diskon) || 0;
                    let diskonRp = (harga * (diskonPersen / 100)).toFixed(2); // Hitung diskon dalam Rp

                    diskonInput.value = diskonPersen; // Simpan angka asli diskon %
                    diskonRpInput.value = diskonRp; // Simpan angka asli diskon Rp (tanpa format)
                    diskonRpFormatInput.value = 'Rp ' + parseFloat(diskonRp).toLocaleString(
                        'id-ID'); // Format tampilan diskon Rp
                    quantityInput.value = ''; // Reset quantity
                    calculateValues(row);
                } else {
                    satuanInput.value = '';
                    hargaInput.value = '';
                    hargaFormatInput.value = '';
                    quantityInput.value = '';
                    diskonInput.value = '';
                    diskonRpFormatInput.value = '';
                    diskonRpInput.value = '';
                    row.querySelector('input[name="subtotal[]"]').value = '';
                    row.querySelector('input[name="total[]"]').value = '';
                }
            }
        }

        // Handle add row functionality
        document.getElementById('addRow').addEventListener('click', function() {
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
            <td>
                <input type="text" class="form-control kode-pr" style="width: 110px;" name="kode_pr[]">
            </td>
            <td>
                <select class="form-select nama-barang" style="width: 140px;" name="nama_barang[]" required>
                    <option value="">Pilih Barang</option>
                </select>
            </td>
            <td>
                <input type="text" class="form-control satuan" style="width: 50px;" name="satuan[]" readonly>
            </td>
            <td>
                <input type="number" class="form-control qty" style="width: 70px;" name="qty_po[]" required>
            </td>
            <td>
            <input type="text" class="form-control harga_format" style="width: 100px;" readonly>
                <input type="hidden" class="harga" name="harga_beli[]">
            </td>
            <td>
                <input type="number" class="form-control diskon" style="width: 70px;" name="diskon[]" readonly>
            </td>
            <td>
                <input type="text" class="form-control diskon_rp_format" style="width: 100px;" readonly>
                <input type="hidden" class="diskon_rp" name="diskon_rp[]">
            </td>
          <td>
            <input type="text" class="form-control subtotal_display" style="width: 120px;" readonly>
            <input type="hidden" class="subtotal_raw" name="subtotal[]" value="0"> <!-- Untuk dikirim ke database -->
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

            newNamaBarangDropdown.addEventListener('change', function() {
                updateRowData(newNamaBarangDropdown);
            });

            // Add event listener for the delete button
            newRow.querySelector('.delete-row').addEventListener('click', function() {
                newRow.remove();
                updateTotalNominal(); // Update total after row removal
            });

            const jumlahTerimaInput = newRow.querySelector('input[name="qty_po[]"]');
            jumlahTerimaInput.addEventListener('input', function() {
                calculateValues(newRow);
            });
        });

        // Handle supplier change
        suplierSelect.addEventListener('change', function() {
            const kodeBarangDropdowns = poDetailTable.querySelectorAll('.nama-barang');
            kodeBarangDropdowns.forEach(dropdown => {
                updateNamaBarangDropdown(
                    dropdown); // Update all dropdowns based on selected supplier
            });
        });

        // Initial setup: update existing rows
        const kodeBarangDropdowns = poDetailTable.querySelectorAll('.nama-barang');
        kodeBarangDropdowns.forEach(dropdown => {
            updateNamaBarangDropdown(dropdown);
        });
    });
</script>
