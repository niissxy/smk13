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
        $penjualan = PenjualanHeader::with(['penjualanDetail', 'customer'])->get(); // Ambil data header, detail, dan customer
    
        foreach ($penjualan as $header) {
            $totalTransaksi = 0;
    
            // Hitung total transaksi dari penjualan_detail
            if ($header->penjualanDetail) {
                foreach ($header->penjualanDetail as $detail) {
                    $totalTransaksi += $detail->quantity * $detail->harga;
                }
            }
    
            // Ambil diskon dari customer terkait
            $diskon = 0;
            if ($header->customer) {
                $diskon = $totalTransaksi * $header->customer->diskon / 100; // Diskon dalam persen
            }
    
            // Kurangi total transaksi dengan diskon
            $header->totalTransaksi = $totalTransaksi - $diskon;
        }
    
        return view('penjualan.index', compact('penjualan'));
    }
   
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barang = Barang::all();
        $stokGudang1 = DB::table('xtb_stok1')->get();
        $stokGudang2 = DB::table('xtb_stok2')->get();
        $stokGudang3 = DB::table('xtb_stok3')->get();
        $customers = Customer::all();
        $penjualan_detail = PenjualanDetail::all();
        $penjualan = Penjualan::all();
        
        $gudang1Items = DB::table('xtb_gudang1')
            ->join('xtb_barang', 'xtb_gudang1.kode_barang', '=', 'xtb_barang.kode_barang')
            ->select('xtb_gudang1.kode_barang', 'xtb_barang.nama_barang', 'xtb_gudang1.stok', 'xtb_barang.harga_jual')
            ->get();

        $gudang2Items = DB::table('xtb_gudang2')
            ->join('xtb_barang', 'xtb_gudang2.kode_barang', '=', 'xtb_barang.kode_barang')
            ->select('xtb_gudang2.kode_barang', 'xtb_barang.nama_barang', 'xtb_gudang2.stok', 'xtb_barang.harga_jual')
            ->get();

        $gudang3Items = DB::table('xtb_gudang3')
            ->join('xtb_barang', 'xtb_gudang3.kode_barang', '=', 'xtb_barang.kode_barang')
            ->select('xtb_gudang3.kode_barang', 'xtb_barang.nama_barang', 'xtb_gudang3.stok', 'xtb_barang.harga_jual')
            ->get();
        return view('penjualan.create', compact('penjualan_detail', 'penjualan', 'customers', 'barang', 'gudang1Items', 'gudang2Items', 'gudang3Items', 'stokGudang1', 'stokGudang2', 'stokGudang3'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    try {
        // Validasi input
        $request->validate([
            'kode' => 'required|string|max:20',
            'tanggal' => 'required|date',
            'gudang_asal' => 'required|string|in:gudang1,gudang2,gudang3',
            'customer_name' => 'required|string|max:255',
            'kode_barang' => 'required|array',
            'kode_barang.*' => 'required|string|max:20',
            'quantity' => 'required|array',
            'quantity.*' => 'required|numeric|min:1',
            'harga' => 'required|array',
            'harga.*' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        // Simpan Header
        $penjualanHeader = PenjualanHeader::create([
            'kode' => $request->kode,
            'tanggal' => $request->tanggal,
            'gudang_asal' => $request->gudang_asal,
            'customer_name' => $request->customer_name,
            'keterangan_header' => $request->keterangan_header,
            'total' => $request->total,
            'diskon' => $request->diskon,
        ]);

        if (!$penjualanHeader) {
            throw new \Exception('Gagal menyimpan header penjualan');
        }

        // Tentukan tabel stok berdasarkan gudang_asal
        $stockTable = 'xtb_stok' . substr($request->gudang_asal, -1);

        // Proses Detail
        foreach ($request->kode_barang as $key => $kode_barang) {
            $barang = DB::table($stockTable)
            ->where('kode_barang', $kode_barang)
            ->where('stok', '>=', $request->quantity[$key])
            ->lockForUpdate()
            ->first(); // pastikan menggunakan first(), bukan get()

            if (!$barang) {
                throw new \Exception("Stok barang tidak mencukupi");
            }

            $requestedQuantity = (int)$request->quantity[$key];
            if ($barang->stok < $requestedQuantity) {
                throw new \Exception("Stok tidak mencukupi untuk {$kode_barang}. Tersedia: {$barang->stok}, Diminta: {$requestedQuantity}");
            }

            // Update stok barang
            DB::table($stockTable)
                ->where('kode_barang', $kode_barang)
                ->update([
                    'stok' => DB::raw("stok - {$requestedQuantity}"),
                ]);

            // Insert detail penjualan
            DB::table('penjualan_detail')->insert([
                'kode' => $penjualanHeader->kode,
                'kode_barang' => $kode_barang,
                'nama_barang' => $request->nama_barang[$key],
                'stok' => $barang->stok - $requestedQuantity,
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
        $penjualanHeader = PenjualanHeader::with(['penjualanDetail', 'customer'])->findOrFail($kode);

        // Ambil diskon dari customer
        $diskon = $penjualanHeader->customer ? $penjualanHeader->customer->diskon : 0;

        return view('penjualan.show', compact('penjualanHeader', 'diskon'));
    }


    






    /**
     * Show the form for editing the specified resource.
     */
    /**
 * Show the form for editing the specified resource.
 */
/**
 * Show the form for editing the specified resource.
 */
public function edit(string $kode)
{
    $penjualanHeader = PenjualanHeader::where('kode', $kode)->first();
    $penjualanDetail = PenjualanDetail::where('kode', $kode)->get();
    $customers = Customer::all();

    // Ambil diskon persentase dari customer yang dipilih
    $customer = Customer::where('customer_name', $penjualanHeader->customer_name)->first();
    $diskonPersen = $customer ? $customer->diskon : 0;

    // Ambil data barang dari gudang yang dipilih dan stok
    $stockTable = 'xtb_stok' . substr($penjualanHeader->gudang_asal, -1);
    $barangItems = DB::table($stockTable)
        ->join('xtb_' . $penjualanHeader->gudang_asal, $stockTable . '.kode_barang', '=', 'xtb_' . $penjualanHeader->gudang_asal . '.kode_barang')
        ->select($stockTable . '.kode_barang', $stockTable . '.stok as stok', 'xtb_' . $penjualanHeader->gudang_asal . '.harga_jual', 'xtb_' . $penjualanHeader->gudang_asal . '.nama_barang')
        ->get();

    return view('penjualan.edit', compact(
        'penjualanHeader',
        'penjualanDetail',
        'customers',
        'barangItems',
        'diskonPersen'
    ));
}

public function update(Request $request, $kode)
{
    try {
        DB::beginTransaction();

        Log::info('Request Data:', $request->all());
        Log::info('Memulai proses update penjualan:', ['kode' => $kode]);

        // Update header penjualan
        $penjualanHeader = PenjualanHeader::findOrFail($kode);
        $penjualanHeader->tanggal = $request->tanggal;
        $penjualanHeader->gudang_asal = $request->gudang_asal;
        $penjualanHeader->customer_name = $request->customer_name ?? '';
        $penjualanHeader->keterangan_header = $request->keterangan_header;
        $penjualanHeader->save();

        Log::info('Header penjualan berhasil disimpan:', $penjualanHeader->toArray());

        // Tentukan tabel stok berdasarkan gudang asal
        $stockTable = match ($request->gudang_asal) {
            'gudang1' => 'xtb_stok1',
            'gudang2' => 'xtb_stok2',
            'gudang3' => 'xtb_stok3',
        };

        // Loop untuk setiap barang yang diupdate
        foreach ($request->kode_barang as $key => $kodeBarang) {
            if (!$kodeBarang) continue;

            // Ambil data barang untuk stok dan harga jual
            $barang = DB::table($stockTable)
                ->where('kode_barang', $kodeBarang)
                ->lockForUpdate()
                ->first();

            if (!$barang) {
                throw new \Exception("Barang {$kodeBarang} tidak ditemukan di {$stockTable}");
            }

            $quantityBaru = (int) $request->quantity[$key];
            $quantityLama = PenjualanDetail::where('kode', $kode)
                ->where('kode_barang', $kodeBarang)
                ->value('quantity') ?? 0;

            // Hitung stok baru setelah penjualan
            $stokBaru = $barang->stok + $quantityLama - $quantityBaru;
            if ($stokBaru < 0) {
                throw new \Exception("Stok barang {$kodeBarang} tidak mencukupi");
            }

            // Update stok barang
            DB::table($stockTable)
                ->where('kode_barang', $kodeBarang)
                ->update(['stok' => $stokBaru]);

            Log::info("Stok barang {$kodeBarang} berhasil diperbarui ke {$stokBaru}");

            // Update detail penjualan
            $penjualanDetail = PenjualanDetail::where('kode', $kode)
                ->where('kode_barang', $kodeBarang)
                ->first();

            if ($penjualanDetail) {
                $penjualanDetail->update([
                    'kode_barang' => $kodeBarang,
                    'nama_barang' => $request->nama_barang[$key],
                    'stok' => $stokBaru,
                    'quantity' => $quantityBaru,
                    'harga' => $request->harga[$key],
                    'keterangan_detail' => $request->keterangan[$key] ?? '',
                ]);
                Log::info("Detail barang {$kodeBarang} berhasil diperbarui");
            } else {
                PenjualanDetail::create([
                    'kode' => $kode,
                    'kode_barang' => $kodeBarang,
                    'nama_barang' => $request->nama_barang[$key],
                    'stok' => $stokBaru,
                    'quantity' => $quantityBaru,
                    'harga' => $request->harga[$key],
                    'keterangan_detail' => $request->keterangan[$key] ?? '',
                ]);
                Log::info("Detail barang {$kodeBarang} berhasil ditambahkan");
            }
        }

        DB::commit();
        Log::info('Transaksi berhasil disimpan');

        return redirect()->route('penjualan.index')->with('success', 'Data penjualan berhasil diperbarui.');
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error updating penjualan: ' . $e->getMessage());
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
        $stockTable = 'xtb_stok' . substr($penjualanHeader->gudang_asal, -1);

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