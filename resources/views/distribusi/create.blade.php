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
                    <!-- <div class="card-body">
                            <div class="row mb-3"> <label for="name" class="col-sm-2 col-form-label">Id Jenis</label>
                                <div class="col-sm-10"> 
                                    <input autofocus
                                        class="form-control @error('kode_distribusi') is-invalid @enderror"
                                        name="kode_distribusi" required type="text"
                                        value="{{ old('kode_distribusi') }}"> </div>
                    </div> -->

                    <div class="col-12">
                        <div class="card recent-sales overflow-auto">
                            <div class="card-body">
                                
                                <form action="{{ url('distribusi') }}" enctype="multipart/form-data" method="post">
                                {{ csrf_field() }}
                                <p>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="kode">Kode</label>
                                    <div class="col-sm-10">
                                        <input autofocus
                                            class="form-control @error('kode') is-invalid @enderror"
                                            name="kode" required type="text"
                                            value="{{ old('kode') }}">
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="tanggal">Tanggal</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('tanggal') is-invalid @enderror"
                                                name="tanggal" required type="date"
                                                value="{{ old('tanggal') }}">
                                        </div>
                                </div> 

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="gudang_asal">Gudang Asal</label>
                                    <div class="col-sm-10">
                                        <select class="form-select" name="gudang_asal" id="gudang_asal">
                                            <option value="">-- Pilih Gudang --</option>
                                            <option value="gudang1">Gudang 1</option>
                                            <option value="gudang2">Gudang 2</option>
                                            <option value="gudang3">Gudang 3</option>
                                        </select>
                                    </div>
                                </div>
                                

                                {{-- <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="customer_name">Customer</label>
                                    <div class="col-sm-10">
                                        <select class="form-control" id="customer_name" name="customer_name" required>
                                            <option value="">Pilih Customer</option>
                                            @foreach ($satuan as $item)
                                                <option value="{{ $item->customer_name }}">
                                                    {{ $item->customer_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div> --}}
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="keterangan">Keterangan</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('keterangan') is-invalid @enderror"
                                                name="keterangan" required type="text"
                                                value="{{ old('keterangan') }}">
                                        </div>
                                </div> 

                            </div> <!--end::Body--> <!--begin::Footer-->
                        <div class="card-footer"> <button type="submit" class="btn btn-warning">Save</button> </div> <!--end::Footer-->
                        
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
                                        <th>Satuan</th>
                                        <th>Quantity</th>
                                        <th>Keterangan</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="distribusi_detail">
                                    <tr>
                                        <td>
                                            <div class="row mb-3">
                                                <div class="col-sm-10">
                                                    <select class="form-control" id="barang" name="barang" required>
                                                        <option value="">Pilih Barang</option>
                                                        @foreach ($barang as $item)
                                                            <option value="{{ $item->kode_barang }}">
                                                                {{ $item->nama_barang }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="row mb-3">
                                                <div class="col-sm-10">
                                                    <select class="form-control" id="satuan" name="satuan" required>
                                                        <option value="">Pilih Satuan</option>
                                                        @foreach ($satuan as $item)
                                                            <option value="{{ $item->id_satuan }}">
                                                                {{ $item->satuan }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="number" class="form-control" name="quantity[]"></td>
                                        <td><input type="text" class="form-control" name="keterangan[]"></td>
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteRow(this)">
                                                <span class="bi bi-x-circle" style="font-size: 16px"></span>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>                            
                            
                        </div>
                    </div> <!--end::Horizontal Form-->
                </form> <!--end::Form-->       
        </div>
    </section> 
</main> 
@endsection
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const addRowBtn = document.getElementById('addRow');
        const distribusiDetail = document.getElementById('distribusi_detail');

        // Fungsi untuk menambahkan baris baru
        addRowBtn.addEventListener('click', function () {
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td>
                    <select class="form-select kode_barang" name="kode_barang[]">
                        <option value="">-- Pilih Kode Barang --</option>
                    </select>
                </td>
                <td><input type="text" class="form-control" name="nama_barang[]" readonly></td>
                <td><input type="number" class="form-control" name="quantity[]"></td>
                <td><input type="text" class="form-control" name="keterangan[]"></td>
                <td>
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteRow(this)">
                        <span class="bi bi-x-circle" style="font-size: 16px"></span>
                    </button>
                </td>`;
            
            distribusiDetail.appendChild(newRow);
            updateKodeBarang(); // Perbarui kode barang untuk baris baru
        });

        // Event listener untuk memperbarui nama barang secara otomatis
        document.addEventListener('change', function (e) {
            if (e.target.classList.contains('kode_barang')) {
                const selectedOption = e.target.options[e.target.selectedIndex];
                const namaBarangInput = e.target.closest('tr').querySelector('input[name="nama_barang[]"]');

                // Isi nama barang berdasarkan opsi yang dipilih
                namaBarangInput.value = selectedOption.textContent.split(' - ')[1] || '';
            }
        });
    });

    // Fungsi untuk menghapus baris
    function deleteRow(button) {
        const row = button.closest('tr');
        row.remove();
    }

    // Fungsi untuk memperbarui dropdown kode barang
    function updateKodeBarang() {
        const kodeBarangDropdowns = document.querySelectorAll('.kode_barang');

        fetch('/distribusi/get-barang/<nama_gudang>') // Sesuaikan URL API
            .then(response => response.json())
            .then(data => {
                kodeBarangDropdowns.forEach(dropdown => {
                    dropdown.innerHTML = '<option value="">-- Pilih Kode Barang --</option>';

                    data.forEach(item => {
                        const option = document.createElement('option');
                        option.value = item.kode_barang;
                        option.textContent = `${item.kode_barang} - ${item.nama_barang}`;
                        dropdown.appendChild(option);
                    });
                });
            })
            .catch(error => {
                console.error('Gagal memuat data kode barang:', error);
                alert('Terjadi kesalahan saat memuat kode barang.');
            });
    }
</script>



