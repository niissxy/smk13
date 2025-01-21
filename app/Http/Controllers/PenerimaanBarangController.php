<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use GuzzleHttp\RetryMiddleware;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PenerimaanBarang;
use App\Models\Barang;
use App\Models\PenerimaanDetail;
use App\Models\Satuan;
use App\Models\PoHeader;
use App\Models\Suplier;
// use App\Models\Suplier;
use App\Models\User;

class PenerimaanBarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index() {
    {
        $penerimaan = PenerimaanBarang::all();
        return view('penerimaan.index', compact('penerimaan'));
    }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barang = Barang::all();
        $satuan = Satuan::all();
        $po = PoHeader::all();
        $suplier1Items = DB::table('xtb_suplier1')->select('kode_barang', 'nama_barang', 'satuan')->get();
        $suplier2Items = DB::table('xtb_suplier2')->select('kode_barang', 'nama_barang', 'satuan')->get();
        $suplier3Items = DB::table('xtb_suplier3')->select('kode_barang', 'nama_barang', 'satuan')->get();
        $penerimaan_detail = PenerimaanDetail::all();
        $penerimaan = PenerimaanBarang::all();
        return view('penerimaan.create', compact('penerimaan_detail', 'penerimaan', 'po', 'satuan', 'barang', 'suplier1Items', 'suplier2Items', 'suplier3Items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = User::all();
        $user = auth()->user();
    
        $data = [
            'tgl_penerimaan' => $request->tgl_penerimaan,
            'kode_penerimaan' => $request->kode_penerimaan,
            'suplier' => $request->suplier,
            'kode_po' => $request->kode_po,
            'no_faktur' => $request->no_faktur,
            'tgl_faktur' => $request->tgl_faktur,
            'user' => $request->user,
            'nominal' => $request->nominal,
            'tipe_penerimaan' => $request->tipe_penerimaan,
            'tipe_pembayaran' => $request->tipe_pembayaran
        ];
    
        $data = PenerimaanBarang::create($data); // Menggunakan model Barang
        if ($data) {
            return redirect()->route('penerimaan.index')->with('success', 'Data berhasil ditambahkan');
        } else {
            return redirect()->route('penerimaan.index')->with('error', 'Data gagal ditambahkan');
        }
    }
    

    /**
     * Display the specified resource.
     */
    public function show(PenerimaanBarang $penerimaanBarang)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PenerimaanBarang $penerimaanBarang)
    {
        $user = User::all();
        $barang = Barang::all();
        $satuan = Satuan::all();
        $po = Po::all();
        $suplier = Suplier::all();
        $penerimaan_detail = PenerimaanDetail::all();
        $penerimaan = PenerimaanBarang::where('kode_penerimaan', $kode_penerimaan)->first();
        return  view('penerimaan/edit', [
            'user' => $user,
            'penerimaan' => $penerimaan,
            'penerimaan_detail' => $penerimaan_detail,
            'barang' => $barang,
            'satuan' => $satuan,
            'po' => $po,
            'suplier' => $suplier,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PenerimaanBarang $penerimaanBarang)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PenerimaanBarang $penerimaanBarang)
    {
        //
    }
}
