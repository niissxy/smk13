@extends('admin.admin')
@section('title', 'Data Penjualan Barang')
@section('content')
<main id="main" class="main mt-2 mx-5">
    <div class="pagetitle">
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="./jenis">Master Data</a></li>
                <li class="breadcrumb-item active">Data Penjualan Barang</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="col-12">
            <div class="row">
                <div class="card top-selling overflow-auto">
                    <div class="content mt-3">
                        <div class="animated fadeIn">
                            @if (session('success'))
                            <script>
                                Swal.fire({
                                    title: 'Success!',
                                    text: "{{ session('success') }}",
                                    icon: 'success',
                                    confirmButtonText: 'Ok'
                                });
                            </script>
                            @elseif (session('error'))
                            <script>
                                Swal.fire({
                                    title: 'Error',
                                    text: "{{ session('error') }}",
                                    icon: 'error',
                                    confirmButtonText:'Ok'
                                });
                            </script>
                            @endif
                            <div class="card-header">
                                <table width="100%" border="0" cellpading="0" cellspacing="0">
                                    <tr>
                                    <td>
                                        <div align="">
                                            <a href="{{url('penjualan/create')}}" class="btn btn-warning btn-sm">
                                                <span class="bi bi-plus-circle" style="font-size: 16px"> Tambah Data</span> </a>
                                        </div>
                                    </td>
                                    <td><h5 class="text-end">Data Penjualan Barang</h5></td>
                                    <td class="text-end">
                                    </td>
                                    </tr>
                                </table>
                            </div>

                            <div class="card-body table-responsive">
                                <table class="table table-borderless datatable">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Kode</th>
                                            <th>Tanggal</th>
                                            <th>Gudang Pengirim</th>
                                            <th>Customer</th>
                                            <th>Total Transaksi</th>
                                            <th>Keterangan</th>
                                            <th class="text-center">Fungsi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($penjualan as $item)
                                        @php
                                            $totalTransaksi = 0;
                                            $diskon = 0;
                                            if ($item->penjualanDetail) {
                                                foreach ($item->penjualanDetail as $detail) {
                                                    $totalTransaksi += $detail->quantity * $detail->harga_jual;
                                                }
                                            }
                                            $customer = \App\Models\Customer::where('customer_name', $item->customer_name)->first();
                                            if ($customer) {
                                                $diskon = $totalTransaksi * $customer->diskon / 100;
                                            }
                                        @endphp
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$item->kode}}</td>
                                            <td>{{$item->tanggal}}</td>
                                            <td>{{$item->gudang_asal}}</td>
                                            <td>{{$item->customer_name}}</td>
                                            <td>{{'Rp. ' . number_format($totalTransaksi - $diskon, 0, ',', '.')}}</td>
                                            <td>{{$item->keterangan_header}}</td>
                                            <td align="middle">
                                                &nbsp;&nbsp;
                                                <button class="btn btn-outline-danger bi bi-trash"
                                                    onclick="confirmDelete('{{ $item->kode }}')">
                                                </button>
                                                &nbsp;&nbsp;
                                                <a href="{{ route('penjualan.show', $item->kode) }}" class="btn btn-outline-primary bi bi-printer">
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

<script>
    function confirmDelete(kode) {
        Swal.fire({
            title: 'Yakin Hapus Data?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                var form = document.createElement('form');
                form.action = "{{ route('penjualan.destroy', ':kode') }}".replace(':kode', kode);
                form.method = 'POST';
                form.innerHTML = `@csrf @method('DELETE')`;
                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    function printPage() {
        window.print(); // Fungsi untuk mencetak halaman
    }
</script>
