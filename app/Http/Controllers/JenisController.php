<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use GuzzleHttp\RetryMiddleware;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class JenisController extends Controller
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
        $jenis = Jenis::all();
        return view('jenis.index', ['jenis' => $jenis]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jenis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_jenis' => 'required|unique:xtb_jenis_barang',
            'jenis_barang' => 'required',
        ], [
            'id_jenis.required' => 'ID Jenis harus diisi',
            'id_jenis.unique' => 'ID Jenis sudah ada',
            'jenis_barang.required' => 'Jenis Barang harus diisi',
        ]);

        // Mendapatkan informasi pengguna yang sedang login
        $user = auth()->user(); // Mengambil user yang sedang login

        $data = [
            'id_jenis' => $request->id_jenis,
            'jenis_barang' => $request->jenis_barang,
            'created_at' => now(), // Waktu dibuat saat ini
            'created_id' => $user->name, // Nama pembuat
            'updated_at' => now(), // Waktu diperbarui saat ini
            'updated_id' => $user->name, // Nama yang memperbarui, bisa diisi sama pada saat pembuatan
        ];

        $data = Jenis::create($data);

        if ($data) {
            return redirect()->route('jenis.index')->with('success', 'Data berhasil ditambahkan');
        } else {
            return redirect()->route('jenis.index')->with('error', 'Data gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Jenis $jenis)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id_jenis)
    {
        $jenis = DB::table('xtb_jenis_barang')->where('id_jenis', $id_jenis)->first();
        return  view('jenis/edit', compact('jenis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id_jenis)
    {
        try {
            $affected = DB::table('xtb_jenis_barang')->where('id_jenis', $id_jenis)
            ->update([
                'jenis_barang' => $request->jenis_barang
            ]);
            return redirect('jenis')->with('status', 'Data Jenis Barang berhasil diubah..');
        } catch (\Illuminate\Database\QueryException $ex) {
            return redirect('jenis')->with('status', 'Data Jenis Barang gagal diubah..');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id_jenis)
    {
        Jenis::where('id_jenis', $id_jenis)->delete();
        return redirect('jenis.index')->with('succes', 'berhasil dihapus');
    }
}
