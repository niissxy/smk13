<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .invoice-container {
            background: #ffffff;
            padding: 20px;
            border-radius: 10px;
            max-width: 800px;
            margin: auto;
        }
        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #0052a9;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header-content img {
            width: 80px;
            height: auto;
        }
        .invoice-title {
            text-align: center;
            font-weight: bold;
            color: #0052a9;
            margin-bottom: 20px;
        }
        .invoice-details p {
            margin: 5px 0;
        }
        table th {
            background: #0052a9;
            color: black;
            text-align: center;
        }
        .summary {
            background: #e9ecef;
            padding: 10px;
            border-radius: 5px;
        }
        .btn-custom {
            width: 100px;
        }
        @media print {
            .btn { display: none; }
            .invoice-container { width: 100%; margin: 0; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="invoice-container mt-5">
        <div class="header-content">
            <img alt="AdminLTE Logo" src="{{ asset('lte/src/assets/img/AdminLTELogo.png') }}">
            <h5>Website Pengelolaan Barang - RPL 13</h5>
        </div>
        
        <h2 class="invoice-title">Invoice Penjualan</h2>
        <div class="invoice-details mb-3">
            <p><strong>Kode Penjualan:</strong> {{ $penjualanHeader->kode ?? 'Tidak ada kode' }}</p>
            <p><strong>Tanggal:</strong> {{ date('d/m/Y', strtotime($penjualanHeader->tanggal)) }}</p>
            <p><strong>Gudang Pengirim:</strong> {{ $penjualanHeader->gudang_asal }}</p>
            <p><strong>Customer:</strong> {{ $penjualanHeader->customer_name }}</p>
            <p><strong>Keterangan:</strong> {{ $penjualanHeader->keterangan_header }}</p>
            <p><strong>Diskon:</strong> {{ $penjualanHeader->diskon_persen }}%</p>
        </div>
        
        <table class="table table-bordered">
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
                @foreach ($penjualanDetail as $detail)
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

        <div class="summary mt-4">
            @php
                $subtotal = $penjualanHeader->subtotal;
                $totalDiskon = $penjualanHeader->diskon;
                $total = $penjualanHeader->total;
            @endphp

            <p><strong>Subtotal:</strong> {{ number_format($subtotal, 0, ',', '.') }}</p>
            <p><strong>Diskon:</strong> {{ number_format($totalDiskon, 0, ',', '.') }}</p>
            <p><strong>Total:</strong> {{ number_format($total, 0, ',', '.') }}</p>
        </div>        
        
        <div class="text-center mt-4">
            <button class="btn btn-primary btn-custom" onclick="window.print()">Print</button>
            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary btn-custom">Back</a>
        </div>
    </div>
</body>
</html>