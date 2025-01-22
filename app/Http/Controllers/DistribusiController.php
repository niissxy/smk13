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
    $request->validate([
        'gudang_asal' => 'required',
        'barang' => 'required|array',
    ]);

    $tables = [
        'gudang1' => 'xtb_gudang1',
        'gudang2' => 'xtb_gudang2',
        'gudang3' => 'xtb_gudang3',
    ];

    $tableName = $tables[$request->gudang_asal];

    foreach ($request->barang as $barang) {
        $exists = DB::table($tableName)
            ->where('kode_barang', $barang)
            ->exists();

        if (!$exists) {
            return back()->withErrors(['barang' => 'Barang tidak valid untuk gudang asal yang dipilih.']);
        }
    }

    // Lakukan penyimpanan data distribusi
    DB::transaction(function () use ($request) {
        $header = DistribusiHeader::create([
            'kode' => $request->kode,
            'tanggal' => $request->tanggal,
            'gudang_asal' => $request->gudang_asal,
            'keterangan' => $request->keterangan,
            'created_by' => auth()->user()->id,
        ]);

        foreach ($request->barang as $key => $barang) {
            DistribusiDetail::create([
                'header_id' => $header->id,
                'kode_barang' => $barang,
                'quantity' => $request->quantity[$key],
                'keterangan' => $request->keterangan[$key] ?? '',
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

    public function getBarangByGudang($gudang)
    {
        // Map gudang ke nama tabel
        $tables = [
            'gudang1' => 'xtb_gudang1',
            'gudang2' => 'xtb_gudang2',
            'gudang3' => 'xtb_gudang3',
        ];

        // Periksa apakah gudang valid
        if (!array_key_exists($gudang, $tables)) {
            return response()->json(['error' => 'Gudang tidak valid'], 400);
        }

        // Ambil nama tabel
        $tableName = $tables[$gudang];

        // Ambil data nama barang dari tabel yang sesuai
        $barang = DB::table($tableName)->select('kode_barang', 'nama_barang')->get();

        return response()->json($barang);
    }

}
