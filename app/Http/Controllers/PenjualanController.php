<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Customer;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\PenjualanHeader;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    // Di model PenjualanHeader
    public function index()
    {
        $penjualan = DB::table('penjualan_header')
            ->select('penjualan_header.*', 'xtb_customer.customer_name')
            ->join('xtb_customer', 'penjualan_header.customer_name', '=', 'xtb_customer.customer_name')
            ->orderBy('penjualan_header.kode', 'asc')
            ->get();

        // Ambil detail penjualan
        $penjualanDetails = DB::table('penjualan_detail')
            ->get();

        // Kombinasikan header dengan detail
        $penjualan = $penjualan->map(function ($header) use ($penjualanDetails) {
            $header->details = $penjualanDetails->where('kode', $header->kode)->all();

            return $header;
        });

        return view('penjualan.index', compact('penjualan'));
    }


    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
        $barang = Barang::all();
        $stokGudang = DB::table('xtb_stok')->get();
        $customers = Customer::all();
        $penjualan_detail = PenjualanDetail::all();
        $penjualan = Penjualan::all();

        $gudangItems = DB::table('xtb_barang')
            ->select('kode_barang', 'nama_barang', 'stok', 'harga_jual')
            ->get();
        return view('penjualan.create', compact('penjualan_detail', 'penjualan', 'customers', 'barang', 'gudangItems', 'stokGudang'));
    }

    /**
     * Store a newly created resource in storage.
     */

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

    /**
     * Display the specified resource.
     */

    public function show($kode)
    {
        // Menggunakan query builder untuk mengambil penjualan header
        $penjualanHeader = DB::table('penjualan_header')->where('kode', $kode)->first();

        if (!$penjualanHeader) {
            return redirect()->route('penjualan.index')->with('error', 'Data penjualan tidak ditemukan.');
        }

        // Ambil penjualan detail dengan kode yang sama
        $penjualanDetail = DB::table('penjualan_detail')
            ->where('kode', $kode)
            ->get();

        // Ambil customer terkait dengan kode customer pada header penjualan
        $customer = DB::table('xtb_customer')
            ->where('customer_name', $penjualanHeader->customer_name)
            ->first();

        // Ambil diskon dari customer
        $diskon = $customer ? $customer->diskon : 0;

        // Pastikan kode penjualan tersedia atau beri nilai fallback
        $kodePenjualan = $penjualanHeader->kode_penjualan ?? 'Tidak ada kode';

        return view('penjualan.show', compact('penjualanHeader', 'penjualanDetail', 'diskon', 'kodePenjualan'));
    }

    /**
     * Show the form for editing the specified resource.
     */

    public function edit(string $kode)
    {
        // Menggunakan query builder untuk mendapatkan penjualan header
        $penjualanHeader = DB::table('penjualan_header')->where('kode', $kode)->first();

        if (!$penjualanHeader) {
            return redirect()->route('penjualan.index')->with('error', 'Data penjualan tidak ditemukan.');
        }

        $penjualanDetail = DB::table('penjualan_detail')
            ->join('xtb_stok', 'penjualan_detail.kode_barang', '=', 'xtb_stok.kode_barang')
            ->select('penjualan_detail.*', 'xtb_stok.stok')
            ->where('penjualan_detail.kode', $kode)
            ->get();

        $customers = Customer::all();

        // Ambil diskon persentase dari customer yang dipilih
        $diskonPersen = $penjualanHeader->diskon_persen ?? 0;

        // Buat array quantity berdasarkan kode barang
        $quantity = [];
        foreach ($penjualanDetail as $detail) {
            $quantity[$detail->kode_barang] = $detail->quantity;
        }

        return view('penjualan.edit', compact(
            'penjualanHeader',
            'penjualanDetail',
            'customers',
            'diskonPersen',
            'quantity' // Tambahkan variabel ini ke view
        ));
    }





    public function update(Request $request, string $kode)
    {
        try {
            DB::beginTransaction();

            // Validasi request
            if (!$request->has('quantity') || !is_array($request->quantity)) {
                throw new \Exception("Data barang tidak ditemukan atau tidak valid.");
            }

            // Cari header penjualan menggunakan query builder
            $penjualanHeader = DB::table('penjualan_header')->where('kode', $kode)->first();

            if (!$penjualanHeader) {
                throw new \Exception("Data header penjualan tidak ditemukan.");
            }

            // Update informasi header penjualan
            $subtotalBaru = 0;
            foreach ($request->quantity as $detailId => $qty) {
                $kodeBarang = $request->kode_barang[$detailId] ?? null;
                $hargaBarang = $request->harga[$kodeBarang] ?? 0; // Ambil harga berdasarkan kode_barang
                $subtotalBaru += $qty * $hargaBarang;
            }

            // Hitung diskon dan total baru
            $diskon = $request->diskon_persen ? ($subtotalBaru * $request->diskon_persen / 100) : 0;
            $totalBaru = $subtotalBaru - $diskon;

            // Update header penjualan
            DB::table('penjualan_header')->where('kode', $kode)->update([
                'tanggal' => $request->tanggal,
                'gudang_asal' => $request->gudang_asal,
                'customer_name' => $request->customer_name ?? '',
                'keterangan_header' => $request->keterangan_header ?? '',
                'diskon_persen' => $request->diskon_persen ?? 0,
                'subtotal' => $subtotalBaru,
                'diskon' => $diskon,
                'total' => $totalBaru,
            ]);

            // Menangani barang yang dihapus
            if ($request->has('deleted_barang')) {
                foreach ($request->deleted_barang as $kodeBarang) {
                    $deletedQty = DB::table('penjualan_detail')
                        ->where('kode', $kode)
                        ->where('kode_barang', $kodeBarang)
                        ->value('quantity');

                    if ($deletedQty) {
                        // Kembalikan stok barang
                        DB::table('xtb_stok')
                            ->where('kode_barang', $kodeBarang)
                            ->increment('stok', $deletedQty);
                    }

                    // Hapus detail penjualan
                    DB::table('penjualan_detail')
                        ->where('kode', $kode)
                        ->where('kode_barang', $kodeBarang)
                        ->delete();
                }
            }

            foreach ($request->detail_id as $detailId) {
                $kodeBarang = $request->kode_barang[$detailId] ?? null;

                if (empty($kodeBarang)) {
                    Log::error("Kode Barang tidak ditemukan! ID={$detailId}, Kode Penjualan={$kode}");
                    continue;
                }

                // Ambil detail penjualan dengan query manual
                $detail = DB::table('penjualan_detail')
                    ->where('id', $detailId)
                    ->where('kode_barang', $kodeBarang)
                    ->where('kode', $kode)
                    ->first();

                if (!$detail) {
                    Log::error("Detail penjualan tidak ditemukan! ID={$detailId}, Kode Penjualan={$kode}, Kode Barang={$kodeBarang}");
                    continue;
                }

                // Ambil quantity baru atau tetap gunakan yang lama jika tidak berubah
                $newQuantity = $request->quantity[$detailId] ?? $detail->quantity;
                $newKeteranganDetail = $request->keterangan_detail[$detailId] ?? $detail->keterangan_detail;
                $oldQuantity = $detail->quantity;

                // Update detail penjualan dengan query manual
                DB::table('penjualan_detail')
                    ->where('id', $detailId)
                    ->update(['quantity' => $newQuantity, 'keterangan_detail' => $newKeteranganDetail]);

                // Update stok hanya jika quantity berubah
                $selisihQuantity = $newQuantity - $oldQuantity;
                if ($selisihQuantity != 0) {
                    DB::table('xtb_stok')
                        ->where('kode_barang', $kodeBarang)
                        ->update([
                            'stok' => DB::raw("stok - ($selisihQuantity)")
                        ]);
                }
            }

            DB::commit();

            return redirect()->route('penjualan.index')->with('success', 'Data penjualan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error updating penjualan: " . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }








    /**
     * Remove the specified resource from storage.
     */
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $kode)
    {
        try {
            DB::beginTransaction();

            // Ambil data penjualan header dan detail berdasarkan kode
            $penjualanHeader = PenjualanHeader::where('kode', $kode)->firstOrFail();
            $penjualanDetails = PenjualanDetail::where('kode', $kode)->get();

            // Tentukan tabel stok berdasarkan gudang_asal
            $stockTable = 'xtb_stok';

            // Kembalikan stok untuk setiap barang yang ada di penjualan detail
            foreach ($penjualanDetails as $detail) {
                $barang = DB::table($stockTable)->where('kode_barang', $detail->kode_barang)->first();

                if (!$barang) {
                    throw new \Exception("Barang {$detail->kode_barang} tidak ditemukan di {$stockTable}");
                }

                // Mengembalikan stok barang yang telah terjual
                DB::table($stockTable)
                    ->where('kode_barang', $detail->kode_barang)
                    ->update([
                        'stok' => DB::raw("stok + {$detail->quantity}"),
                    ]);
            }

            // Hapus detail penjualan
            DB::table('penjualan_detail')->where('kode', $kode)->delete();

            // Hapus header penjualan
            $penjualanHeader->delete();

            DB::commit();

            return redirect()->route('penjualan.index')
                ->with('success', 'Data penjualan berhasil dihapus dan stok berhasil dikembalikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Terjadi kesalahan saat menghapus penjualan: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Gagal menghapus data penjualan: ' . $e->getMessage());
        }
    }
}
