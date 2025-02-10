@extends('admin.admin')
@section('title', 'Edit Data Distribusi')
@section('content')

<main id="main" class="main">  
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Edit Data Distribusi</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Edit Data Distribusi</li>
                </ol>
            </div>
        </div>
    </div>

    <section class="section dashboard mx-5">
        <div class="card card-warning card-outline mx-5">
            <div class="card-header">
                <a class="btn btn-warning btn-sm" href="{{ url('./distribusi') }}">
                    <span class="bi bi-arrow-left-circle-fill"> Back</span>
                </a>
            </div>

            <form action="{{ url('distribusi/' . $distribusiHeader->kode) }}" method="post" id="distribusiForm">
                @csrf
                @method('PUT')

                <!-- distribusi Header -->
                <div class="card-body">
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Tanggal</label>
                        <div class="col-sm-10">
                            <input class="form-control" name="tanggal" type="date" value="{{ $distribusiHeader->tanggal }}" required>
                        </div>
                    </div> 

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Gudang Asal</label>
                        <div class="col-sm-10">
                            {{-- <select class="form-select" name="gudang_asal" required>
                                <option value="">-- Pilih Gudang --</option>
                                @foreach(['gudang' => 'Gudang Utama', 'gudang1' => 'Gudang 1', 'gudang2' => 'Gudang 2', 'gudang3' => 'Gudang 3'] as $key => $value)
                                    <option value="{{ $key }}" {{ $distribusiHeader->gudang_asal == $key ? 'selected' : '' }}>{{ $value }}</option>
                                @endforeach
                            </select> --}}

                            <select class="form-select" required disabled>
                                <option value="{{ $distribusiHeader->gudang_asal }}">{{ $gudangList[$distribusiHeader->gudang_asal] }}</option>
                            </select>
                            <input type="hidden" name="gudang_asal" value="{{ $distribusiHeader->gudang_asal }}">
                            
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Gudang Tujuan</label>
                        <div class="col-sm-10">
                            {{-- <select class="form-select" name="gudang_tujuan" required>
                                <option value="">-- Pilih Gudang --</option>
                                @foreach(['gudang' => 'Gudang Utama', 'gudang1' => 'Gudang 1', 'gudang2' => 'Gudang 2', 'gudang3' => 'Gudang 3'] as $key => $value)
                                    <option value="{{ $key }}" {{ $distribusiHeader->gudang_tujuan == $key ? 'selected' : '' }}>{{ $value }}</option>
                                @endforeach
                            </select> --}}

                            <select class="form-select" required disabled>
                                <option value="{{ $distribusiHeader->gudang_tujuan }}">{{ $gudangList[$distribusiHeader->gudang_tujuan] }}</option>
                            </select>
                            <input type="hidden" name="gudang_tujuan" value="{{ $distribusiHeader->gudang_tujuan }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Keterangan</label>
                        <div class="col-sm-10">
                            <input class="form-control" name="keterangan_header" type="text" value="{{ $distribusiHeader->keterangan_header }}">
                        </div>
                    </div>
                </div>

                <div class="card-body table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Stok</th>
                                <th>Quantity</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="distribusi_detail">
                            @foreach($distribusiHeader->distribusiDetail as $detail)
                            <tr>
                                <td>
                                    <input type="hidden" name="kode_barang[]" value="{{ $detail->kode_barang }}">
                                    {{ $detail->kode_barang }}
                                </td>
                                <td>{{ $detail->nama_barang }}</td>
                                <td>
                                    <input type="text" class="form-control" name="stok[]" 
                                        value="{{ $stokData[$detail->kode_barang]->stok ?? 0 }}" readonly>
                                </td>                                                             
                                <td>
                                    <input type="number" 
                                        name="quantity[]" 
                                        value="{{ old('quantity.' . $detail->kode, $detail->quantity) }}" 
                                        class="form-control quantity"
                                        required>
                                </td>
                                <td>
                                    <input type="text" 
                                        name="keterangan[]" 
                                        value="{{ old('keterangan.' . $detail->kode, $detail->keterangan) }}" 
                                        class="form-control">
                                </td>
                                <td>
                                    <button type="button" class="btn btn-outline-danger btn-sm delete-row-btn">
                                        <span class="bi bi-x-circle"></span>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Save Button -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-success">Save</button>
                </div>
            </form>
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

</table>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const distribusiDetail = document.getElementById('distribusi_detail');
        const gudangAsalSelect = document.querySelector('select[name="gudang_asal"]');

        function getSelectedItems() {
            return Array.from(document.querySelectorAll('select[name="nama_barang[]"]'))
                .map(select => select.value)
                .filter(value => value !== "");
        }

        function updateDropdownOptions() {
            const selectedItems = getSelectedItems();
            const currentGudang = gudangAsalSelect.value;
            const currentStockData = stokData[currentGudang] || [];

            document.querySelectorAll('select[name="nama_barang[]"]').forEach(select => {
                const currentSelection = select.value;
                select.innerHTML = '<option value="">-- Pilih Nama Barang --</option>';

                currentStockData.forEach(item => {
                    // Keep the current selection, prevent duplicates
                    if (!selectedItems.includes(item.nama_barang) || item.nama_barang === currentSelection) {
                        select.innerHTML += `
                            <option value="${item.nama_barang}" 
                                    data-kode="${item.kode_barang}" 
                                    data-stok="${item.stok}"
                                    ${item.nama_barang === currentSelection ? 'selected' : ''}>
                                ${item.nama_barang}
                            </option>`;
                    }
                });

                // Set the correct stock value after dropdown update
                const row = select.closest('tr');
                const selectedOption = select.querySelector(`option[value="${currentSelection}"]`);
                if (selectedOption) {
                    row.querySelector('input[name="stok[]"]').value = selectedOption.getAttribute('data-stok') || 0;
                    row.querySelector('input[name="kode_barang[]"]').value = selectedOption.getAttribute('data-kode');
                    
                    const quantityInput = row.querySelector('input[name="quantity[]"]');
                    if (quantityInput) {
                        quantityInput.max = selectedOption.getAttribute('data-stok') || 0;
                    }
                }
            });
        }

        // Ensure stock values are set on page load for editing
        function initializeEditForm() {
            document.querySelectorAll('select[name="nama_barang[]"]').forEach(select => {
                const selectedOption = select.selectedOptions[0];
                if (!selectedOption) return;

                const row = select.closest('tr');
                row.querySelector('input[name="stok[]"]').value = selectedOption.getAttribute('data-stok') || 0;
                row.querySelector('input[name="kode_barang[]"]').value = selectedOption.getAttribute('data-kode');
                
                const quantityInput = row.querySelector('input[name="quantity[]"]');
                if (quantityInput) {
                    quantityInput.max = selectedOption.getAttribute('data-stok') || 0;
                }
            });
        }

        // Update dropdown options when warehouse changes
        gudangAsalSelect.addEventListener('change', function() {
            updateDropdownOptions();
        });

        // When item selection changes, update stock and item code
        distribusiDetail.addEventListener('change', function(event) {
            if (event.target && event.target.name === 'nama_barang[]') {
                const selectedOption = event.target.selectedOptions[0];
                if (!selectedOption) return;

                const row = event.target.closest('tr');
                row.querySelector('input[name="stok[]"]').value = selectedOption.getAttribute('data-stok') || 0;
                row.querySelector('input[name="kode_barang[]"]').value = selectedOption.getAttribute('data-kode');

                const quantityInput = row.querySelector('input[name="quantity[]"]');
                if (quantityInput) {
                    quantityInput.max = selectedOption.getAttribute('data-stok') || 0;
                }

                updateDropdownOptions();
            }
        });

        // Initialize stock values when editing an entry
        initializeEditForm();
    });
</script>


    
@endpush
