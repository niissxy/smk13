@extends('admin.admin')
@section('title', 'Data Purchase Order')
@section('content')
<main id="main" class="main mt-2 mx-5">
    <div class="pagetitle">
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="./po">Master Data</a></li>
                <li class="breadcrumb-item active">Data Purchase Order</li>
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
                                            <a href="{{url('po/create')}}" class="btn btn-warning btn-sm">
                                                <span class="bi bi-plus-circle" style="font-size: 16px"> Tambah Data</span> </a>
                                        </div>
                                    </td>
                                    <td><h5 class="text-end">Data Purchase Order</span></h5></td>
                                    </tr>
                                </table>
                            </div>

                            <div class="card-body table=responsive">
                                <table class="table table-borderless datatable">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Kode PO</th>
                                            <th>Tanggal PO</th>
                                            <th>Suplier</th>
                                            <th>Nominal</th>
                                            <th>Tipe PO</th>
                                            <th class="text-end">
                                                Fungsi
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($po_header as $item)
                                        <tr>
                                            <td>{{$loop ->iteration}}</td>
                                            <td>{{$item ->kode_po}}</td>
                                            <td>{{ date('d-m-Y', strtotime($item->tgl_po)) }}</td>
                                            <td>{{$item ->suplier}}</td>
                                            <td>Rp. {{ number_format($item->nominal, 0, ',', '.') }}</td>
                                            <td>{{$item ->tipe_po}}</td>
                                            <td align="end"> 
                                                <a href="{{ url('po/' .$item->kode_po.'/edit')}}" class="btn btn-outline-success">
                                                    <span class="bi bi-pencil-square" style="font-size: 12px"></span></a>
                                                    &nbsp;&nbsp;
                                                    <a href="{{ route('po.show', $item->kode_po) }}" class="btn btn-outline-primary bi bi-printer"></a>                                                                               
                                                    &nbsp;&nbsp;
                                                {{-- <form action="{{ url('po/' .$item->kode_po)}}" method="post" class="d-inline" onsubmit="return confirm('Yakin Hapus Data')">
                                                @method('delete')
                                                @csrf
                                                <button class="btn btn-outline-danger"><span class="bi bi-trash"></span></button>
                                                </form> --}}
                                                <button class="btn btn-outline-danger bi bi-trash"
                                                    onclick="confirmDelete('{{ $item->kode_po}}')">
                                                </button>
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
    function confirmDelete(kode_po) {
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
                form.action = "{{ route('po.destroy', ':kode_po') }}".replace(':kode_po', kode_po);
                form.method = 'POST';
                form.innerHTML = `
                    @csrf
                    @method('DELETE')
                    `;
                document.body.appendChild(form);
                form.submit();
            }
        })
    }

    @if (session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            icon: 'success',
        })
    @endif

    function printPage() {
        window.print(); // Fungsi untuk mencetak halaman
    }
</script>