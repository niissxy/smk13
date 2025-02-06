<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .btn {
            display: inline-block;
        }

        .header-content {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 20px;
            }

        .header-content img {
            width: 70px; /* Atur ukuran logo */
            height: auto;
        }

        .header-content h5 {
                font-size: 20px;
            }
        @media print {
            .btn, .mt-3 { 
                display: none;
            }
            .container {
                width: 100%; 
                margin: 0 auto;
                padding: 0; 
            }
            table {
                width: 100%; 
                font-size: 13px; 
                margin: 0 auto;
            }
            h2 {
                text-align: center;
                margin-bottom: 20px;
                font-family: 'Times New Roman', Times, serif;
                font-weight: bold
            }

            p {
                font-size: 13px;
            }

            .header-content {
                margin-bottom: 20px;
                font-size: 1px;
            }

            .header-content h5 {
                font-size: 13px;
            }

            .header-content img {
                width: 50px; /* Atur ukuran logo */
                height: auto;
                opacity: 100%;
            }

            .header-content h3 {
                font-size: 16px;
                font-weight: bold;
            }
        }
    </style>
</head>
<body>
    <div class="container mt-5">

        <div class="header-content">
            <!-- Logo Kecil di kiri atas -->
            <img alt="AdminLTE Logo" class="brand-image"
                src="{{ asset('lte/src/assets/img/AdminLTELogo.png') }}">
            <!-- Teks Website Pengelolaan Barang - RPL 13 -->
            <h5>Website Pengelolaan Barang - RPL 13</h5>
        </div>
        <div class="text-start ">
            <h2 class="text-center">Laporan Penjualan</h2>
            <p><strong>Kode Penjualan:</strong> {{ $penjualanHeader->kode ?? 'Tidak ada kode' }}</p>
            <p><strong>Tanggal:</strong> {{ date('d/m/Y', strtotime($penjualanHeader->tanggal)) }}</p>
            <p><strong>Gudang Pengirim:</strong> {{ $penjualanHeader->gudang_asal }}</p>
            <p><strong>Customer:</strong> {{ $penjualanHeader->customer_name }}</p>
            <p><strong>Keterangan:</strong> {{ $penjualanHeader->keterangan_header }}</p>
            <p><strong>Diskon:</strong> {{ $penjualanHeader->diskon_persen }}%</p>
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

        <div class="mt-4">
            @php
                $subtotal = $penjualanHeader->subtotal;
                $totalDiskon = $penjualanHeader->diskon;
                $total = $penjualanHeader->total;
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