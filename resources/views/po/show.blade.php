<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Purchase Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Gaya umum */
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
                max-width: 1000px; /* Lebar diperbesar */
                margin: 30px auto;
                background: #ffffff;
                padding: 30px;
                border: 1px solid #ddd;
                border-radius: 4px;
            }
    
            h2 {
                font-size: 24px; /* Perbesar ukuran font judul */
                text-align: center;
                margin-bottom: 30px;
                font-weight: bold;
            }
    
            .info-section p {
                font-size: 16px; /* Perbesar font untuk informasi */
                margin: 8px 0;
            }
    
            .info-section p strong {
                font-weight: 600;
            }
    
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 30px;
                font-size: 16px; /* Perbesar font tabel */
            }
    
            table th, table td {
                border: 1px solid #ddd;
                text-align: left;
                padding: 12px; /* Perbesar padding untuk ruang lebih */
            }
    
            table th {
                background-color: #f5f5f5;
                font-weight: bold;
            }


        @media print {

            .btn {
                display: none;
            }
    
            .container {
                max-width: 1000px; /* Lebar diperbesar */
                margin: 30px auto;
                background: #ffffff;
                padding: 30px;
                border: 1px solid #ddd;
                border-radius: 4px;
            }
    
            h2 {
                font-size: 24px; /* Perbesar ukuran font judul */
                text-align: center;
                margin-bottom: 30px;
                font-weight: bold;
            }
    
            .info-section p {
                font-size: 16px; /* Perbesar font untuk informasi */
                margin: 8px 0;
            }
    
            .info-section p strong {
                font-weight: 600;
            }
    
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 30px;
                font-size: 16px; /* Perbesar font tabel */
            }
    
            table th, table td {
                border: 1px solid #ddd;
                text-align: left;
                padding: 12px; /* Perbesar padding untuk ruang lebih */
            }
    
            table th {
                background-color: #f5f5f5;
                font-weight: bold;
            }

        }

    </style>
</head>
<body>
    <div class="container">
        <h2>Laporan Purchase Order</h2>

        <div class="card-body">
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

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode PR</th>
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
                    <td>{{ $detail->kode_pr }}</td>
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
                    <td colspan="7" class="text-end"><strong>Ongkir :</strong></td>
                    <td colspan="2"><p>Rp. {{ number_format($poHeader->ongkir, 0, ',', '.') }}</p></td>
                </tr>
                <tr>
                    <td colspan="7" class="text-end"><strong>Total :</strong></td>
                    <td colspan="2"><p>Rp. {{ number_format($poHeader->nominal, 0, ',', '.') }}</p></td>
                </tr>
            </tfoot>
        </table>

        <button class="btn btn-primary mt-3" onclick="window.print()">Print</button>
        <a href="{{ route('po.index') }}" class="btn btn-secondary mt-3">Back</a>
    </div>
</body>
</html>
