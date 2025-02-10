<?php
public function store(Request $request)
{
    try {
        // Validasi input
        $request->validate([
            'tanggal' => 'required|date',
            'gudang_asal' => 'required|string|in:gudang',
            'customer_name' => 'required|string|max:255',
            'kode_barang' => 'required|array',
            'kode_barang.*' => 'required|string|max:20',
            'quantity' => 'required|array',
            'quantity.*' => 'required|numeric|min:1',
            'harga' => 'required|array',
            'harga.*' => 'required|numeric|min:0',
            'subtotal' => 'nullable|numeric|min:0', // Tambahkan subtotal
            'diskon_persen' => 'nullable|numeric|min:0|max:100', // Diskon dalam persen
            'diskon' => 'nullable|numeric|min:0', // Diskon dalam rupiah
            'total' => 'required|numeric|min:0', // Total setelah diskon
        ]);

        DB::beginTransaction();

        // Cari kode penjualan terakhir menggunakan query manual
        $lastKodePenjualan = DB::table('penjualan_header')
            ->where('kode', 'like', 'PJ-%')
            ->orderBy('kode', 'desc')
            ->first();

        // Jika ada penjualan sebelumnya, ambil nomor terakhir
        if ($lastKodePenjualan) {
            $lastKode = $lastKodePenjualan->kode;
            $nextKode = 'PJ-' . str_pad((intval(substr($lastKode, 3)) + 1), 4, '0', STR_PAD_LEFT);
        } else {
            // Jika belum ada, mulai dari PJ-0001
            $nextKode = 'PJ-0001';
        }

        // Simpan Header menggunakan query manual
        $penjualanHeaderId = DB::table('penjualan_header')->insertGetId([
            'kode' => $nextKode,
            'tanggal' => $request->tanggal,
            'gudang_asal' => $request->gudang_asal,
            'customer_name' => $request->customer_name,
            'keterangan_header' => $request->keterangan_header ?? null,
            'diskon_persen' => $request->diskon_persen ?? 0,
            'diskon' => $request->diskon ?? 0,
            'subtotal' => $request->subtotal ?? 0,
            'total' => $request->total,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Tentukan tabel stok berdasarkan gudang_asal
        $stockTable = 'xtb_stok';

        // Proses Detail
        foreach ($request->kode_barang as $key => $kode_barang) {
            $barang = DB::table($stockTable)
                ->where('kode_barang', $kode_barang)
                ->where('stok', '>=', $request->quantity[$key])
                ->lockForUpdate()
                ->first();

            if (!$barang) {
                throw new \Exception("Stok barang tidak mencukupi untuk {$kode_barang}");
            }

            $requestedQuantity = (int) $request->quantity[$key];
            if ($barang->stok < $requestedQuantity) {
                throw new \Exception("Stok tidak mencukupi untuk {$kode_barang}. Tersedia: {$barang->stok}, Diminta: {$requestedQuantity}");
            }

            // Update stok barang
            DB::table($stockTable)
                ->where('kode_barang', $kode_barang)
                ->update([
                    'stok' => DB::raw("stok - {$requestedQuantity}"),
                ]);

            // Insert detail penjualan menggunakan query manual
            DB::table('penjualan_detail')->insert([
                'kode' => $nextKode, // Menggunakan kode dari penjualan_header
                'kode_barang' => $kode_barang,
                'nama_barang' => $request->nama_barang[$key],
                'quantity' => $requestedQuantity,
                'harga' => $request->harga[$key],
                'keterangan_detail' => $request->keterangan_detail[$key] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::commit();

        return redirect()->route('penjualan.index')
            ->with('success', 'Data penjualan berhasil disimpan.');
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Terjadi kesalahan: ' . $e->getMessage());

        return redirect()->back()
            ->withInput()
            ->with('error', 'Gagal menyimpan: ' . $e->getMessage());
    }
}