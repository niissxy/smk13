<?php

namespace App\Http\Controllers;

use App\Models\SatuanBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use GuzzleHttp\RetryMiddleware;
use App\Http\Controllers\Controller;
use App\Models\User;

class SatuanBarangController extends Controller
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
        $satuan = DB::table('xtb_satuan')
    ->leftJoin('users', 'users.id', '=', 'xtb_satuan.user_id')
    ->select('xtb_satuan.*', 'users.name as user_name')
    ->get();

    return view('satuan.index', ['satuan' => $satuan]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = User::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = User::all();
        $user = auth()->user();

        $data = [
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'satuan' => $request->satuan,
            'created_at' => now(), // Waktu dibuat saat ini // Waktu diperbarui saat ini
            'created_id' => $user->name, // Nama pembuat // Nama yang memperbarui, bisa diisi sama pada saat pembuatan
        ];
    
        $data = SatuanBarang::create($data); // Menggunakan model Barang
    
        if ($data) {
            return redirect()->route('barang.index')->with('success', 'Data berhasil ditambahkan');
        } else {
            return redirect()->route('barang.index')->with('error', 'Data gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(SatuanBarang $satuanBarang)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SatuanBarang $satuanBarang)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SatuanBarang $satuanBarang)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SatuanBarang $satuanBarang)
    {
        //
    }
}
