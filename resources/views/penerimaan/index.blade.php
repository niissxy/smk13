@extends('admin.admin')
@section('title', 'Data Penerimaan Barang')
@section('content')
<main id="main" class="main mt-2 mx-5">
    <div class="pagetitle">
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="./penerimaan">Master Data</a></li>
                <li class="breadcrumb-item active">Data Penerimaan Barang</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="col-12">
            <div class="row">
                <div class="card top-selling overflow-auto">
                    <div class="content mt-3">
                        <div class="animated fadeIn">
                        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"
            integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

                        @if (session('success'))
                        <script>
                            Swal.fire({
                                title: 'Success!',
                                text: "{{ session('success') }}",
                                icon: 'success',
                                confirmButtonText: 'OK'
                            });
                        </script>
                         @elseif (session('error'))
                         <script>
                            Swal.fire({
                                title: 'Error',
                                text: "{{ session('error') }}",
                                icon: 'error',
                                confirmButtonText:'OK'
                            });
                         </script>
                        @endif
                        <script>
            function confirmDelete(kode_penerimaan) {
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
                        form.action = "{{ route('penerimaan.destroy', ':kode_penerimaan') }}".replace(':kode_penerimaan', kode_penerimaan);
                        form.method = 'POST';
                        form.innerHTML = `
                            @csrf
                            @method('DELETE')
                            `;
                        document.body.appendChild(form);
                        form.submit();
                        Swal.fire({
                            title: 'Berhasil!',
                            text: 'Data berhasil dihapus',
                            icon: 'success',
                        })
                    }
                })
            }
        </script>
                    <div class="card-header">
                        <table width="100%" border="0" cellpading="0" cellspacing="0">
                            <tr>
                            <td>
                                    <div align="">
                                        <a href="{{url('./penerimaan/create')}}" class="btn btn-warning btn-sm">
                                            <span class="bi bi-plus-circle" style="font-size: 16px"> Tambah Data</span> </a>
                                    </div>
                                </td>
                                <td><h5 class="text-end">Data Penerimaan Barang</span></h5></td>
                            </tr>
                        </table>

                    </div>
                <div class="card-body table=responsive">
                    <table class="table table-borderless datatable">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Tanggal Penerimaan</th>
                                <th>Kode Penerimaan</th>
                                <th>Suplier</th>
                                <th>Kode PO</th>
                                <th>No Faktur</th>
                                <th>Nominal</th>
                                <th class="text-end">Fungsi
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($penerimaan as $item)
                            <tr>
                                <td>{{$loop -> iteration}}</td>
                                <td>{{ date('d-m-Y', strtotime($item->tgl_penerimaan)) }}</td>
                                <td>{{$item -> kode_penerimaan}}</td>
                                <td>{{$item -> suplier}}</td>
                                <td>{{$item -> kode_po}}</td>
                                <td>{{$item -> no_faktur}}</td>
                                <td>Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                                <td align="end"> 
                                <a href="{{ url('penerimaan/' .$item->kode_penerimaan.'/edit')}}" class="btn btn-outline-success">
                                <span class="bi bi-pencil-square" style="font-size: 12px"></span></a>
                                &nbsp;&nbsp;
                                <a href="{{ route('penerimaan.show', $item->kode_penerimaan) }}" class="btn btn-outline-primary bi bi-printer"></a>    
                                &nbsp;&nbsp;
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger bi bi-trash"
                                    onclick="confirmDelete('{{ $item->kode_penerimaan }}')"></button>
                                    &nbsp;&nbsp;
                                </td>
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