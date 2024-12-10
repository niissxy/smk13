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
                'xtb_stok.stok as stok_barang',
                'xtb_satuan.satuan as satuan_barang'
            )
            ->get();

        return view('barang.index', ['barang' => $barang]);
    }

    public function create()
    {
        $jenis = Jenis::all();
        $user = User::all();
        $satuan = DB::table('xtb_satuan')->get();
        return view('barang.create', ['jenis' => $jenis, 'user' => $user, 'satuan' => $satuan]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $barangData = [
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'satuan' => $request->satuan,
            'stok' => 0,
            'harga_jual' => $request->harga_jual,
            'id_jenis' => $request->id_jenis,
            'created_at' => now(),
            'created_id' => $user->name,
            'user_id' => $user->id,
        ];

        $barang = Barang::create($barangData);

        $stokData = [
            'kode_barang' => $request->kode_barang,
            'stok' => $request->stok,
            'created_at' => now(),
            // 'updated_at' => now(), // Tidak mengisi kolom updated_at
            // 'user_id' => $user->id, // Tidak mengisi kolom user_id
        ];

        DB::table('xtb_stok')->insert($stokData);

        if ($barang) {
            return redirect()->route('barang.index')->with('success', 'Data berhasil ditambahkan');
        } else {
            return redirect()->route('barang.index')->with('error', 'Data gagal ditambahkan');
        }
    }

    public function edit(string $kode_barang)
    {
        $jenis = Jenis::all();
        $user = User::all();
        $satuan = DB::table('xtb_satuan')->get();
        $barang = Barang::where('kode_barang', $kode_barang)->first();
        return view('barang.edit', [
            'jenis' => $jenis,
            'user' => $user,
            'barang' => $barang,
            'satuan' => $satuan
        ]);
    }

    public function update(Request $request, string $kode_barang)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu.');
        }

        $barangData = [
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'satuan' => $request->satuan,
            'harga_jual' => $request->harga_jual,
            'id_jenis' => $request->id_jenis,
            'updated_at' => now(),
            'updated_id' => $user->name,
            'user_id' => $user->id,
        ];

        $barang = Barang::where('kode_barang', $kode_barang)->update($barangData);

        $stokData = [
            'kode_barang' => $request->kode_barang,
            'stok' => $request->stok,
            // 'updated_at' => now(), // Tidak mengisi kolom updated_at
        ];

        $existingStok = DB::table('xtb_stok')->where('kode_barang', $request->kode_barang)->first();
        if ($existingStok) {
            DB::table('xtb_stok')->where('kode_barang', $request->kode_barang)->update($stokData);
        } else {
            DB::table('xtb_stok')->insert($stokData);
        }

        if ($barang) {
            return redirect()->route('barang.index')->with('success', 'Data berhasil diperbarui');
        } else {
            return redirect()->route('barang.index')->with('error', 'Data gagal diperbarui');
        }
    }

    public function destroy(string $kode_barang)
    {
        $barang = Barang::where('kode_barang', $kode_barang)->delete();

        $stok = DB::table('xtb_stok')->where('kode_barang', $kode_barang)->delete();

        if ($barang && $stok) {
            return redirect('barang')->withSuccess('Data barang berhasil dihapus.');
        } else {
            return redirect('barang')->with('error', 'Data barang gagal dihapus.');
        }
    }
}
