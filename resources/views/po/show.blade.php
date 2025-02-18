<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Purchase Order</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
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
            .btn, .mt-3 {
                display: none;
            }
            .invoice-container {
                border: none;
                padding: 40px;
                box-shadow: none;
            }
            .invoice-title {
                font-size: 20px;
                font-weight: 600;
                color: #2e3a59;
                letter-spacing: 1px;
                text-align: right;
                text-transform: uppercase;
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
                Invoice Purchase Order
            </div>
        </div>

        <!-- Invoice Details -->
        <div class="invoice-info">
            <div class="row">
                <div class="col-sm-6">
                    <strong>Kode Purchase Order :</strong>
                    <p>{{ $poHeader->kode_po }}</p>
                </div>
                <div class="col-sm-6">
                    <strong>Tanggal PO :</strong>
                    <p>{{ $poHeader->tgl_po }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <strong>Suplier :</strong>
                    <p>{{ $poHeader->suplier }}</p>
                </div>
                <div class="col-sm-6">
                    <strong>Tanggal Kirim :</strong>
                    <p>{{ $poHeader->tgl_kirim }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <strong>Tipe PO :</strong>
                    <p>{{ $poHeader->tipe_po }}</p>
                </div>
                <div class="col-sm-6">
                    <strong>PIC Terima :</strong>
                    <p>{{ $poHeader->pic_terima }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <strong>Term Of Payment :</strong>
                    <p>{{ $poHeader->top }}</p>
                </div>
                <div class="col-sm-6">
                    <strong>Tipe Term Of Payment :</strong>
                    <p>{{ $poHeader->tipe_top }}</p>
                </div>
            </div>
        </div>

        <!-- Table -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Barang</th>
                    <th>Satuan</th>
                    <th>Quantity PO</th>
                    <th>Harga</th>
                    <th>Disc</th>
                    <th>Disc Nominal</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($poHeader->poDetail as $detail)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $detail->nama_barang }}</td>
                    <td>{{ $detail->satuan }}</td>
                    <td>{{ $detail->qty_po }}</td>
                    <td>Rp. {{ number_format($detail->harga_beli, 0, ',', '.') }}</td>
                    <td>{{ number_format($detail->diskon, 0, ',', '.') }}%</td>
                    <td>Rp. {{ number_format($detail->diskon_rp, 0, ',', '.') }}</td>
                    <td>Rp. {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach             
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="6" class="text-end"><strong>Ongkir :</strong></td>
                    <td colspan="2"><p>Rp. {{ number_format($poHeader->ongkir, 0, ',', '.') }}</p></td>
                </tr>
                <tr>
                    <td colspan="6" class="text-end"><strong>Total :</strong></td>
                    <td colspan="2"><p>Rp. {{ number_format($poHeader->nominal, 0, ',', '.') }}</p></td>
                </tr>
            </tfoot>
        </table>

        
        <!-- Buttons -->
        <div class="text-center mt-4">     
            <button class="btn btn-primary mt-3" onclick="window.print()">Print</button>
            <a href="{{ route('po.index') }}" class="btn btn-secondary mt-3">Back</a>
        </div>
    </div>
</body>
</html>