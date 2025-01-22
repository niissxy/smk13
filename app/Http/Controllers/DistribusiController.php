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
        ->select('xtb_barang.*', 'xtb_stok.stok as stok_barang')
        ->get();
        // Mengambil data stok dari xtb_stok
        $stok = DB::table('xtb_stok')->get();
        

        return view('distribusi.create', compact( 'barang', 'stok'));
    }


    public function store(Request $request)
    {

        // Validasi input data
        $request->validate([
            'kode' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'gudang_tujuan' => 'required|string',
            'keterangan_header' => 'required|string|max:255',
            'barang' => 'required|array', // Mengharuskan ada array barang
            'quantity' => 'required|array', // Mengharuskan ada array quantity
            'keterangan' => 'required|array', // Mengharuskan ada array keterangan
            'barang.*' => 'required|string', // Validasi untuk setiap barang
            'quantity.*' => 'required|integer|min:1', // Validasi untuk setiap quantity
            'keterangan_header.*' => 'nullable|string', // Validasi untuk keterangan
        ]);

        // Simpan data master
        $distribusiheader = DistribusiHeader::create([
            'kode' => $request->kode,
            'tanggal' => $request->tanggal,
            'gudang_tujuan' => $request->gudang_tujuan,
            'keterangan_header' => $request->keterangan_header,
        ]);

        // Simpan data detail (item yang ditambahkan)
        $barang = $request->barang;
        $quantity = $request->quantity;
        $keterangan = $request->keterangan;

        foreach ($barang as $index => $item) {
            // Simpan detail distribusi
            DistribusiDetail::create([
                'distribusi_id' => $distribusiheader->id, // Menghubungkan detail ke master distribusi
                'barang' => $item,
                'quantity' => $quantity[$index],
                'keterangan' => $keterangan[$index],
            ]);
        }

          

        // Redirect atau memberikan pesan sukses
        return redirect()->route('distribusi.index')->with('success', 'Data distribusi berhasil disimpan!');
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

    public function destroy(string $kode_barang)
    {
        try {
            DB::beginTransaction();

            $distribusiHeader = DistribusiHeader::where('kode', $kode_barang)->firstOrFail();
            $distribusiDetails = DistribusiDetail::where('kode', $kode_barang)->get();

            $stockTable = 'xtb_stok' . substr($distribusiHeader->gudang_asal, -1);

            foreach ($distribusiDetails as $detail) {
                DB::table($stockTable)
                    ->where('kode_barang', $detail->kode_barang)
                    ->update([
                        'stok' => DB::raw("stok + {$detail->quantity}"),
                    ]);
            }

            DistribusiDetail::where('kode', $kode_barang)->delete();
            $distribusiHeader->delete();

            DB::commit();
            return redirect()->route('distribusi.index')->with('success', 'Data distribusi berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }

        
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

