<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Purchase Order</title>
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
            <h2>Laporan Purchase Order</h2>
            <p><strong>Kode Purchase Order :</strong> {{ $poHeader->kode_po }}</p>
            <p><strong>Tanggal PO:</strong> {{ $poHeader->tgl_po }}</p>
            <p><strong>Tanggal Kirim:</strong> {{ $poHeader->tgl_kirim }}</p>
            <p><strong>Suplier :</strong> {{ $poHeader->suplier }}</p>
            <p><strong>Ongkir :</strong> {{ $poHeader->ongkir }}</p>
            <p><strong>Nominal :</strong> {{ $poHeader->nominal }}</p>
            <p><strong>Tipe PO :</strong> {{ $poHeader->tipe_po }}</p>
            <p><strong>Term Of Payment :</strong> {{ $poHeader->top }}</p>
            <p><strong>Tipe Term Of Payment :</strong> {{ $poHeader->tipe_top }}</p>
            <p><strong>PIC Terima :</strong> {{ $poHeader->pic_terima }}</p>
        </div>

        <table class="table table-bordered mt-4">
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
                    <td>{{ number_format($detail->harga_beli, 0, ',', '.') }}</td>
                    <td>{{ number_format($detail->diskon, 0, ',', '.') }}</td>
                    <td>{{ number_format($detail->diskon_rp, 0, ',', '.') }}</td>
                    <td>{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
      
        <button class="btn btn-primary mt-3" onclick="window.print()">Print</button>
        <a href="{{ route('po.index') }}" class="btn btn-secondary mt-3">Back</a>
    </div>
</body>
</html>