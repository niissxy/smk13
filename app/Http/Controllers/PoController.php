<?php

namespace App\Http\Controllers;

use App\Models\Po;
use App\Models\User;
use GuzzleHttp\RetryMiddleware;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $po = Po::all();
        return view('po.index', ['po' => $po]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = User::all();
        return view('po.create', ['user' => $user]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_po' => 'required|unique:po_header',
            'tgl_po' => 'required',
            'tgl_kirim' => 'required',
            'suplier' => 'required',
            'tipe_po' => 'required',
            'top' => 'required',
            'tipe_top' => 'required',
        ], [
            'kode_po.required' => 'ID Kode harus diisi',
            'kode_po.unique' => 'ID Kode sudah ada',
            'tgl_po.required' => 'Tanggal harus diisi',
            'tgl_kirim.required' => 'Tanggal harus diisi',
            'suplier.required' => 'Suplier harus diisi',
            'tipe_po.required' => 'Tipe PO harus diisi',
            'top.required' => 'TOP harus diisi',
            'tipe_top.required' => 'Tipe TOP harus diisi',
        ]);

        // Mendapatkan informasi pengguna yang sedang login
        $user = User::all();
        $user = auth()->user(); // Mengambil user yang sedang login

        $data = [
            'kode_po' => $request->kode_po,
            'tgl_po' => $request->tgl_po ?? date('Y-m-d'),
            'tgl_kirim' => $request->kode_po ?? date('Y-m-d'),
            'suplier' => $request->tgl_po,
            'tipe_po' => $request->kode_po,
            'top' => $request->tgl_po,
            'tipe_top' => $request->kode_po,
            'pic_terima' => $user->name, // Nama pembuat
            // 'updated_at' => now(), // Waktu diperbarui saat ini
            // 'updated_id' => $user->name, // Nama yang memperbarui, bisa diisi sama pada saat pembuatan
        ];

        $data = Po::create($data);

        if ($data) {
            return redirect()->route('po.index')->with('success', 'Data berhasil ditambahkan');
        } else {
            return redirect()->route('po.index')->with('error', 'Data gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Po $po)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Po $po)
    {
        $user = User::all();
        $po = DB::table('po_header')->where('kode_po', $kode_po)->first();
        return  view('po/edit', [
            'user' => $user,
            'po' => $po
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Po $po)
    {
        $user = auth()->user();
        $data = [
            'kode_po' => $request->kode_po,
            'tgl_po' => $request->tgl_po ?? date('Y-m-d'),
            'tgl_kirim' => $request->kode_po ?? date('Y-m-d'),
            'suplier' => $request->tgl_po,
            'tipe_po' => $request->kode_po,
            'top' => $request->tgl_po,
            'tipe_top' => $request->kode_po,
            'pic_terima' => $user->name, // Nama yang memperbarui, bisa diisi sama pada saat pembuatan
        ];

        Po::where('kode_po', $kode_po)->update($data);

        if ($data) {
            return redirect()->route('po.index')->with('success', 'Data berhasil diubah');
        } else {
            return redirect()->route('po.index')->with('error', 'Data gagal diubah');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Po $po)
    {
        $po = DB::table('po_header')->where('kode_po', $kode_po)->delete();
        return redirect()->route('po.index')->with('status', 'Data PO barang berhasil dihapus.');
    }
}
