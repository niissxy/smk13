<?php

namespace App\Http\Controllers;

use App\Models\Satuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use GuzzleHttp\RetryMiddleware;
use App\Http\Controllers\Controller;
use App\Models\User;

class SatuanController extends Controller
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
        ->leftJoin('users', 'users.id', '=', 'xtb_satuan.created_id')
        ->select('xtb_satuan.*', 'users.name as created_id')
        ->get();

        return view('satuan.index', ['satuan' => $satuan]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = User::all();
        return view('Satuan.create', ['user' => $user]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        $data = [
            'id_satuan' => $request->id_satuan,
            'deskripsi' => $request->deskripsi,
            'satuan' => $request->satuan,
            'created_at' => now(), // Waktu dibuat saat ini // Waktu diperbarui saat ini
            'created_id' => $user->name// Nama pembuat // Nama yang memperbarui, bisa diisi sama pada saat pembuatan
        ];
    
        $data = Satuan::create($data); // Menggunakan model satuan
    
        if ($data) {
            return redirect()->route('satuan.index')->with('success', 'Data berhasil ditambahkan');
        } else {
            return redirect()->route('satuan.index')->with('error', 'Data gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Satuan $satuan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id_satuan)
    {
        $user = User::all();
        $satuan = Satuan::where('id_satuan', $id_satuan)->first();
        return view('satuan.edit', [
            'user' => $user,
            'satuan' => $satuan
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id_satuan)
    {
        $user = auth()->user();

        $satuanData = [
            'id_satuan' => $request->id_satuan,
            'deskripsi' => $request->deskripsi,
            'satuan' => $request->satuan,
            'updated_at' => now(),
            'updated_id' => $user->name,
        ];
    
        $satuan = Satuan::where('id_satuan', $id_satuan)->update($satuanData);
    
        if ($satuan) {
            return redirect()->route('satuan.index')->with('success', 'Data berhasil diperbarui');
        } else {
            return redirect()->route('satuan.index')->with('error', 'Data gagal diperbarui');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id_satuan)
{
    // Hapus data satuan berdasarkan objek yang diterima
    $satuan = Satuan::where('id_satuan', $id_satuan)->delete();

    if ($satuan) {
        return redirect('satuan')->withSuccess('Data satuan berhasil dihapus.');
    } else {
        return redirect('satuan')->with('error', 'Data satuan gagal dihapus.');
    }
}

} 