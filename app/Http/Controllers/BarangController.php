<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Jenis;
use App\Models\User;

class BarangController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $barang = DB::table('xtb_barang')
            ->leftJoin('users as creator', 'creator.id', '=', 'xtb_barang.user_id')
            ->leftJoin('users as updater', 'updater.id', '=', 'xtb_barang.updated_id')
            ->leftJoin('xtb_stok', 'xtb_stok.kode_barang', '=', 'xtb_barang.kode_barang')
            ->leftJoin('xtb_satuan', 'xtb_satuan.id_satuan', '=', 'xtb_barang.satuan')
            ->select(
                'xtb_barang.*',
                'creator.name as user_name',
                'updater.name as updated_by',
                DB::raw('IFNULL(xtb_stok.stok, 0) as stok_barang'),
                'xtb_satuan.satuan as satuan_barang'
            )
            ->get();

        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        $jenis = Jenis::all();
        $user = User::all();
        $satuan = DB::table('xtb_satuan')->get();
        return view('barang.create', compact('jenis', 'user', 'satuan'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        DB::transaction(function () use ($request, $user) {
            Barang::create([
                'kode_barang' => $request->kode_barang,
                'nama_barang' => $request->nama_barang,
                'satuan' => $request->satuan,
                'stok' => 0,
                'harga_jual' => $request->harga_jual,
                'id_jenis' => $request->id_jenis,
                'created_at' => now(),
                'created_id' => $user->name,
                'user_id' => $user->id,
            ]);

            DB::table('xtb_stok')->insert([
                'kode_barang' => $request->kode_barang,
                'stok' => $request->stok ?? 0,
                'created_at' => now(),
            ]);
        });

        return redirect()->route('barang.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(string $kode_barang)
{
    $jenis = Jenis::all();
    $user = User::all();
    $satuan = DB::table('xtb_satuan')->get();

    $barang = DB::table('xtb_barang')
        ->leftJoin('xtb_stok', 'xtb_stok.kode_barang', '=', 'xtb_barang.kode_barang')
        ->where('xtb_barang.kode_barang', $kode_barang)
        ->select(
            'xtb_barang.*',
            DB::raw('IFNULL(xtb_stok.stok, 0) as stok')
        )
        ->first();

    return view('barang.edit', compact('jenis', 'user', 'satuan', 'barang'));
}


    public function update(Request $request, string $kode_barang)
{
    $user = auth()->user();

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
                'stok' => $request->stok ?? 0 
            ]
        );
        
    });

    return redirect()->route('barang.index')->with('success', 'Data berhasil diperbarui');
}


    public function destroy(string $kode_barang)
    {
        DB::transaction(function () use ($kode_barang) {
            Barang::where('kode_barang', $kode_barang)->delete();
            DB::table('xtb_stok')->where('kode_barang', $kode_barang)->delete();
        });

        return redirect()->route('barang.index')->with('success', 'Data berhasil dihapus');
    }
    public function getBarangByGudang($gudang)
    {
    // Validasi gudang yang diterima
    $allowedGudangs = ['gudang1', 'gudang2', 'gudang3'];
    if (!in_array($gudang, $allowedGudangs)) {
        return response()->json(['error' => 'Gudang tidak valid'], 400);
    }
    
    // Tentukan nama tabel sesuai gudang
    $table = 'xtb_' . $gudang;
    
    // Ambil data barang dari tabel terkait
    $barang = DB::table($table)->select('kode_barang', 'nama_barang')->get();
    
    return response()->json($barang);
    }
}

