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
use App\Models\Satuan;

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
        // Ambil data barang dan satuan untuk dropdown
        $barang = Barang::all();
        $satuan = Satuan::all();
        
        return view('distribusi.create', compact('barang', 'satuan'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'kode' => 'required|unique:distribusi_headers,kode',
            'tanggal' => 'required|date',
            'gudang_asal' => 'required|string',
            'keterangan' => 'nullable|string',
            'barang' => 'required|array', // Menangani banyak barang
            'quantity' => 'required|array', // Menangani banyak quantity
            'satuan' => 'required|array', // Menangani banyak satuan
        ]);

        $user = auth()->user();

        // Mulai transaksi untuk memastikan integritas data
        DB::transaction(function () use ($request, $user) {
            // Simpan data header distribusi
            $distribusiHeader = DistribusiHeader::create([
                'kode' => $request->kode,
                'tanggal' => $request->tanggal,
                'gudang_asal' => $request->gudang_asal,
                'keterangan' => $request->keterangan,
                'created_by' => $user->id,
            ]);

            // Simpan data detail distribusi
            foreach ($request->barang as $key => $barang) {
                DistribusiDetail::create([
                    'header_id' => $distribusiHeader->id,
                    'kode_barang' => $barang,
                    'quantity' => $request->quantity[$key],
                    'keterangan' => $request->keterangan[$key],
                ]);
            }
        });

        return redirect()->route('distribusi.index')->with('success', 'Data distribusi berhasil disimpan');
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
