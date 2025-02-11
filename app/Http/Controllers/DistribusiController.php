<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Jenis;
use App\Models\User;
use App\Models\DistribusiHeader;
use App\Models\DistribusiDetail;
use Illuminate\Support\Facades\Log;

class DistribusiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    
    

    public function index()
    {
        $distribusi = DistribusiHeader::all();
        return view('distribusi.index', compact('distribusi'));
    }

    public function create()
{
    // Get list of warehouses
    $gudangList = [
        'gudang' => 'Gudang Utama',
        'gudang1' => 'Gudang 1',
        'gudang2' => 'Gudang 2',
        'gudang3' => 'Gudang 3'
    ];

    // Get all items from master table
    $barang = DB::table('xtb_barang')->get();

    // Prepare stock data for each warehouse
    $gudang1Items = DB::table('xtb_stok1')
        ->join('xtb_barang', 'xtb_stok1.kode_barang', '=', 'xtb_barang.kode_barang')
        ->select('xtb_stok1.*', 'xtb_barang.nama_barang')
        ->where('xtb_stok1.stok', '>', 0)
        ->get();

    $gudang2Items = DB::table('xtb_stok2')
        ->join('xtb_barang', 'xtb_stok2.kode_barang', '=', 'xtb_barang.kode_barang')
        ->select('xtb_stok2.*', 'xtb_barang.nama_barang')
        ->where('xtb_stok2.stok', '>', 0)
        ->get();

    $gudang3Items = DB::table('xtb_stok3')
        ->join('xtb_barang', 'xtb_stok3.kode_barang', '=', 'xtb_barang.kode_barang')
        ->select('xtb_stok3.*', 'xtb_barang.nama_barang')
        ->where('xtb_stok3.stok', '>', 0)
        ->get();

    $gudangItems = DB::table('xtb_stok')
        ->join('xtb_barang', 'xtb_stok.kode_barang', '=', 'xtb_barang.kode_barang')
        ->select('xtb_stok.*', 'xtb_barang.nama_barang')
        ->where('xtb_stok.stok', '>', 0)
        ->get();

    // Get stock data for each warehouse
    $stokGudang1 = DB::table('xtb_stok1')
        ->join('xtb_barang', 'xtb_stok1.kode_barang', '=', 'xtb_barang.kode_barang')
        ->select('xtb_stok1.kode_barang', 'xtb_barang.nama_barang', 'xtb_stok1.stok')
        ->where('xtb_stok1.stok', '>', 0)
        ->get();

    $stokGudang2 = DB::table('xtb_stok2')
        ->join('xtb_barang', 'xtb_stok2.kode_barang', '=', 'xtb_barang.kode_barang')
        ->select('xtb_stok2.kode_barang', 'xtb_barang.nama_barang', 'xtb_stok2.stok')
        ->where('xtb_stok2.stok', '>', 0)
        ->get();

    $stokGudang3 = DB::table('xtb_stok3')
        ->join('xtb_barang', 'xtb_stok3.kode_barang', '=', 'xtb_barang.kode_barang')
        ->select('xtb_stok3.kode_barang', 'xtb_barang.nama_barang', 'xtb_stok3.stok')
        ->where('xtb_stok3.stok', '>', 0)
        ->get();

    $stokGudang = DB::table('xtb_stok')
        ->join('xtb_barang', 'xtb_stok.kode_barang', '=', 'xtb_barang.kode_barang')
        ->select('xtb_stok.kode_barang', 'xtb_barang.nama_barang', 'xtb_stok.stok')
        ->where('xtb_stok.stok', '>', 0)
        ->get();

    return view('distribusi.create', compact(
        'gudangList',
        'barang',
        'gudang1Items',
        'gudang2Items',
        'gudang3Items',
        'gudangItems',
        'stokGudang1',
        'stokGudang2',
        'stokGudang3',
        'stokGudang'
    ));
}

    /**
     * Store a newly created resource in storage.
     */



    public function store(Request $request)
    {
        try {
            $request->validate([
                'tanggal' => 'required|date',
                'gudang_asal' => 'required|string',
                'gudang_tujuan' => 'required|string',
                'keterangan_header' => 'required|string|max:255',
                'quantity' => 'required|array',
                'quantity.*' => 'required|integer|min:1',
                'kode_barang' => 'required|array',
                'kode_barang.*' => 'required|string',
            ]);

            DB::beginTransaction();

            // Ambil kode distribusi terakhir dari database
            $lastKodeDistribusi = DB::table('distribusi_header')
                ->where('kode', 'like', 'DST-%')
                ->orderBy('kode', 'desc')
                ->value('kode');

            // Jika ada kode terakhir, buat kode baru dengan format DST-XXXX
            if ($lastKodeDistribusi) {
                $nextKode = 'DST-' . str_pad((intval(substr($lastKodeDistribusi, 4)) + 1), 4, '0', STR_PAD_LEFT);
            } else {
                $nextKode = 'DST-0001';
            }

            // Menyimpan header distribusi
            $distribusiHeader = new DistribusiHeader([
                'kode' => $nextKode,
                'tanggal' => $request->tanggal,
                'gudang_asal' => $request->gudang_asal,
                'gudang_tujuan' => $request->gudang_tujuan,
                'keterangan_header' => $request->keterangan_header,
            ]);
            $distribusiHeader->save();

            // Simpan detail distribusi
            foreach ($request->kode_barang as $key => $kode_barang) {
                $quantity = $request->quantity[$key];

                // Mapping stock tables based on source warehouse
                $stockTables = [
                    'gudang' => 'xtb_stok',
                    'gudang1' => 'xtb_stok1',
                    'gudang2' => 'xtb_stok2',
                    'gudang3' => 'xtb_stok3'
                ];

                // Mengecek apakah stok barang tersedia di gudang asal
                $stockTable = $stockTables[$request->gudang_asal] ?? 'xtb_stok';
                $barangStok = DB::table($stockTable)->where('kode_barang', $kode_barang)->first();
                
                if (!$barangStok || $barangStok->stok < $quantity) {
                    throw new \Exception("Stok tidak mencukupi untuk barang {$kode_barang}");
                }

                // Mengurangi stok barang di gudang asal
                DB::table($stockTable)
                    ->where('kode_barang', $kode_barang)
                    ->update([
                        'stok' => $barangStok->stok - $quantity,
                    ]);

                // Menentukan nama tabel stok tujuan berdasarkan gudang tujuan
                $stockTableTujuan = $stockTables[$request->gudang_tujuan] ?? 'xtb_stok';

                // Menambahkan stok ke gudang tujuan
                $barangTujuan = DB::table($stockTableTujuan)->where('kode_barang', $kode_barang)->first();
                if ($barangTujuan) {
                    DB::table($stockTableTujuan)
                        ->where('kode_barang', $kode_barang)
                        ->update([
                            'stok' => $barangTujuan->stok + $quantity,
                        ]);
                } else {
                    DB::table($stockTableTujuan)->insert([
                        'kode_barang' => $kode_barang,
                        'nama_barang' => DB::table('xtb_barang')->where('kode_barang', $kode_barang)->value('nama_barang'),
                        'stok' => $quantity,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // Menyimpan Detail Distribusi
                DistribusiDetail::create([
                    'kode' => $nextKode,
                    'kode_barang' => $kode_barang,
                    'nama_barang' => DB::table('xtb_barang')->where('kode_barang', $kode_barang)->value('nama_barang'),
                    'quantity' => $quantity,
                    'keterangan' => $request->keterangan[$key] ?? null,
                ]);
            }

            DB::commit();

            return redirect()->route('distribusi.index')
                ->with('success', 'Data distribusi berhasil disimpan dan stok berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data distribusi: ' . $e->getMessage());
        }
    }


    public function edit($kode)
{
    $gudangList = [
        'gudang' => 'Gudang Utama',
        'gudang1' => 'Gudang 1',
        'gudang2' => 'Gudang 2',
        'gudang3' => 'Gudang 3'
    ];

    $distribusiHeader = DistribusiHeader::with('distribusiDetail')->where('kode', $kode)->firstOrFail();

    // Tentukan tabel stok berdasarkan gudang_asal (supaya sama seperti create)
    $gudangTable = match ($distribusiHeader->gudang_asal) {
        'gudang1' => 'xtb_stok1',
        'gudang2' => 'xtb_stok2',
        'gudang3' => 'xtb_stok3',
        default   => 'xtb_stok', // Gudang Utama
    };

    // Ambil stok dari tabel yang sesuai dengan gudang_asal
    $stokData = DB::table($gudangTable)
        ->select('kode_barang', 'stok')
        ->whereIn('kode_barang', $distribusiHeader->distribusiDetail->pluck('kode_barang'))
        ->get()
        ->keyBy('kode_barang'); // Gunakan kode_barang sebagai kunci untuk akses cepat di Blade

    return view('distribusi.edit', compact('distribusiHeader', 'gudangList', 'stokData'));
}


public function update(Request $request, $kode)
{
    try {
        $request->validate([
            'tanggal' => 'required|date',
            'gudang_asal' => 'required|string',
            'gudang_tujuan' => 'required|string',
            'keterangan_header' => 'required|string|max:255',
            'quantity' => 'required|array',
            'quantity.*' => 'required|integer|min:1',
            'kode_barang' => 'required|array',
            'kode_barang.*' => 'required|string',
        ]);

        DB::beginTransaction();

        // Get the original distribution data
        $originalHeader = DistribusiHeader::with('distribusiDetail')->findOrFail($kode);
        $originalDetails = $originalHeader->distribusiDetail;

        // Revert the original stock changes
        foreach ($originalDetails as $detail) {
            // Revert source warehouse stock
            $sourceTable = 'xtb_stok' . substr($originalHeader->gudang_asal, -1);
            if ($originalHeader->gudang_asal === 'gudang') {
                $sourceTable = 'xtb_stok';
            }

            DB::table($sourceTable)
                ->where('kode_barang', $detail->kode_barang)
                ->increment('stok', $detail->quantity);

            // Revert destination warehouse stock
            $destTable = 'xtb_stok' . substr($originalHeader->gudang_tujuan, -1);
            if ($originalHeader->gudang_tujuan === 'gudang') {
                $destTable = 'xtb_stok';
            }

            DB::table($destTable)
                ->where('kode_barang', $detail->kode_barang)
                ->decrement('stok', $detail->quantity);
        }

        // Update header
        $originalHeader->update([
            'tanggal' => $request->tanggal,
            'gudang_asal' => $request->gudang_asal,
            'gudang_tujuan' => $request->gudang_tujuan,
            'keterangan_header' => $request->keterangan_header,
        ]);

        // Delete old details
        DistribusiDetail::where('kode', $kode)->delete();

        // Create new details and update stock
        foreach ($request->kode_barang as $key => $kode_barang) {
            $quantity = $request->quantity[$key];

            // Mapping stock tables based on source warehouse
            $stockTables = [
                'gudang' => 'xtb_stok',
                'gudang1' => 'xtb_stok1',
                'gudang2' => 'xtb_stok2',
                'gudang3' => 'xtb_stok3'
            ];

            // Check source warehouse stock
            $stockTable = $stockTables[$request->gudang_asal] ?? 'xtb_stok';
            $barangStok = DB::table($stockTable)->where('kode_barang', $kode_barang)->first();
            
            if (!$barangStok || $barangStok->stok < $quantity) {
                throw new \Exception("Stok tidak mencukupi untuk barang {$kode_barang}");
            }

            // Update source warehouse stock
            DB::table($stockTable)
                ->where('kode_barang', $kode_barang)
                ->decrement('stok', $quantity);

            // Update destination warehouse stock
            $stockTableTujuan = $stockTables[$request->gudang_tujuan] ?? 'xtb_stok';
            $barangTujuan = DB::table($stockTableTujuan)
                ->where('kode_barang', $kode_barang)
                ->first();

            if ($barangTujuan) {
                DB::table($stockTableTujuan)
                    ->where('kode_barang', $kode_barang)
                    ->increment('stok', $quantity);
            } else {
                DB::table($stockTableTujuan)->insert([
                    'kode_barang' => $kode_barang,
                    'nama_barang' => DB::table('xtb_barang')
                        ->where('kode_barang', $kode_barang)
                        ->value('nama_barang'),
                    'stok' => $quantity,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Create new distribution detail
            DistribusiDetail::create([
                'kode' => $kode,
                'kode_barang' => $kode_barang,
                'nama_barang' => DB::table('xtb_barang')
                    ->where('kode_barang', $kode_barang)
                    ->value('nama_barang'),
                'quantity' => $quantity,
                'keterangan' => $request->keterangan[$key] ?? null,
            ]);
        }

        DB::commit();

        return redirect()->route('distribusi.index')
            ->with('success', 'Data distribusi berhasil diperbarui.');
    } catch (\Exception $e) {
        DB::rollBack();

        return redirect()->back()
            ->withInput()
            ->with('error', 'Gagal memperbarui data distribusi: ' . $e->getMessage());
    }
}




public function destroy(string $kode)
{
    try {
        DB::beginTransaction();

        $distribusiHeader = DistribusiHeader::where('kode', $kode)->first();

        if (!$distribusiHeader) {
            throw new \Exception('Data distribusi tidak ditemukan');
        }

        $distribusiDetail = DistribusiDetail::where('kode', $distribusiHeader->kode)->get();

        $stockTables = [
            'gudang' => 'xtb_stok',
            'gudang1' => 'xtb_stok1',
            'gudang2' => 'xtb_stok2',
            'gudang3' => 'xtb_stok3'
        ];

        $sourceTable = $stockTables[$distribusiHeader->gudang_asal] ?? 'xtb_stok';
        $destTable = $stockTables[$distribusiHeader->gudang_tujuan] ?? 'xtb_stok';

        foreach ($distribusiDetail as $detail) {
            DB::table($sourceTable)
                ->where('kode_barang', $detail->kode_barang)
                ->increment('stok', $detail->quantity);

            DB::table($destTable)
                ->where('kode_barang', $detail->kode_barang)
                ->decrement('stok', $detail->quantity);
        }

        DistribusiDetail::where('kode', $distribusiHeader->kode)->delete();
        $distribusiHeader->delete();

        DB::commit();

        return response()->json(['message' => 'Data berhasil dihapus dan stok berhasil dikembalikan'], 200);
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Gagal menghapus data distribusi: ' . $e->getMessage());
        return response()->json(['message' => 'Gagal menghapus data: ' . $e->getMessage()], 500);
    }
}

public function show($kode)
{
    // Mengambil data distribusi header berdasarkan kode
    $distribusiHeader = DB::table('distribusi_header')->where('kode', $kode)->first();

    // Jika data distribusi tidak ditemukan, redirect dengan pesan error
    if (!$distribusiHeader) {
        return redirect()->route('distribusi.index')->with('error', 'Data distribusi tidak ditemukan.');
    }

    // Mengambil distribusi detail dengan kode yang sama
    $distribusiDetail = DB::table('distribusi_detail')->where('kode', $kode)->get();

    // Pastikan kode distribusi tersedia, atau gunakan nilai fallback
    $kodeDistribusi = $distribusiHeader->kode ?? 'Tidak ada kode';

    // Mengirim data ke view
    return view('distribusi.show', compact('distribusiHeader', 'distribusiDetail', 'kodeDistribusi'));
}


}


