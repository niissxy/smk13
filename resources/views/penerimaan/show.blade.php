<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Penerimaan Barang</title>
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
            <h2>Laporan Penerimaan Barang</h2>
            <p><strong>Kode Penerimaan Barang :</strong> {{ $penerimaanBarang->kode_penerimaan }}</p>
            <p><strong>Suplier:</strong> {{ $penerimaanBarang->suplier }}</p>
            <p><strong>Kode PO:</strong> {{ $penerimaanBarang->kode_po }}</p>
            <p><strong>No Faktur :</strong> {{ $penerimaanBarang->no_faktur }}</p>
            <p><strong>Tanggal Faktur :</strong> {{ $penerimaanBarang->tgl_faktur }}</p>
            <p><strong>PIC Penerima :</strong> {{ $penerimaanBarang->pic_penerima }}</p>
            <p><strong>Nominal :</strong> {{ $penerimaanBarang->nominal }}</p>
            <p><strong>Tipe Penerimaan :</strong> {{ $penerimaanBarang->tipe_penerimaan }}</p>
            <p><strong>Tipe Pembayaran :</strong> {{ $penerimaanBarang->tipe_pembayaran }}</p>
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
                @foreach ($penerimaanBarang->penerimaanDetail as $detail)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $detail->kode_barang }}</td>
                    <td>{{ $detail->nama_barang }}</td>
                    <td>{{ $detail->satuan }}</td>
                    <td>{{ $detail->exp_date }}</td>
                    <td>{{ $detail->kode_penerimaan }}</td>
                    <td>{{ $detail->qty_po }}</td>
                    <td>{{ $detail->belum_terima }}</td>
                    <td>{{ $detail->jumlah_terima }}</td>
                    <td>{{ number_format($detail->harga_beli, 0, ',', '.') }}</td>
                    <td>{{ number_format($detail->diskon, 0, ',', '.') }}</td>
                    <td>{{ number_format($detail->diskon_rp, 0, ',', '.') }}</td>
                    <td>{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
      
        <button class="btn btn-primary mt-3" onclick="window.print()">Print</button>
        <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary mt-3">Back</a>
    </div>
</body>
</html>