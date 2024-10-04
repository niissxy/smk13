<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Jenis;
use App\Models\Pengguna;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //dd('index');
        $barang = Barang::all();
        return view('barang.index', ['barang' => $barang]);  //passing parameter asosiasi
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenis = Jenis::all();
        $pengguna = Pengguna::all();
        return view('barang.create', ['jenis' => $jenis, 'pengguna' => $pengguna]);
        // return view('barang/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd('store');
        $data = [
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'satuan' => $request->satuan,
            'stok' => $request->stok,
            'harga_jual' => $request->harga_jual,
            'id_jenis' => $request->id_jenis,
            'user_id' => $request->user_id
        ];

        Barang::create($data);

        if ($data) {
            return redirect()->route('barang.index')->with('success', 'Data berhasil ditambahkan');
        } else {
            return redirect()->route('barang.index')->with('error', 'Data gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        //
        $barang = Barang::all();
        return view('barang.show', compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $kode_barang)
    {
        // dd('edit');
        $jenis = Jenis::all();
        $pengguna = Pengguna::all();
        $barang = Barang::where('kode_barang', $kode_barang)->first();
        return  view('barang/edit', [
            'jenis' => $jenis,
            'pengguna' => $pengguna,
            'barang' => $barang
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $kode_barang)
    {
        $data = [
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'satuan' => $request->satuan,
            'stok' => $request->stok,
            'harga_jual' => $request->harga_jual,
            'id_jenis' => $request->id_jenis,
            'user_id' => $request->user_id
        ];

        Barang::where('kode_barang', $kode_barang)->update($data);

        if ($data) {
            return redirect()->route('barang.index')->with('success', 'Data berhasil ditambahkan');
        } else {
            return redirect()->route('barang.index')->with('error', 'Data gagal ditambahkan');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $kode_barang)
    {
        // dd('delete');
        $barang = DB::table('xtb_barang')->where('kode_barang', $kode_barang)->delete();
        return  redirect('barang')->with('status', 'Data barang berhasil dihapus..');
    }
}
