<?php

namespace App\Http\Controllers;

use App\Models\GolonganBarang;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class GolonganBarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $golongan = GolonganBarang::all();
        return view('golongan.index', ['golongan' => $golongan]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = User::all();
        return view('golongan.create', ['user' => $user]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_golongan' => 'required|unique:xtb_golongan',
            'nama_golongan' => 'required',
        ], [
            'id_golongan.required' => 'ID Golongan harus diisi',
            'id_golongan.unique' => 'ID Golongan sudah ada',
            'nama_golongan.required' => 'Golongan Barang harus diisi',
        ]);

        // Mendapatkan informasi pengguna yang sedang login
        $user = User::all();
        $user = auth()->user(); // Mengambil user yang sedang login

        $data = [
            'id_golongan' => $request->id_golongan,
            'nama_golongan' => $request->nama_golongan,
            'created_at' => now(), // Waktu dibuat saat ini
            'created_id' => $user->name, // Nama pembuat
            // 'updated_at' => now(), // Waktu diperbarui saat ini
            // 'updated_id' => $user->name, // Nama yang memperbarui, bisa diisi sama pada saat pembuatan
        ];

        $data = GolonganBarang::create($data);

        if ($data) {
            return redirect()->route('golongan.index')->with('success', 'Data berhasil ditambahkan');
        } else {
            return redirect()->route('golongan.index')->with('error', 'Data gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id_golongan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id_golongan)
    {
        // $user = User::all();
        // $jenis = DB::table('xtb_jenis_barang')->where('id_jenis', $id_jenis)->first();
        // return  view('jenis/edit', [
        //     'user' => $user,
        //     'jenis' => $jenis
        // ]);

        $user = User::all();
        $golongan = DB::table('xtb_golongan')->where('id_golongan', $id_golongan)->first();
        return view('golongan/edit', [
            'user' => $user,
            'golongan' => $golongan
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id_golongan) 
    {
        $user = auth()->user();
        $data = [
            'id_golongan' => $request->id_golongan,
            'nama_golongan' => $request->nama_golongan,
            'updated_at' => now(), // Waktu diperbarui saat ini
            'updated_id' => $user->name, // Nama yang memperbarui, bisa diisi sama pada saat pembuatan
        ];

        GolonganBarang::where('id_golongan', $id_golongan)->update($data);

        if ($data) {
            return redirect()->route('golongan.index')->with('success', 'Data berhasil diubah');
        } else {
            return redirect()->route('golongan.index')->with('error', 'Data gagal diubah');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id_golongan)
    {
        $golongan = DB::table('xtb_golongan')->where('id_golongan', $id_golongan)->delete();
        return redirect()->route('golongan.index')->with('status', 'Data golongan barang berhasil dihapus.');
    }
}
