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
        $distribusi = DB::table('distribusi_header')
            ->get();

        return view('distribusi.index', compact('distribusi'));
    }

    public function create()
    {
          
        $barang = DB::table('xtb_barang')->get();
        $satuan = DB::table('xtb_satuan')->get();
        return view('barang.create', compact('barang', 'satuan'));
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
        $barang = Barang::where('kode_barang', $kode_barang)->first();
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
                    'stok_barang' => $request->stok_barang ?? 0,
                    'updated_at' => now(),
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
}
