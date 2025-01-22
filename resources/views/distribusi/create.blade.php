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
                                            value="{{ old('kode', '') }}">
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="tanggal">Tanggal</label>
                                        <div class="col-sm-10">
                                            <input autofocus
                                                class="form-control @error('tanggal') is-invalid @enderror"
                                                name="tanggal" required type="date"
                                                value="{{ old('tanggal', '') }}">
                                        </div>
                                </div> 

                                {{-- <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label" for="gudang_asal">Gudang Asal</label>
                                    <div class="col-sm-10">
                                        <select class="form-select" name="gudang_asal" id="gudang_asal">
                                            <option value="">-- Pilih Gudang --</option>

                                            <option value="gudang1" {{ old('gudang_asal') == 'gudang1' ? 'selected' : '' }}>Gudang 1</option>
                                            <option value="gudang2" {{ old('gudang_asal') == 'gudang2' ? 'selected' : '' }}>Gudang 2</option>
                                            <option value="gudang3" {{ old('gudang_asal') == 'gudang3' ? 'selected' : '' }}>Gudang 3</option>
                                        </select>
                                    </div>
                                </div> --}}
                                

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
                                    <label class="col-sm-2 col-form-label" for="gudang_tujuan">Gudang Tujuan</label>
                                    <div class="col-sm-10">
                                        <select class="form-select" name="gudang_tujuan" id="gudang_tujuan">
                                            <option value="">-- Pilih Gudang --</option>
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
                                        <th>Stok</th>
                                        <th>Quantity</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody id="distribusi_detail">
                                    <tr>
                                        {{-- <td>
                                            <select class="form-control" name="barang[]" onchange="updateStok(this)">
                                                <option value="">Pilih Barang</option>
                                                @foreach ($barang as $item)
                                                    <option value="{{ $item->kode_barang }}">
                                                        {{ $item->nama_barang }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name="stok_barang readonly">
                                        </td>
                                        <td><input type="number" class="form-control" name="quantity[]"></td>
                                        <td><input type="text" class="form-control" name="keterangan[]"></td>
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteRow(this)">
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
    // Mendapatkan elemen-elemen yang diperlukan
    const addRowBtn = document.getElementById('addRow');
    const distribusiDetail = document.getElementById('distribusi_detail');

    // Event delegation: tangkap perubahan pada semua select[name="barang[]"]
    distribusiDetail.addEventListener('change', function (event) {
            if (event.target && event.target.name === 'barang[]') {
                const selectedOption = event.target.selectedOptions[0];
                const stokBarang = selectedOption.getAttribute('data-stok');
                const stokInput = event.target.closest('tr').querySelector('input[name="stok_barang[]"]');

                stokInput.value = stokBarang || '0'; // Isi stok barang sesuai data
            }
        });


    // Menambahkan event listener pada tombol Add More Row
    addRowBtn.addEventListener('click', function () {
        // Membuat baris baru
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
           <td>
                <select name="barang[]" class="form-control">
                    @foreach ($barang as $item)
                        <option value="{{ $item->kode_barang }}" data-stok="{{ $item->stok_barang }}">
                            {{ $item->nama_barang }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="text" class="form-control" name="stok_barang[]" value="{{ $item->stok_barang }}" readonly>
            </td>
            <td><input type="number" class="form-control" name="quantity[]"></td>
            <td><input type="text" class="form-control" name="keterangan[]"></td>
            <td>
                <button type="button" class="btn btn-outline-danger btn-sm delete-row-btn">
                    <span class="bi bi-x-circle" style="font-size: 16px"></span>
                </button>
            </td>`;



        // Menambahkan baris baru ke tabel
        distribusiDetail.appendChild(newRow);

        // Menambahkan event listener untuk tombol delete pada baris baru
        const deleteButton = newRow.querySelector('.delete-row-btn');
        deleteButton.addEventListener('click', function () {
            newRow.remove(); // Menghapus baris saat tombol delete diklik
        });


        function updateStok(selectElement) {
        // Dapatkan kode_barang yang dipilih
        const kodeBarang = selectElement.value;

        // Temukan input stok terdekat
        const stokInput = selectElement.closest('tr').querySelector('input[name="stok_barang"]');

        if (!kodeBarang) {
            // Kosongkan input stok jika tidak ada barang yang dipilih
            stokInput.value = '';
            return;
        }

        // Lakukan AJAX request untuk mendapatkan stok
        fetch(`/get-stok/${kodeBarang}`)
            .then(response => response.json())
            .then(data => {
                // Tampilkan stok di input
                stokInput.value = data.stok;
            })
            .catch(error => {
                console.error('Error fetching stok:', error);
                stokInput.value = 'Error'; // Tampilkan pesan error jika gagal
            });
    }

    });
});

</script>




