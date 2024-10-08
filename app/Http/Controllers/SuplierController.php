<?php

namespace App\Http\Controllers;

use App\Models\Suplier;
use App\Models\User;
use GuzzleHttp\RetryMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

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
        return view('suplier.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'id_suplier' => 'required|unique:xtb_suplier',
        'nama_suplier' => 'required',
        'alamat_suplier' => 'required',
        'telepon_suplier' => 'required',
        'top' => 'required',
    ], [
        'id_suplier.required' => 'ID Suplier harus diisi',
        'id_suplier.unique' => 'ID Suplier sudah ada',
        'nama_suplier.required' => 'Nama Suplier harus diisi',
        'alamat_suplier.required' => 'Alamat Suplier harus diisi',
        'telepon_suplier.required' => 'Telepon Suplier harus diisi',
        'top.required' => 'Term Of Payment harus diisi', 
    ]);

    // Mendapatkan informasi pengguna yang sedang login
    $user = User::all();
    $user = auth()->user(); // Mengambil user yang sedang login

    $suplier = [
        'id_suplier' => $request->id_suplier,
        'nama_suplier' => $request->nama_suplier,
        'alamat_suplier' => $request->alamat_suplier,
        'telepon_suplier' => $request->telepon_suplier,
        'top' => $request->top,
        'created_at' => now(),
        'created_id' => $user->name,
        'update_at' => now(),
        'update_id' => $user->name,
        'user_id' => $user->id,
    ];

    $suplier = Suplier::create($suplier);

    if ($suplier) {
        return redirect()->route('suplier.index')->with('success', 'Data Suplier berhasil ditambahkan');
    } else {
        return redirect()->route('suplier.index')->with('error', 'Data Suplier gagal ditambahkan');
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
        $suplier = DB::table('xtb_suplier')->where('id_suplier', $id_suplier)->first();
        return  view('suplier/edit', compact('suplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id_suplier)
    {
        $user = User::all();
        $user = auth()->user(); // Mengambil user yang sedang login
    
        $suplier = [
            'id_suplier' => $request->id_suplier,
            'nama_suplier' => $request->nama_suplier,
            'alamat_suplier' => $request->alamat_suplier,
            'telepon_suplier' => $request->telepon_suplier,
            'top' => $request->top,
            'created_at' => now(),
            'created_id' => $user->name,
            'update_at' => now(),
            'update_id' => $user->name,
            'user_id' => $user->id,
        ];
    
        $suplier = Suplier::create($suplier);
    
        if ($suplier) {
            return redirect()->route('suplier.index')->with('success', 'Data Suplier berhasil ditambahkan');
        } else {
            return redirect()->route('suplier.index')->with('error', 'Data Suplier gagal ditambahkan');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id_suplier)
    {
        $suplier = DB::table('xtb_suplier')->where('id_suplier', $id_suplier)->delete();
        return redirect('suplier')->with('status', 'Data suplier berhasil dihapus..');
    }
}
