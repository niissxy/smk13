<?php

namespace App\Http\Controllers;

use App\Models\KelompokBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use GuzzleHttp\RetryMiddleware;
use App\Http\Controllers\Controller;
use App\Models\GolonganBarang;
use App\Models\User;

class KelompokBarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
{
    $this->middleware('auth');
}

    public function index()
    {
        $kelompok = DB::table('kelompok_barang')
        ->leftJoin('xtb_golongan', 'xtb_golongan.id_golongan', '=', 'kelompok_barang.id_golongan')
        ->select(
            'kelompok_barang.*',
            'xtb_golongan.id_golongan as nama_golongan'
        )
        ->get();

    return view('kelompok.index', ['kelompok' => $kelompok]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $golongan = DB::table('xtb_golongan')->get();
        $user = User::all();
        return view('kelompok.create', ['golongan' => $golongan, 'user' => $user]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = User::all();
        $user = auth()->user();

        $kelompok = [
            'id_kelompok' => $request->id_kelompok,
            'id_golongan' => $request->id_golongan,
            'nama_kelompok' => $request->nama_kelompok,
            'deskripsi' => $request->deskripsi,
            'created_at' => now(),
            'created_id' => $user->name,
        ];

        $kelompok = KelompokBarang::create($kelompok);
        if ($kelompok) {
            return redirect()->route('kelompok.index')->with('success','Data berhasil ditambahkan');
        } else {
            return redirect()->route('kelompok.index')->with('error', 'Data gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id_kelompok)
    {
        $golongan = GolonganBarang::all();
        $user = User::all();
        $kelompok = KelompokBarang::where('id_kelompok', $id_kelompok)->first();
        return view('kelompok.edit', [
            'golongan' => $golongan,
            'user' => $user,
            'kelompok' => $kelompok
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id_kelompok)
    {
        $user = auth()->user();
        $data = [
            'id_kelompok' => $request->id_kelompok,
            'id_golongan' => $request->id_golongan,
            'nama_kelompok' => $request->nama_kelompok,
            'deskripsi' => $request->deskripsi,
            'updated_at' => now(), // Waktu diperbarui saat ini/ Nama pembuat
            'updated_id' => $user->name, // Nama yang memperbarui, bisa diisi sama pada saat pembuatan
        ];

        KelompokBarang::where('id_kelompok', $id_kelompok)->update($data);

        if ($data) {
            return redirect()->route('kelompok.index')->with('success', 'Data berhasil diubah');
        } else {
            return redirect()->route('kelompok.index')->with('error', 'Data gagal diubah');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id_kelompok)
    {
        $kelompok = DB::table('kelompok_barang')->where('id_kelompok', $id_kelompok)->delete();
        if ($kelompok) {
            return redirect('kelompok')->withSuccess('Data kelompok barang berhasil dihapus.');
        } else {
            return redirect('kelompok')->with('error', 'Data kelompok barang gagal dihapus.');
        }
    }
}
