<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Penerimaan Barang</title>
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
            max-width: 1000px;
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
            max-width: 1000px;
            margin-top: 20px;
            border-collapse: collapse;
            width: 50%;
            background: #ffffff;
            font-size: 14px;
        }

        .table th {
            color: #000000;
            text-align: center;
            font-size: 14px;
            padding: 6px;
            text-transform: uppercase;
        }

        .table td {
            text-align: center;
            padding: 6px;
            border: 1px solid #ddd;
            font-size: 13px;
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
                padding: 10px;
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
                INVOICE PENERIMAAN BARANG
            </div>
        </div>

        <div class="invoice-info">
            <div class="row">
                <div class="col-sm-6">
                    <strong>Tanggal Penerimaan :</strong>   
                    <p>{{ date('d-m-Y', strtotime($penerimaan->tgl_penerimaan)) }}</p>
                </div>
                <div class="col-sm-6">
                    <strong>Kode Penerimaan :</strong>
                    <p>{{ $penerimaan->kode_penerimaan }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <strong>Suplier :</strong>
                    <p>{{ $penerimaan->suplier }}</p>                   
                </div>
                <div class="col-sm-6">
                    <strong>Kode PO :</strong>
                    <p>{{ $penerimaan->kode_po }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <strong>No Faktur :</strong>
                    <p>{{ $penerimaan->no_faktur }}</p>                    
                </div>
                <div class="col-sm-6">
                    <strong>Tanggal Faktur :</strong>
                    <p>{{ date('d-m-Y', strtotime($penerimaan->tgl_faktur)) }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <strong>PIC Penerima :</strong>
                    <p>{{ $penerimaan->pic_penerima }}</p>                    
                </div>
                <div class="col-sm-6">
                    <strong>Tipe Penerimaan :</strong>
                    <p>{{ $penerimaan->tipe_penerimaan }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <strong>Tipe Pembayaran :</strong>
                    <p>{{ $penerimaan->tipe_pembayaran }}</p>
                </div>
                <div class="col-sm-6">
                    <strong>Gudang Penerima :</strong>
                    <p>{{ $penerimaan->gudang }}</p>
                </div>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Satuan</th>
                    <th>Exp Date</th>
                    <th>Kode Penerimaan</th>
                    <th>Quantity PO</th>
                    <th>Belum Terima</th>
                    <th>Jumlah Terima</th>
                    <th>Harga Beli</th>
                    <th>Diskon %</th>
                    <th>Diskon (Rp)</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penerimaan->penerimaanDetail as $detail)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $detail->kode_barang }}</td>
                    <td>{{ $detail->nama_barang }}</td>
                    <td>{{ $detail->satuan }}</td>
                    <td>{{ date('d-m-Y', strtotime($detail->exp_date)) }}</td>
                    <td>{{ $detail->kode_penerimaan }}</td>
                    <td>{{ $detail->qty_po }}</td>
                    <td>{{ $detail->belum_terima }}</td>
                    <td>{{ $detail->jumlah_terima }}</td>
                    <td>Rp {{ number_format($detail->harga_beli, 0, ',', '.') }}</td>
                    <td>{{ number_format($detail->diskon, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($detail->diskon_rp, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">
        <p class="text-end"><strong>Nominal :</strong>Rp. {{ number_format($penerimaan->nominal, 0, ',', '.') }}</p>
        <p class="text-end"><strong>Ongkir :</strong>Rp. {{ number_format($penerimaan->ongkir, 0, ',', '.') }}</p>
        </div>
      
        <div class="text-center mt-4">     
        <button class="btn btn-primary mt-3" onclick="window.print()">Print</button>
        <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary mt-3">Back</a>
        </div>
    </div>
</body>
</html>