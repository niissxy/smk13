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
        
        // Mengambil data barang yang ada pada gudang
        $barang = DB::table('xtb_barang')
            ->leftJoin('xtb_stok', 'xtb_barang.kode_barang', '=', 'xtb_stok.kode_barang')
            ->select(
                'xtb_barang.kode_barang',
                'xtb_barang.nama_barang',
                DB::raw('COALESCE(xtb_stok.stok, 0) AS stok_barang') // Default ke 0 jika stok null
            )
            ->get();

        
        // Mengambil data stok dari xtb_stok
        $stok = DB::table('xtb_stok')->get();
        

        return view('distribusi.create', compact( 'barang', 'stok'));
    }


    public function store(Request $request)
{
    try {
        // Validasi input data
        $request->validate([
            'kode' => 'required|string|max:255|unique:distribusi_header',
            'tanggal' => 'required|date',
            'gudang_tujuan' => 'required|string',
            'keterangan_header' => 'required|string|max:255',
            'quantity' => 'required|array',
            'quantity.*' => 'required|integer|min:1',
            'kode_barang' => 'required|array',
            'kode_barang.*' => 'required|string',
        ]);

        // Mulai transaksi untuk menyimpan data
        DB::beginTransaction();

        // Simpan Header Distribusi
        $distribusiHeader = DistribusiHeader::create([
            'kode' => $request->kode,
            'tanggal' => $request->tanggal,
            'gudang_tujuan' => $request->gudang_tujuan,
            'keterangan_header' => $request->keterangan_header,
        ]);

        // Cek jika penyimpanan header gagal
        if (!$distribusiHeader) {
            throw new \Exception('Gagal menyimpan header distribusi');
        }

        // Iterasi setiap barang yang ada untuk disimpan di detail distribusi
        foreach ($request->kode_barang as $key => $kode_barang) {
            $quantity = $request->quantity[$key];

            // Cek apakah stok barang tersedia di gudang asal
            $barangStok = DB::table('xtb_stok')->where('kode_barang', $kode_barang)->first();
            if (!$barangStok || $barangStok->stok < $quantity) {
                throw new \Exception("Stok tidak mencukupi untuk barang {$kode_barang}");
            }

            // Kurangi stok di gudang asal
            DB::table('xtb_stok')
                ->where('kode_barang', $kode_barang)
                ->update([
                    'stok' => DB::raw("stok - {$quantity}"),
                ]);

            // Tentukan nama tabel stok tujuan berdasarkan gudang tujuan
            $stockTableTujuan = 'xtb_stok' . substr($request->gudang_tujuan, -1);

            // Tambahkan stok ke gudang tujuan (xtb_stok1, xtb_stok2, dst)
            $barangTujuan = DB::table($stockTableTujuan)->where('kode_barang', $kode_barang)->first();
            if ($barangTujuan) {
                // Jika barang sudah ada di gudang tujuan, tambahkan stok
                DB::table($stockTableTujuan)
                    ->where('kode_barang', $kode_barang)
                    ->update([
                        'stok' => DB::raw("stok + {$quantity}"),
                    ]);
            } else {
                // Jika barang belum ada di gudang tujuan, buat entri baru
                DB::table($stockTableTujuan)->insert([
                    'kode_barang' => $kode_barang,
                    'nama_barang' => DB::table('xtb_barang')->where('kode_barang', $kode_barang)->value('nama_barang'),
                    'stok' => $quantity,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Simpan Detail Distribusi
            DistribusiDetail::create([
                'kode' => $request->kode, // Menggunakan kode untuk relasi
                'kode_barang' => $kode_barang,
                'nama_barang' => DB::table('xtb_barang')->where('kode_barang', $kode_barang)->value('nama_barang'),
                'quantity' => $quantity,
                'keterangan' => $request->keterangan[$key] ?? null,
            ]);
        }

        // Commit transaksi jika tidak ada error
        DB::commit();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('distribusi.index')
            ->with('success', 'Data distribusi berhasil disimpan dan stok berhasil diperbarui.');
    } catch (\Exception $e) {
        // Rollback transaksi jika terjadi error
        DB::rollBack();

        // Tampilkan pesan error jika terjadi masalah
        return redirect()->back()
            ->withInput()
            ->with('error', 'Gagal menyimpan data distribusi: ' . $e->getMessage());
    }
}








    public function edit(string $kode_barang)
    {
        $jenis = Jenis::all();
        $satuan = DB::table('xtb_satuan')->get();
        $barang = Barang::where('kode_barang', $kode_barang)->firstOrFail();
        return view('barang.edit', compact('jenis', 'satuan', 'barang'));
    }

    public function update(Request $request, string $kode_barang)
    {
        $user = auth()->user();

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'harga_jual' => 'required|numeric|min:0',
            'id_jenis' => 'required|integer',
            'stok_barang' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($request, $user, $kode_barang) {
                Barang::where('kode_barang', $kode_barang)->update([
                    'nama_barang' => $request->nama_barang,
                    'satuan' => $request->satuan,
                    'harga_jual' => $request->harga_jual,
                    'id_jenis' => $request->id_jenis,
                    'updated_at' => now(),
                    'updated_id' => $user->name,
                    'user_id' => $user->id,
                ]);

                DB::table('xtb_stok')->updateOrInsert(
                    ['kode_barang' => $kode_barang],
                    [
                        'stok_barang' => $request->stok_barang ?? 0,
                        'updated_at' => now(),
                    ]
                );
            });

            return redirect()->route('barang.index')->with('success', 'Data berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui: ' . $e->getMessage());
        }
    }

    public function destroy(string $kode)
{
    try {
        DB::beginTransaction();

        // Ambil data distribusi berdasarkan kode
        $distribusiHeader = DistribusiHeader::where('kode', $kode)->first();

        if (!$distribusiHeader) {
            throw new \Exception('Data distribusi tidak ditemukan');
        }

        // Ambil data distribusi detail terkait
        $distribusiDetail = DistribusiDetail::where('kode', $distribusiHeader->kode)->get();

        foreach ($distribusiDetail as $detail) {
            // Kembalikan stok barang yang terdistribusi ke gudang asal
            DB::table('xtb_stok')
                ->where('kode_barang', $detail->kode_barang)
                ->increment('stok', $detail->quantity);  // Mengembalikan stok ke gudang asal

            // Tentukan nama tabel stok tujuan berdasarkan gudang tujuan (xtb_stok1, xtb_stok2, dst)
            $stockTableTujuan = 'xtb_stok' . substr($distribusiHeader->gudang_tujuan, -1);

            // Kurangi stok yang ada di tabel stok tujuan (gudang tujuan)
            DB::table($stockTableTujuan)
                ->where('kode_barang', $detail->kode_barang)
                ->decrement('stok', $detail->quantity);  // Mengembalikan stok di gudang tujuan
        }

        // Hapus detail distribusi
        DistribusiDetail::where('kode', $distribusiHeader->kode)->delete();

        // Hapus header distribusi
        $distribusiHeader->delete();

        // Commit transaksi jika semua berhasil
        DB::commit();

        // Kembalikan response sukses
        return response()->json(['message' => 'Data berhasil dihapus dan stok berhasil dikembalikan'], 200);
    } catch (\Exception $e) {
        // Rollback transaksi jika terjadi kesalahan
        DB::rollBack();
        Log::error('Gagal menghapus data distribusi: ' . $e->getMessage());
        return response()->json(['message' => 'Gagal menghapus data: ' . $e->getMessage()], 500);
    }
}

public function show($kode)
{
    // Pastikan nama relasi sesuai dengan yang ada di model
    $distribusiHeader = DistribusiHeader::with(['distribusiDetail'])->findOrFail($kode);

    return view('distribusi.show', compact('distribusiHeader'));
}









    // public function getStok($kode_barang)
    // {
    //     $stok = DB::table('xtb_stok')
    //         ->where('kode_barang', $kode_barang)
    //         ->value('stok'); // Mengambil nilai stok untuk kode_barang tertentu
    
    //     // Jika stok tidak ditemukan, kembalikan nilai 0
    //     return response()->json([
    //         'stok' => $stok ?? 0,
    //     ]);
    // }
}

