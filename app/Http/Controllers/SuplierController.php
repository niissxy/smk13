<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use GuzzleHttp\RetryMiddleware;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Suplier;
use App\Models\User;

class SuplierController extends Controller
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
        $suplier = Suplier::all();
        return view('suplier.index', ['suplier' => $suplier]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suplier = Suplier::all();
        $user = User::all();
        return view('suplier.create', ['user' => $user]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = User::all();
        $user = auth()->user();
    
        $data = [
            'id_suplier' => $request->id_suplier,
            'nama_suplier' => $request->nama_suplier,
            'alamat_suplier' => $request->alamat_suplier,
            'telepon_suplier' => $request->telepon_suplier,
            'top' => $request->top,
            'diskon_suplier' => $request->diskon_suplier,
            'created_at' => now(), // Waktu dibuat saat ini // Waktu diperbarui saat ini
            'created_id' => $user->name, // Nama pembuat // Nama yang memperbarui, bisa diisi sama pada saat pembuatan
        ];
    
        $data = Suplier::create($data); // Menggunakan model Barang
        if ($data) {
            return redirect()->route('suplier.index')->with('success', 'Data berhasil ditambahkan');
        } else {
            return redirect()->route('suplier.index')->with('error', 'Data gagal ditambahkan');
        }
    }
    


    /**
     * Display the specified resource.
     */
    public function show()
    {
       
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id_suplier)
    {
        $user = User::all();
        $suplier = Suplier::where('id_suplier', $id_suplier)->first();
        return  view('suplier/edit', [
            'user' => $user,
            'suplier' => $suplier
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id_suplier)
    {

        $user = auth()->user();
        $data = [
            'id_suplier' => $request->id_suplier,
            'nama_suplier' => $request->nama_suplier,
            'alamat_suplier' => $request->alamat_suplier,
            'telepon_suplier' => $request->telepon_suplier,
            'top' => $request->top,
            'diskon_suplier' => $request->diskon_suplier,
            'updated_at' => now(), // Waktu diperbarui saat ini/ Nama pembuat
            'updated_id' => $user->name, // Nama yang memperbarui, bisa diisi sama pada saat pembuatan
        ];

        Suplier::where('id_suplier', $id_suplier)->update($data);

        if ($data) {
            return redirect()->route('suplier.index')->with('success', 'Data berhasil diperbarui');
        } else {
            return redirect()->route('suplier.index')->with('error', 'Data gagal diperbarui');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id_suplier)
    {
        $suplier = DB::table('xtb_suplier')->where('id_suplier', $id_suplier)->delete();
        if ($suplier) {
            return redirect('suplier')->withSuccess('Data suplier berhasil dihapus.');
        } else {
            return redirect('suplier')->with('error', 'Data suplier gagal dihapus.');
        }
    }
}
