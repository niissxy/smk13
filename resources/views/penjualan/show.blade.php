<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Penjualan</title>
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
            }
            h2 {
                text-align: center; /* Pusatkan judul */
                margin-bottom: 20px;
                font-family: 'Times New Roman', Times, serif;
                font-weight: bold
            }

            p {
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="text-start ">
            <h2>Laporan Penjualan</h2>
            <p><strong>Kode Penjualan:</strong> {{ $penjualanHeader->kode }}</p>
            <p><strong>Tanggal:</strong> {{ $penjualanHeader->tanggal }}</p>
            <p><strong>Gudang Pengirim:</strong> {{ $penjualanHeader->gudang_asal }}</p>
            <p><strong>Customer:</strong> {{ $penjualanHeader->customer_name }}</p>
            <p><strong>Keterangan:</strong> {{ $penjualanHeader->keterangan_header }}</p>
            <p><strong>Diskon:</strong> {{ $diskon }}%</p>
        </div>

        <table class="table table-bordered mt-4">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Harga</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penjualanHeader->penjualanDetail as $detail)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $detail->kode_barang }}</td>
                    <td>{{ $detail->nama_barang }}</td>
                    <td>{{ number_format($detail->harga, 0, ',', '.') }}</td>
                    <td>{{ $detail->quantity }}</td>
                    <td>{{ number_format($detail->harga * $detail->quantity, 0, ',', '.') }}</td>
                    <td>{{ $detail->keterangan_detail }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            @php
                $subtotal = $penjualanHeader->penjualanDetail->sum(function($detail) {
                    return $detail->harga * $detail->quantity;
                });
                $totalDiskon = $subtotal * ($diskon / 100);
                $total = $subtotal - $totalDiskon;
            @endphp

            <p><strong>Subtotal:</strong> {{ number_format($subtotal, 0, ',', '.') }}</p>
            <p><strong>Diskon:</strong> {{ number_format($totalDiskon, 0, ',', '.') }}</p>
            <p><strong>Total:</strong> {{ number_format($total, 0, ',', '.') }}</p>
        </div>        
        <button class="btn btn-primary mt-3" onclick="window.print()">Print</button>
        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary mt-3">Back</a>
    </div>
</body>
</html>