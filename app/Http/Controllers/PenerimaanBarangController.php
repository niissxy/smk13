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
    
        $request->validate([
            'tgl_penerimaan' => 'required|date',
            'kode_penerimaan' => 'required|string|unique:pb_header,kode_penerimaan',
            'suplier' => 'required|string',
            'kode_po' => 'required|string',
            'no_faktur' => 'required|string', 
            'tgl_faktur' => 'required|date', 
            'user' => 'required|string',
            'nominal' => 'required|string',
            'tipe_penerimaan' => 'required|string',
            'tipe_pembayaran' => 'required|in:Cash,Non Cash',
            'kode_barang' => 'required|array',
            'nama_barang' => 'required|array',
            'satuan' => 'required|array',
            'exp_date' => 'required|array',
            'kode_penerimaan' => 'required|array',
            'jumlah_po' => 'required|array',
            'belum_terima' => 'required|array',
            'jumlah_terima' => 'required|array',
            'harga' => 'required|array',
            'diskon' => 'required|array',
            'diskon_rp' => 'required|array',
            'subtotal' => 'required|array',
        ]);

        $user = auth()->user();

            // Simpan data header distribusi
            $penerimaan = PenerimaanBarang::create([
                'tgl_penerimaan' => $request->tgl_penerimaan,
                'kode_penerimaan' => $request->kode_penerimaan,
                'suplier' => $request->suplier,
                'kode_po' => $request->kode_po,
                'no_faktur' => $request->no_faktur,
                'tgl_faktur' => $request->tgl_faktur,
                'user' => $request->user,
                'nominal' => $request->kode_po,
                'tipe_penerimaan' => $request->tipe_penerimaan,
                'tipe_pembayaran' => $request->tipe_pembayaran,
                // 'created_by' => $user->id,
            ]);

            // Simpan data detail distribusi
            foreach ($request->kode_barang as $key => $kodeBarang) {
                PenerimaanDetail::create([
                    'kode_barang' => $kodeBarang,
                    'nama_barang' => $request->nama_barang[$key],
                    'satuan' => $request->satuan[$key],
                    'exp_date' => $request->exp_date[$key],
                    'kode_penerimaan' => $request->kode_penerimaan[$key],
                    'jumlah_po' => $request->jumlah_po[$key] ?? null,
                    'belum_terima' => $request->belum_terima[$key] ?? null,
                    'jumlah_terima' => $request->jumlah_terima[$key],
                    'harga' => $request->harga[$key],
                    'diskon' => $request->diskon[$key],
                    'diskon_rp' => $request->diskon_rp[$key],
                    'subtotal' => $request->subtotal[$key],
                ]);
            }

        return redirect()->route('penerimaan.index')->with('success', 'Data penerimaan barang berhasil disimpan');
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
        $po = PoHeader::all();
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
