<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* General Styles */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f4f9;
            color: #333;
            padding: 40px;
        }

        .invoice-container {
            background: #ffffff;
            border-radius: 8px;
            padding: 40px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            margin: auto;
            border-top: 4px solid #2e3a59;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .brand-image {
            max-width: 60px;
            height: auto;
        }

        .invoice-title {
            font-size: 28px;
            font-weight: 600;
            color: #2e3a59;
            letter-spacing: 1px;
            text-align: right;
            text-transform: uppercase;
        }

        .invoice-info p {
            font-size: 14px;
            margin-bottom: 5px;
        }

        .table {
            margin-top: 20px;
            border-collapse: collapse;
            width: 100%;
            background: #ffffff;
            font-size: 15px;
        }

        .table th {
            color: #000000;
            text-align: center;
            font-size: 15px;
            padding: 12px;
            text-transform: uppercase;
        }

        .table td {
            text-align: center;
            padding: 12px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        .total-section {
            text-align: right;
            margin-top: 25px;
            font-size: 16px;
            font-weight: bold;
        }

        .btn {
            border-radius: 6px;
            transition: 0.2s;
            font-weight: 500;
        }

        .btn-primary {
            background-color: #2e3a59;
            border-color: #2e3a59;
        }

        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }

        /* Print Styles */
        @media print {
            .invoice-container {
                border: none;
                padding: 40px;
                box-shadow: none;
            }

            .total-section {
                font-size: 16px;
            }

            .btn, .mt-3 {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        
        <!-- Header -->
        <div class="header-section">
            <div class="d-flex align-items-center">
                <img alt="AdminLTE Logo" class="brand-image" src="{{ asset('lte/src/assets/img/AdminLTELogo.png') }}">
                <div style="font-weight: 600; margin-left: 15px; font-size: 16px;">
                    <strong>RPL SMKN 13</strong><br>
                    <span style="font-size: 14px; color: #2e3a59;">Aplikasi Barang</span>
                </div>
            </div>
            <div class="invoice-title">
                INVOICE PENJUALAN
            </div>
        </div>
        
        <!-- Invoice Details -->
        <div class="invoice-info">
            <p><strong>Kode Penjualan:</strong> {{ $penjualanHeader->kode }}</p>
            <p><strong>Tanggal:</strong> {{ $penjualanHeader->tanggal }}</p>
            <p><strong>Gudang Asal:</strong> {{ $penjualanHeader->gudang_asal }}</p>
            <p><strong>Customer:</strong> {{ $penjualanHeader->customer_name }}</p>
            <p><strong>Keterangan:</strong> {{ $penjualanHeader->keterangan_header ?? '-' }}</p>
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