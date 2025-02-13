<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Penerimaan Barang</title>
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
            margin: 20px auto;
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
            width: 100%; /* Sesuaikan lebar tabel */
            margin: 0 auto; 
            border-collapse: collapse;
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
            .btn, .mt-3 { 
                display: none; /* Sembunyikan tombol saat dicetak */
            }
            
            table {
                width: 100%; /* Sesuaikan lebar tabel */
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
        <div class="col-sm-2 d-flex align-items-center mb-3" style="gap: 10px; flex-wrap: nowrap;">
            <img alt="AdminLTE Logo" class="brand-image" src="{{ asset('lte/src/assets/img/AdminLTELogo.png') }}" style="max-width: 45px; height: auto;">
            <div class="d-flex align-items-center" style="white-space: nowrap;">
                <strong>RPL SMKN 13 &nbsp; | &nbsp; Aplikasi Barang</strong>
            </div>
        </div>  
        <div class="card-body">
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

        <table class="table table-bordered mt-4">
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
      
        <button class="btn btn-primary mt-3" onclick="window.print()">Print</button>
        <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary mt-3">Back</a>
    </div>
</body>
</html>