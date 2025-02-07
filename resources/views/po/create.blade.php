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
                                <input class="form-control @error('kode_po') is-invalid @enderror" name="kode_po"
                                    id="kode_po" required maxlength="10" type="text" value="{{ $kodePo }}"
                                    readonly>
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
                                    id="tgl_kirim" type="{{ old('tgl_kirim') ? 'date' : '' }}"
                                    value="{{ old('tgl_kirim') ?? '' }}" onfocus="this.type='date'"
                                    onblur="if(!this.value) this.type='';">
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
                                    <td colspan="6" class="text-end"><strong>Ongkir (Rp) :</strong></td>
                                    <td>
                                        <input type="number" class="form-control ongkir" value="0" required>
                                        <input type="hidden" class="ongkir_raw" name="ongkir" value="0">
                                        <!-- Untuk dikirim ke database -->
                                    </td>
                                    <td></td>
                                </tr>

                                <!-- Total -->
                                <tr>
                                    <td colspan="6" class="text-end"><strong>Total :</strong></td>
                                    <td>
                                        <input type="text" class="form-control total_display" readonly>
                                        <input type="hidden" class="total_raw" name="total" readonly>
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
        const suplierSelect = document.getElementById('suplier');
        const poDetailTable = document.getElementById('purchase_order');
        const ongkirInput = document.querySelector('.ongkir');
        const ongkirHidden = document.querySelector('.ongkir_raw');

        // Barang items data passed from the server
        const barangData = @json($barangItems);

        // Function to update 'nama_barang' dropdown
        function updateNamaBarangDropdown(selectElement) {
            selectElement.innerHTML = '<option value="">Pilih Barang</option>';

            barangData.forEach(item => {
                const option = document.createElement('option');
                option.value = item.nama_barang;
                option.textContent = `${item.nama_barang} - ${item.harga_beli}`;
                selectElement.appendChild(option);
            });
        }

        function calculateDiscount(row) {
            // Ambil semua input yang diperlukan
            const hargaInput = row.querySelector('input[name="harga_beli[]"]');
            const hargaFormatInput = row.querySelector('.harga_format');
            const diskonInput = row.querySelector('input[name="diskon[]"]');
            const diskonRpInput = row.querySelector('input[name="diskon_rp[]"]');
            const diskonRpFormatInput = row.querySelector('.diskon_rp_format');
            const quantityInput = row.querySelector('input[name="qty_po[]"]');
            const subtotalInput = row.querySelector('input[name="subtotal[]"]');
            const subtotalDisplay = row.querySelector('.subtotal_display');

            // Ambil nilai-nilai dari input
            const hargaBeli = parseFloat(hargaInput.value) || 0;
            const diskonPersen = parseFloat(diskonInput.value) || 0;
            const quantity = parseFloat(quantityInput.value) || 0;

            // Hitung diskon nominal
            const diskonRp = (hargaBeli * (diskonPersen / 100));
            diskonRpInput.value = diskonRp.toFixed(2);

            // Format tampilan diskon nominal
            diskonRpFormatInput.value = formatRupiah(diskonRp);

            // Hitung subtotal: (harga - diskon_rp) * quantity
            const hargaSetelahDiskon = hargaBeli - diskonRp;
            const subtotal = hargaSetelahDiskon * quantity;

            // Update nilai subtotal
            subtotalInput.value = subtotal.toFixed(2);
            subtotalDisplay.value = formatRupiah(subtotal);

            // Update total keseluruhan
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
            document.querySelectorAll('input[name="subtotal[]"]').forEach(input => {
                totalNominal += parseFloat(input.value) || 0;
            });

            // Ambil nilai ongkir
            const ongkirInput = document.querySelector('.ongkir');
            const ongkirHidden = document.querySelector('.ongkir_raw');
            let ongkir = parseFloat(ongkirHidden.value) || 0;

            // Hitung total akhir
            let total = totalNominal + ongkir;

            // Update input total
            document.querySelector('.total_raw').value = total.toFixed(2);
            document.querySelector('.total_display').value = formatRupiah(total);
        }

        document.querySelector('form').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent default form submission

            let isValid = true;
            const namaBarangInputs = document.querySelectorAll('.nama-barang');

            // Array to store AJAX promises for each nama_barang validation
            const validationPromises = [];

            namaBarangInputs.forEach(input => {
                const namaBarang = input.value;
                if (namaBarang === "") return; // Skip empty selects

                const promise = new Promise((resolve, reject) => {
                    fetch(
                            `/check-barang?nama_barang=${namaBarang}`
                        ) // Create a route for this
                        .then(response => response.json())
                        .then(data => {
                            if (data.exists) {
                                resolve(); // Valid
                            } else {
                                input.classList.add(
                                    'is-invalid'); // Add Bootstrap's invalid class
                                isValid = false;
                                reject(); // Invalid
                            }
                        })
                        .catch(error => {
                            console.error("Error checking barang:", error);
                            isValid = false;
                            reject();
                        });
                });
                validationPromises.push(promise);
            });


            Promise.all(validationPromises).then(() => {
                if (isValid) {
                    // All validations passed, proceed with form submission
                    this.submit(); // 'this' refers to the form
                } else {
                    // Display a general error message or handle individual errors
                    alert("Terdapat barang yang tidak valid. Silakan periksa kembali.");
                }
            });
        });


        // Pastikan saat form di-submit, nilai hidden terupdate
        document.querySelector('form').addEventListener('submit', function() {
            ongkirHidden.value = ongkirInput.value || 0;
        });

        // Inisialisasi awal
        ongkirHidden.value = ongkirInput.value || 0;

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
            const row = event.target.closest('tr');

            // Hitung ulang jika input adalah qty, harga, atau diskon
            if (event.target.name === 'qty_po[]' ||
                event.target.name === 'harga_beli[]' ||
                event.target.name === 'diskon[]') {
                calculateDiscount(row);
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
            const row = selectElement.closest('tr');
            const satuanInput = row.querySelector('.satuan');
            const hargaFormatInput = row.querySelector('.harga_format');
            const hargaInput = row.querySelector('.harga');
            const diskonInput = row.querySelector('.diskon');
            const diskonRpFormatInput = row.querySelector('.diskon_rp_format');
            const diskonRpInput = row.querySelector('.diskon_rp');
            const quantityInput = row.querySelector('.qty_po');

            const selectedItemData = barangData.find(item => item.nama_barang === selectedItem);
            if (selectedItemData) {
                let harga = selectedItemData.harga_beli || 0;
                hargaInput.value = harga; // Simpan angka asli
                hargaFormatInput.value = 'Rp ' + parseFloat(harga).toLocaleString('id-ID');
                satuanInput.value = selectedItemData.satuan || '';
                diskonInput.value = ''; // Reset diskon, akan diinput manual
                quantityInput.value = ''; // Reset quantity
                diskonRpFormatInput.value = ''; // Reset diskon Rp
                diskonRpInput.value = ''; // Reset diskon Rp
            } else {
                satuanInput.value = '';
                hargaInput.value = '';
                hargaFormatInput.value = '';
                quantityInput.value = '';
                diskonInput.value = '';
                diskonRpFormatInput.value = '';
                diskonRpInput.value = '';
                row.querySelector('input[name="subtotal[]"]').value = '';
            }
        }

        // Handle add row functionality
        document.getElementById('addRow').addEventListener('click', function() {
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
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
            <input type="number" class="form-control diskon" style="width: 70px;" name="diskon[]" required min="0" max="100">
        </td>
        <td>
            <input type="text" class="form-control diskon_rp_format" style="width: 100px;" readonly>
            <input type="hidden" class="diskon_rp" name="diskon_rp[]">
        </td>
        <td>
            <input type="text" class="form-control subtotal_display" style="width: 120px;" readonly>
            <input type="hidden" class="subtotal_raw" name="subtotal[]" value="0">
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
            updateNamaBarangDropdown(newNamaBarangDropdown);

            newNamaBarangDropdown.addEventListener('change', function() {
                updateRowData(newNamaBarangDropdown);
            });

            // Add event listener for the delete button
            newRow.querySelector('.delete-row').addEventListener('click', function() {
                newRow.remove();
                updateTotalNominal();
            });

            // Tambahkan event listener untuk menghitung diskon
            const diskonInput = newRow.querySelector('input[name="diskon[]"]');
            const jumlahTerimaInput = newRow.querySelector('input[name="qty_po[]"]');

            diskonInput.addEventListener('input', function() {
                calculateDiscount(newRow);
            });

            jumlahTerimaInput.addEventListener('input', function() {
                calculateDiscount(newRow);
            });
        });

        // Initial setup: update dropdowns
        const kodeBarangDropdowns = poDetailTable.querySelectorAll('.nama-barang');
        kodeBarangDropdowns.forEach(dropdown => {
            updateNamaBarangDropdown(dropdown);
        });
    });
</script>
