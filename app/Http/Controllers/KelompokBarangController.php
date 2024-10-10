<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use GuzzleHttp\RetryMiddleware;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KelompokBarang;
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
        $kelompokBarang = KelompokBarang::all();
        return view('kelompokBarang.index', ['kelompokBarang' => $kelompokBarang]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $kelompok = KelompokBarang::all();
        $user = User::all();
        return view('kelompokBarang.create', ['user' => $user]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = User::all();
        $user = auth()->user();

        $kelompokBarang = [
            'id_kelompok' => $request->id_kelompok,
            'id_golongan' => $request->id_golongan,
            'nama_kelompok' => $request->nama_kelompok,
            'deskripsi' => $request->deskripsi,
            'created_at' =>  now(),
            'created_id' => $user->name,
        ];

        $kelompokBarang = KelompokBarang::create($kelompokBarang);
        if ($kelompokBarang) {
            return redirect()->route('kelompokBarang.index')->with('success', 'Data berhasil ditambahkan');
        } else {
            return redirect()->route('kelompokBarang.index')->with('error', 'Data gagal ditambahkan');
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
        $user = User::all();
        $kelompokBarang = KelompokBarang::where('id_kelompok', $id_kelompok)->first();
        return view('kelompokBarang/edit', [
            'user' => $user,
            'kelompokBarang' => $kelompokBarang
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id_kelompok)
    {
        $user = auth()->user();
        $kelompokBarang = [
            'id_kelompok' => $request->id_kelompok,
            'id_golongan' => $request->id_golongan,
            'nama_kelompok' => $request->nama_kelompok,
            'deskripsi' => $request->deskripsi,
            'updated_at' => now(),
            'updated_id' => $user->name,
        ];

        KelompokBarang::where('id_kelompok', $id_kelompok)->update($kelompokBarang);

        if ($kelompokBarang) {
            return redirect()->route('kelompokBarang.index')->with('success', 'Data berhasil diubah');
        } else {
            return redirect()->route('kelompokBarang.index')->with('error', 'Data gagal diubah');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id_kelompok)
    {
        $kelompokBarang = DB::table('kelompok_barang')->where('id_kelompok', $id_kelompok)->delete();
        return redirect('kelompokBarang')->with('status', 'Data Kelompok Barang berhasil dihapus..');
    }
}
