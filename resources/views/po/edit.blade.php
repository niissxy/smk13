@extends('admin.admin')
@section('title', 'Ubah Data Purchase Order')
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
                        <li class="breadcrumb-item active" aria-current="page">Ubah Data Purchase Order</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
             
    <section class="section dashboard mx-5">
        <div class="card card-warning card-outline mx-5">
            <div class="card-header">
                @if(session('success'))
                    <script>
                        Swal.fire({
                            title: "Success",
                            text: "{{ session('success') }}",
                            icon: "success"
                        });
                    </script>
                @elseif(session('error'))
                    <script>
                        Swal.fire({
                            title: "Oops...",
                            text: "{{ session('error') }}",
                            icon: "error"
                        });
                    </script>
                @endif

                <div align="right">
                    <a class="btn btn-warning btn-sm" href="{{ url('./po') }}">
                        <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">Back</span>
                    </a>
                </div>
                <div class="card-title">Ubah Data Purchase Order</div>
            </div>

            <form action="{{ route('po.update', $po_header->kode_po) }}" method="POST">
                @method('PUT')
                {{ csrf_field() }}
                <div class="card-body">
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="kode_po">Kode PO</label>
                        <div class="col-sm-4">
                            <input class="form-control @error('kode_po') is-invalid @enderror" name="kode_po" readonly
                                type="text" value="{{ old('kode_po', $po_header->kode_po) }}">
                        </div>
                        <label class="col-sm-2 col-form-label" for="tgl_po">Tanggal PO</label>
                        <div class="col-sm-4">
                            <input class="form-control @error('tgl_po') is-invalid @enderror" name="tgl_po"
                                type="date" value="{{ old('tgl_po', $po_header->tgl_po) }}">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Suplier</label>
                        <div class="col-sm-4">
                            <select class="form-select @error('suplier') is-invalid @enderror" name="suplier" required> 
                                <option value="">-- Ubah Suplier --</option>
                                <option value="suplier1" {{ old('suplier', $po_header->suplier) == 'suplier1' ? 'selected' : '' }}>Suplier 1</option>
                                <option value="suplier2" {{ old('suplier', $po_header->suplier) == 'suplier2' ? 'selected' : '' }}>Suplier 2</option>
                                <option value="suplier3" {{ old('suplier', $po_header->suplier) == 'suplier3' ? 'selected' : '' }}>Suplier 3</option>
                            </select>
                            @error('suplier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <label class="col-sm-2 col-form-label" for="tgl_kirim">Tanggal Kirim</label>
                        <div class="col-sm-4">
                            <input class="form-control @error('tgl_kirim') is-invalid @enderror" 
                                name="tgl_kirim" 
                                id="tgl_kirim"
                                type="{{ old('tgl_kirim', $po_header->tgl_kirim) ? 'date' : 'text' }}" 
                                value="{{ old('tgl_kirim', $po_header->tgl_kirim) }}" 
                                onfocus="this.type='date'" 
                                onblur="if(!this.value) this.type='text'">
                        </div>                                              
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Tipe PO</label>
                        <div class="col-sm-4">
                            <select class="form-select @error('tipe_po') is-invalid @enderror" name="tipe_po" required> 
                                <option value="">-- Ubah Tipe PO --</option>
                                <option value="Normal" {{ old('tipe_po', $po_header->tipe_po) == 'Normal' ? 'selected' : '' }}>Normal</option>
                                <option value="Urgent" {{ old('tipe_po', $po_header->tipe_po) == 'Urgent' ? 'selected' : '' }}>Urgent</option>
                            </select>
                            @error('tipe_po')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <label class="col-sm-2 col-form-label">PIC Terima</label>
                        <div class="col-sm-4">
                            <input type="text" class="form-control" name="pic_terima" value="{{ old('pic_terima', $po_header->pic_terima) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Term Of Payment</label>
                        <div class="col-sm-4">
                            <select class="form-select @error('top') is-invalid @enderror" name="top" required> 
                                <option value="">-- Ubah Term Of Payment --</option>
                                <option value="1 Hari" {{ old('top', $po_header->top) == '1 Hari' ? 'selected' : '' }}>1 Hari</option>
                                <option value="7 Hari" {{ old('top', $po_header->top) == '7 Hari' ? 'selected' : '' }}>7 Hari</option>
                                <option value="14 Hari" {{ old('top', $po_header->top) == '14 Hari' ? 'selected' : '' }}>14 Hari</option>
                                <option value="30 Hari" {{ old('top', $po_header->top) == '30 Hari' ? 'selected' : '' }}>30 Hari</option>
                            </select>
                            @error('top')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <label class="col-sm-2 col-form-label">Tipe TOP</label>
                        <div class="col-sm-4">
                            <select class="form-select @error('tipe_top') is-invalid @enderror" name="tipe_top" required> 
                                <option value="">-- Ubah Tipe Term Of Payment --</option>
                                <option value="Sebelum Terima Barang" {{ old('tipe_top', $po_header->tipe_top) == 'Sebelum Terima Barang' ? 'selected' : '' }}>Sebelum Terima Barang</option>
                                <option value="Setelah Terima Barang" {{ old('tipe_top', $po_header->tipe_top) == 'Setelah Terima Barang' ? 'selected' : '' }}>Setelah Terima Barang</option>
                            </select>
                            @error('tipe_top')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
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
                            @foreach($po_detail as $detail)
                                <tr>
                                    <td>
                                        <input type="text" class="form-control" name="nama_barang[]" value="{{ $detail->nama_barang }}" style="width: 140px;">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" name="satuan[]" value="{{ $detail->satuan }}" style="width: 50px;" readonly>
                                    </td>
                                    <td>
                                        <input type="number" class="form-control" name="qty_po[]" value="{{ $detail->qty_po }}" style="width: 70px;">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control harga_format" style="width: 100px;" readonly>
                                        <input type="hidden" class="harga" name="harga_beli[]" value="{{ $detail->harga_beli }}">
                                    </td>
                                    <td>
                                        <input type="number" class="form-control" name="diskon[]" value="{{ $detail->diskon }}" style="width: 70px;">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control diskon_rp_format" style="width: 100px;" readonly>
                                        <input type="hidden" class="diskon_rp" name="diskon_rp[]" value="{{ $detail->diskon_rp }}">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control subtotal_display" style="width: 120px;" readonly>
                                        <input type="hidden" class="subtotal_raw" name="subtotal[]" value="{{ $detail->subtotal }}">                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-outline-danger btn-sm delete-row">
                                            <span class="bi bi-x-circle"></span>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                           <tr>
                                    <td colspan="6" class="text-end"><strong>Ongkir (Rp) :</strong></td>
                                    <td>
                                        <input type="number" class="form-control ongkir" value="{{ old('ongkir', $po_header->ongkir) }}" required>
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
                    <button type="submit" class="btn btn-warning">Update</button>
                    <a href="{{ url('./po') }}" class="btn btn-secondary float-end">Cancel</a>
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

    // Format number to IDR currency
    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(angka);
    }

    // Initialize currency format display for existing rows
    function initializeExistingRows() {
        document.querySelectorAll('#purchase_order tr').forEach(row => {
            // Format harga display
            const hargaInput = row.querySelector('.harga');
            const hargaFormatInput = row.querySelector('.harga_format');
            if (hargaInput && hargaFormatInput) {
                hargaFormatInput.value = formatRupiah(parseFloat(hargaInput.value) || 0);
            }

            // Format diskon_rp display
            const diskonRpInput = row.querySelector('.diskon_rp');
            const diskonRpFormatInput = row.querySelector('.diskon_rp_format');
            if (diskonRpInput && diskonRpFormatInput) {
                diskonRpFormatInput.value = formatRupiah(parseFloat(diskonRpInput.value) || 0);
            }

            // Format subtotal display
            const subtotalRaw = row.querySelector('.subtotal_raw');
            const subtotalDisplay = row.querySelector('.subtotal_display');
            if (subtotalRaw && subtotalDisplay) {
                subtotalDisplay.value = formatRupiah(parseFloat(subtotalRaw.value) || 0);
            }
            calculateDiscount(row);
        });

        // Format ongkir display
        if (ongkirInput) {
            ongkirInput.value = parseFloat(ongkirInput.value) || 0;
        }

        // Update total after formatting
        updateTotalNominal();
    }

    function calculateDiscount(row) {
        const hargaInput = row.querySelector('input[name="harga_beli[]"]');
        const diskonInput = row.querySelector('input[name="diskon[]"]');
        const diskonRpInput = row.querySelector('input[name="diskon_rp[]"]');
        const diskonRpFormatInput = row.querySelector('.diskon_rp_format');
        const jumlahTerimaInput = row.querySelector('input[name="qty_po[]"]');
        const subtotalRaw = row.querySelector('.subtotal_raw');
        const subtotalDisplay = row.querySelector('.subtotal_display');

        const hargaBeli = parseFloat(hargaInput.value) || 0;
        const diskonPersen = parseFloat(diskonInput.value) || 0;
        const jumlahTerima = parseFloat(jumlahTerimaInput.value) || 0;

        // Calculate discount amount
        const diskonRp = (hargaBeli * (diskonPersen / 100));
        diskonRpInput.value = diskonRp.toFixed(2);
        diskonRpFormatInput.value = formatRupiah(diskonRp);

        // Calculate subtotal after discount
        const subtotal = jumlahTerima * (hargaBeli - diskonRp);
        subtotalRaw.value = subtotal.toFixed(2);
        subtotalDisplay.value = formatRupiah(subtotal);

        updateTotalNominal();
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
    // Event listeners for calculations
    poDetailTable.addEventListener('input', function(event) {
        const row = event.target.closest('tr');
        if (event.target.name === 'qty_po[]' || 
            event.target.name === 'diskon[]' || 
            event.target.name === 'harga_beli[]') {
            calculateDiscount(row);
        }
});

    // Event listener for ongkir updates
    if (ongkirInput) {
        ongkirInput.addEventListener('input', function() {
            updateTotalNominal();
        });
    }

    // Delete row handler
    poDetailTable.addEventListener('click', function(event) {
        if (event.target.classList.contains('delete-row') || 
            event.target.closest('.delete-row')) {
            const row = event.target.closest('tr');
            row.remove();
            updateTotalNominal();
        }
    });

    // Initialize formatting when page loads
    initializeExistingRows();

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

    });
</script>