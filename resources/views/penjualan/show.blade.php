<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="text-start">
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
    </div>
</body>
</html>
