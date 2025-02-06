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
        
        $barang = DB::table('xtb_barang')
            ->leftJoin('xtb_stok', 'xtb_barang.kode_barang', '=', 'xtb_stok.kode_barang')
            ->select(
                'xtb_barang.kode_barang',
                'xtb_barang.nama_barang',
                DB::raw('COALESCE(xtb_stok.stok, 0) AS stok_barang')
            )
            ->get();

        $stok = DB::table('xtb_stok')->get();
        

        return view('distribusi.create', compact( 'barang', 'stok'));
    }


    public function store(Request $request)
{
    try {
        $request->validate([
            // 'kode' => 'required|string|max:255|unique:distribusi_header',
            'tanggal' => 'required|date',
            'gudang_tujuan' => 'required|string',
            'keterangan_header' => 'required|string|max:255',
            'quantity' => 'required|array',
            'quantity.*' => 'required|integer|min:1',
            'kode_barang' => 'required|array',
            'kode_barang.*' => 'required|string',
        ]);

        DB::beginTransaction();

        // menyimpan header distribusi
        $distribusiHeader = DistribusiHeader::create([
            'kode' => $request->kode,
            'tanggal' => $request->tanggal,
            'gudang_tujuan' => $request->gudang_tujuan,
            'keterangan_header' => $request->keterangan_header,
        ]);

        //  jika penyimpanan header gagal maka kembalikan ke halaman awal
        if (!$distribusiHeader) {
            throw new \Exception('Gagal menyimpan header distribusi');
        }

        foreach ($request->kode_barang as $key => $kode_barang) {
            $quantity = $request->quantity[$key];

            // mengecek apakah stok barang tersedia di gudang asal
            $barangStok = DB::table('xtb_stok')->where('kode_barang', $kode_barang)->first();
            if (!$barangStok || $barangStok->stok < $quantity) {
                throw new \Exception("Stok tidak mencukupi untuk barang {$kode_barang}");
            }

            // mengurangi stok barang di gudang asal
            DB::table('xtb_stok')
                ->where('kode_barang', $kode_barang)
                ->update([
                    'stok' => DB::raw("stok - {$quantity}"),
                ]);

            // menentukan nama tabel stok tujuan berdasarkan gudang tujuan
            $stockTableTujuan = 'xtb_stok' . substr($request->gudang_tujuan, -1);

            // menambahkan stok ke gudang tujuan
            $barangTujuan = DB::table($stockTableTujuan)->where('kode_barang', $kode_barang)->first();
            // jika barang sudah ada di gudang tujuan, tambahkan stok
            if ($barangTujuan) {
                DB::table($stockTableTujuan)
                    ->where('kode_barang', $kode_barang)
                    ->update([
                        'stok' => DB::raw("stok + {$quantity}"),
                    ]);
            // jika barang belum ada di gudang tujuan, buat entri baru
            } else {
                DB::table($stockTableTujuan)->insert([
                    'kode_barang' => $kode_barang,
                    'nama_barang' => DB::table('xtb_barang')->where('kode_barang', $kode_barang)->value('nama_barang'),
                    'stok' => $quantity,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // menyimpan Detail Distribusi
            DistribusiDetail::create([
                'kode' => $request->kode,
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



    public function edit(string $kode_barang)
    {

    }

    public function update(Request $request, string $kode_barang)
    {
        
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

        foreach ($distribusiDetail as $detail) {
            // mengembalikan stok barang yang terdistribusi ke gudang asal
            DB::table('xtb_stok')
                ->where('kode_barang', $detail->kode_barang)
                ->increment('stok', $detail->quantity);

            $stockTableTujuan = 'xtb_stok' . substr($distribusiHeader->gudang_tujuan, -1);

            DB::table($stockTableTujuan)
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
    $distribusiHeader = DistribusiHeader::with(['distribusiDetail'])->findOrFail($kode);

    return view('distribusi.show', compact('distribusiHeader'));
}


}

