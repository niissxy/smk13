<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use GuzzleHttp\RetryMiddleware;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Jenis;
use App\Models\User;
use App\Models\SatuanBarang;

class BarangController extends Controller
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
        //dd('index');
        $barang = DB::table('xtb_barang')
    ->leftJoin('users', 'users.id', '=', 'xtb_barang.user_id')
    ->leftJoin('xtb_stok', DB::raw('xtb_stok.kode_barang COLLATE utf8mb4_unicode_ci'), '=', DB::raw('xtb_barang.kode_barang COLLATE utf8mb4_unicode_ci'))
    ->leftJoin('xtb_satuan', 'xtb_satuan.id', '=', 'xtb_barang.satuan') // Join ke tabel satuan
    ->select(
        'xtb_barang.*', 
        'users.name as user_name', 
        'xtb_stok.stok as stok_barang', 
        'xtb_satuan.nama_satuan' // Mengambil nama satuan dari tabel xtb_satuan
    )
    ->get();



        return view('barang.index', ['barang' => $barang]);  //passing parameter asosiasi
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenis = Jenis::all();
        $user = User::all();
        $satuan = SatuanBarang::all();
        return view('barang.create', ['jenis' => $jenis, 'user' => $user, 'satuan' => $satuan]);
        // return view('barang/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = User::all();
        $satuan = SatuanBarang::all();
        $user = auth()->user();
    
        $data = [
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'satuan' => $satuan->satuan,
            'stok' => $request->stok,
            'harga_jual' => $request->harga_jual,
            'id_jenis' => $request->id_jenis,
            'created_at' => now(), // Waktu dibuat saat ini // Waktu diperbarui saat ini
            'created_id' => $user->name, // Nama pembuat // Nama yang memperbarui, bisa diisi sama pada saat pembuatan
            'user_id' => $user->id // ID pengguna yang membuat
        ];
    
        $data = Barang::create($data); // Menggunakan model Barang
    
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
       
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $kode_barang)
    {
        // dd('edit');
        $jenis = Jenis::all();
        $user = User::all();
        $satuan = SatuanBarang::all();
        $barang = Barang::where('kode_barang', $kode_barang)->first();
        return  view('barang/edit', [
            'jenis' => $jenis,
            'user' => $user,
            'satuan'=> $satuan,
            'barang' => $barang
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $kode_barang)
    {
        $satuan = SatuanBarang::all();
        $user = auth()->user();
        $data = [
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'satuan' => $satuan->satuan,
            'stok' => $request->stok,
            'harga_jual' => $request->harga_jual,
            'id_jenis' => $request->id_jenis,// Waktu dibuat saat ini
            'updated_at' => now(), // Waktu diperbarui saat ini/ Nama pembuat
            'updated_id' => $user->name, // Nama yang memperbarui, bisa diisi sama pada saat pembuatan
            'user_id' => $user->id,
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
        $barang = Barang::where('kode_barang', $kode_barang)->delete();
        if ($barang) {
            return redirect('barang')->withSuccess('Data barang berhasil dihapus..');
        } else {
            return redirect('barang')->with('error', 'Data barang gagal dihapus..');
        }
    }
}
