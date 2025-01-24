<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Distribusi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Gaya untuk tampilan web */
        body {
            font-family: Arial, sans-serif;
        }

        .btn {
            display: inline-block;
        }

        /* Gaya khusus untuk cetak */
        @media print {
            .btn, .mt-3 { 
                display: none; /* Sembunyikan tombol saat dicetak */
            }
            .container {
                width: 100%; /* Memanfaatkan seluruh lebar kertas */
                margin: 0 auto; /* Pusatkan kontainer */
                padding: 0; /* Hilangkan padding */
            }
            table {
                width: 100%; /* Pastikan tabel memenuhi kertas */
                font-size: 13px; /* Sesuaikan ukuran font untuk cetak */
                margin: 0 auto; /* Pusatkan tabel */
                border-collapse: collapse;
            }
            th, td {
                border: 1px solid #000; /* Tambahkan border pada tabel */
                padding: 5px;
                text-align: left;
            }
            h2 {
                text-align: center; /* Pusatkan judul */
                margin-bottom: 20px;
                font-family: 'Times New Roman', Times, serif;
                font-weight: bold;
            }
            p {
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="text-start">
            <h2>Laporan Distribusi</h2>
            <p><strong>Kode Distribusi:</strong> {{ $distribusiHeader->kode }}</p>
            <p><strong>Tanggal:</strong> {{ $distribusiHeader->tanggal }}</p>
            <p><strong>Gudang Tujuan:</strong> {{ $distribusiHeader->gudang_tujuan }}</p>
            <p><strong>Keterangan:</strong> {{ $distribusiHeader->keterangan_header ?? '-' }}</p>
        </div>

        <table class="table table-bordered mt-4">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Quantity</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($distribusiHeader->distribusiDetail as $detail)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $detail->kode_barang }}</td>
                    <td>{{ $detail->nama_barang }}</td>
                    <td>{{ $detail->quantity }}</td>
                    <td>{{ $detail->keterangan_detail ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada detail barang</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4"></div>        
        <button class="btn btn-primary mt-3" onclick="window.print()">Print</button>
        <a href="{{ route('distribusi.index') }}" class="btn btn-secondary mt-3">Back</a>
    </div>
</body>
</html>
