
@extends('admin.admin')
@section('title', 'Data distribusi')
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
                                <li class="breadcrumb-item active" aria-current="page">Tambah Data distribusi</li>
                            </ol>
                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
</div>
             
    <section  class="section dashboard mx-5">
        <div class="card card-warning card-outline mx-5"> <!--begin::Header-->
            <div class="card-header">
                <td>
                    <div align="right"><a class="btn btn-warning btn-sm" href="{{ url('./distribusi') }}">
                        <span class="bi bi-arrow-left-circle-fill" style="font-size:16px">Back</span></a>
                    </div>
                </td>
                <div class="card-title">Tambah Data distribusi</div>
            </div> <!--end::Header--> <!--begin::Form-->

            <form action="{{ url('distribusi') }}" enctype="multipart/form-data" method="post"><!--begin::Body-->
                    

        <div class="col-12">
            <div class="card recent-sales overflow-auto">
                <div class="card-body">
                    
                    <form action="{{ url('distribusi') }}" enctype="multipart/form-data" method="post">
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
                                <option value="gudang" {{ old('gudang_asal') == 'gudang' ? 'selected' : '' }}>Gudang Utama</option>
                                <option value="gudang1" {{ old('gudang_asal') == 'gudang1' ? 'selected' : '' }}>Gudang 1</option>
                                <option value="gudang2" {{ old('gudang_asal') == 'gudang2' ? 'selected' : '' }}>Gudang 2</option>
                                <option value="gudang3" {{ old('gudang_asal') == 'gudang3' ? 'selected' : '' }}>Gudang 3</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="gudang_tujuan">Gudang Tujuan</label>
                        <div class="col-sm-10">
                            <select class="form-select" name="gudang_tujuan" id="gudang_tujuan">
                                <option value="">-- Pilih Gudang --</option>
                                <option value="gudang" {{ old('gudang_tujuan') == 'gudang' ? 'selected' : '' }}>Gudang Utama</option>
                                <option value="gudang1" {{ old('gudang_tujuan') == 'gudang1' ? 'selected' : '' }}>Gudang 1</option>
                                <option value="gudang2" {{ old('gudang_tujuan') == 'gudang2' ? 'selected' : '' }}>Gudang 2</option>
                                <option value="gudang3" {{ old('gudang_tujuan') == 'gudang3' ? 'selected' : '' }}>Gudang 3</option>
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
                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">Save</button>
                </div>
                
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
                            <th>Barang</th>
                            <th>Kode Barang</th>
                            <th>Stok</th>
                            <th>Quantity</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody id="distribusi_detail">
                        <tr>
                            {{-- <td>
                                <select name="nama_barang[]" class="form-control">
                                    <option value="">-- Pilih Nama Barang --</option>
                                    @foreach ($barang as $item)
                                        <option value="{{ $item->nama_barang }}" data-kode="{{ $item->kode_barang }}" data-stok="{{ $item->stok }}">
                                            {{ $item->nama_barang }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="text" class="form-control" name="kode_barang[]" readonly>
                            </td>
                            <td>
                                <input type="text" class="form-control" name="stok[]" readonly>
                            </td>
                            <td><input type="number" class="form-control" name="quantity[]" min="1"></td>
                            <td><input type="text" class="form-control" name="keterangan[]"></td>
                            <td>
                                <button type="button" class="btn btn-outline-danger btn-sm delete-row-btn">
                                    <span class="bi bi-x-circle" style="font-size: 16px"></span>
                                </button>
                            </td> --}}
                        </tr>
                    </tbody>
                </table>                            
                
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
    const distribusiDetail = document.getElementById('distribusi_detail');
    const gudangAsalSelect = document.querySelector('select[name="gudang_asal"]');

    // Stock data from PHP
    const stokData = {!! json_encode([
        'gudang' => $stokGudang,
        'gudang1' => $stokGudang1,
        'gudang2' => $stokGudang2,
        'gudang3' => $stokGudang3
    ]) !!};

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
                // Only show item if it's either the current selection or not selected in any other dropdown
                if (!selectedItems.includes(item.nama_barang) || item.nama_barang === currentSelection) {
                    select.innerHTML += `
                        <option value="${item.nama_barang}" 
                                data-kode="${item.kode_barang}" 
                                data-stok="${item.stok}">
                            ${item.nama_barang}
                        </option>`;
                }
            });

            select.value = currentSelection;

            // Update related fields if there's a current selection
            if (currentSelection) {
                const row = select.closest('tr');
                const selectedOption = select.querySelector(`option[value="${currentSelection}"]`);
                if (selectedOption) {
                    const stokBarang = selectedOption.getAttribute('data-stok') || 0;
                    const kodeBarang = selectedOption.getAttribute('data-kode');
                    
                    row.querySelector('input[name="stok[]"]').value = stokBarang;
                    row.querySelector('input[name="kode_barang[]"]').value = kodeBarang;
                    
                    const quantityInput = row.querySelector('input[name="quantity[]"]');
                    if (quantityInput) {
                        quantityInput.max = stokBarang;
                        if (parseInt(quantityInput.value) > parseInt(stokBarang)) {
                            quantityInput.value = '';
                        }
                    }
                }
            }
        });
    }

    // Add event listener for warehouse change
    gudangAsalSelect.addEventListener('change', function() {
        updateDropdownOptions();
    });

    // Add event listener for new item selection
    distribusiDetail.addEventListener('change', function(event) {
        if (event.target && event.target.name === 'nama_barang[]') {
            const selectedOption = event.target.selectedOptions[0];
            if (!selectedOption) return;

            const row = event.target.closest('tr');
            const kodeBarang = selectedOption.getAttribute('data-kode');
            const stokBarang = selectedOption.getAttribute('data-stok') || 0;

            row.querySelector('input[name="stok[]"]').value = stokBarang;
            row.querySelector('input[name="kode_barang[]"]').value = kodeBarang;

            const quantityInput = row.querySelector('input[name="quantity[]"]');
            if (quantityInput) {
                quantityInput.max = stokBarang;
                if (parseInt(quantityInput.value) > parseInt(stokBarang)) {
                    quantityInput.value = '';
                }
            }

            updateDropdownOptions();
        }
    });

    // Handle delete row functionality
    document.querySelectorAll('.delete-row-btn').forEach(button => {
        button.addEventListener('click', function() {
            if (distribusiDetail.children.length > 1) {
                this.closest('tr').remove();
                updateDropdownOptions();
            } else {
                alert('Minimal harus ada satu item');
            }
        });
    });

    // Add new row button functionality
    const addRowBtn = document.getElementById('addRow');
    if (addRowBtn) {
        addRowBtn.addEventListener('click', function() {
            const currentGudang = gudangAsalSelect.value;
            const currentStockData = stokData[currentGudang] || [];
            const selectedItems = getSelectedItems();
            
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td>
                    <select name="nama_barang[]" class="form-control">
                        <option value="">-- Pilih Nama Barang --</option>
                        ${currentStockData
                            .filter(item => !selectedItems.includes(item.nama_barang))
                            .map(item => `
                                <option value="${item.nama_barang}" 
                                        data-kode="${item.kode_barang}" 
                                        data-stok="${item.stok}">
                                    ${item.nama_barang}
                                </option>
                            `).join('')}
                    </select>
                </td>
                <td>
                    <input type="text" class="form-control" name="kode_barang[]" readonly>
                </td>
                <td>
                    <input type="text" class="form-control" name="stok[]" readonly>
                </td>
                <td>
                    <input type="number" class="form-control" name="quantity[]" min="1">
                </td>
                <td>
                    <input type="text" class="form-control" name="keterangan[]">
                </td>
                <td>
                    <button type="button" class="btn btn-outline-danger btn-sm delete-row-btn">
                        <span class="bi bi-x-circle"></span>
                    </button>
                </td>`;

            distribusiDetail.appendChild(newRow);

            newRow.querySelector('.delete-row-btn').addEventListener('click', function() {
                newRow.remove();
                updateDropdownOptions();
            });
        });
    }

    // Form validation
    document.getElementById('distribusiForm').addEventListener('submit', function(e) {
        const gudangAsal = gudangAsalSelect.value;
        const gudangTujuan = document.querySelector('select[name="gudang_tujuan"]').value;
        
        if (gudangAsal === gudangTujuan) {
            e.preventDefault();
            alert('Gudang asal dan tujuan tidak boleh sama');
            return false;
        }

        const quantities = document.querySelectorAll('input[name="quantity[]"]');
        let valid = true;

        quantities.forEach(input => {
            const quantity = parseInt(input.value);
            const stok = parseInt(input.closest('tr').querySelector('input[name="stok[]"]').value);
            
            if (!quantity || quantity < 1) {
                e.preventDefault();
                alert('Semua quantity harus diisi dan minimal 1');
                valid = false;
                return;
            }
            
            if (quantity > stok) {
                e.preventDefault();
                alert('Quantity tidak boleh melebihi stok yang tersedia');
                valid = false;
                return;
            }
        });

        return valid;
    });

    // Initialize dropdowns with current data
    updateDropdownOptions();
});
    </script>
    
    