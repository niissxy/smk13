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
use App\Models\PoDetail;
use App\Models\Suplier;
use App\Models\User;
use Illuminate\Support\Facades\Log;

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
        $suplier1Items = DB::table('xtb_suplier1')->select('kode_barang', 'nama_barang', 'satuan', 'diskon', 'harga_beli')->get();
        $suplier2Items = DB::table('xtb_suplier2')->select('kode_barang', 'nama_barang', 'satuan', 'diskon', 'harga_beli')->get();
        $suplier3Items = DB::table('xtb_suplier3')->select('kode_barang', 'nama_barang', 'satuan', 'diskon', 'harga_beli')->get();
        $penerimaan_detail = PenerimaanDetail::all();
        $penerimaan = PenerimaanBarang::all();
        $poDetail = DB::table('po_detail')->select('qty_po')->get();

        $jumlahPo = 0; // Default nilai

    // Ambil kode PO dari query string
    $kodePo = request()->query('kode_po'); // Menggunakan helper request() untuk mendapatkan query string
    $jumlahPo = 0; // Default nilai

    // Jika ada kode PO yang dipilih, ambil jumlah PO
    if ($kodePo) {
        $jumlahPo = DB::table('po_detail')
            ->where('kode_po', $kodePo)
            ->sum('qty_po'); // Mengambil jumlah qty_po berdasarkan kode_po
    }

        $suplier1Items = DB::table('xtb_suplier1')
        ->join('xtb_barang', 'xtb_suplier1.kode_barang', '=', DB::raw("xtb_barang.kode_barang COLLATE utf8mb4_general_ci"))
        ->select(
            'xtb_suplier1.kode_barang AS kode_barang',
            'xtb_barang.nama_barang AS nama_barang',
            'xtb_suplier1.satuan',
            'xtb_suplier1.harga_beli',
            'xtb_suplier1.diskon'
        )
        ->get();
    

        $suplier2Items = DB::table('xtb_suplier2')
        ->join('xtb_barang', 'xtb_suplier2.kode_barang', '=', DB::raw("xtb_barang.kode_barang COLLATE utf8mb4_general_ci"))
        ->select(
            'xtb_suplier2.kode_barang AS kode_barang',
            'xtb_barang.nama_barang AS nama_barang',
            'xtb_suplier2.satuan',
            'xtb_suplier2.harga_beli',
            'xtb_suplier2.diskon'
        )
        ->get();

        $suplier3Items = DB::table('xtb_suplier3')
        ->join('xtb_barang', 'xtb_suplier3.kode_barang', '=', DB::raw("xtb_barang.kode_barang COLLATE utf8mb4_general_ci"))
        ->select(
            'xtb_suplier3.kode_barang AS kode_barang',
            'xtb_barang.nama_barang AS nama_barang',
            'xtb_suplier3.satuan',
            'xtb_suplier3.harga_beli',
            'xtb_suplier3.diskon'
        )
        ->get();
    
        return view('penerimaan.create', compact('penerimaan_detail', 'penerimaan', 'po', 'poDetail', 'satuan', 'barang', 'suplier1Items', 'suplier2Items', 'suplier3Items', 'jumlahPo', 'kodePo'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $user = User::all();
        $user = auth()->user();
    
        try {
            // Validasi input
            $request->validate([
                'tgl_penerimaan' => 'required|date',
                'kode_penerimaan' => 'required|string|max:20',
                'suplier' => 'required|string|in:suplier1,suplier2,suplier3',
                'kode_po' => 'required|string|max:255',
                'no_faktur' => 'required|string',
                'tgl_faktur' => 'required|date',
                'user' => 'required|string',
                'nominal.*' => 'required|numeric|min:1',
                'tipe_penerimaan' => 'required|in:Purchase Order,Transfer Masuk',
                'tipe_pembayaran' => 'required|in:Cash,Non Cash',
                'kode_barang.*' => 'required|string|max:20',
                'nama_barang' => 'required|string',
                'satuan' => 'required|string',
                'exp_date' => 'required|date',
                'kode_penerimaan.*' => 'required|string|max:20',
                'jumlah_po' => 'required|numeric|min:1',
                'belum_terima' => 'required|numeric|min:1',
                'jumlah_terima' => 'required|numeric|min:1',
                'harga_beli' => 'required|numeric|min:0',
                'diskon' => 'required|numeric|min:0',
                'diskon_rp' => 'required|numeric|min:0',
                'subtotal' => 'required|numeric|min:0',
            ]);
    
            DB::beginTransaction();
    
            // Simpan Header
            $penerimaanBarang = PenerimaanBarang::create([
                'tgl_penerimaan' => $request->tgl_penerimaan,
                'kode_penerimaan' => $request->kode_penerimaan,
                'suplier' => $request->suplier,
                'kode_po' => $request->kode_po,
                'no_faktur' => $request->no_faktur,
                'tgl_faktur' => $request->tgl_faktur,
                'user' => $request->user,
                'nominal' => $request->nominal,
                'tipe_penerimaan' => $request->tipe_penerimaan,
                'tipe_pembayaran' => $request->tipe_pembayaran,
            ]);
    
            if (!$penerimaanBarang) {
                throw new \Exception('Gagal menyimpan header penerimaan');
            }
    
            // Proses Detail
            foreach ($request->kode_barang as $key => $kode_barang) {
    
                // Insert detail penerimaan
                DB::table('penerimaan_detail')->insert([
                    'kode_penerimaan' => $penerimaanBarang->kode_penerimaan,
                    'kode_barang' => $kode_barang,
                    'nama_barang' => $request->nama_barang[$key],
                    'satuan' => $request->satuan[$key],
                    'exp_date' => $request->exp_date[$key],
                    'jumlah_po' => $request->jumlah_po[$key],
                    'belum_terima' => $request->belum_terima[$key],
                    'jumlah_terima' => $request->jumlah_terima[$key],
                    'harga_beli' => $request->harga[$key],
                    'diskon' => $request->diskon[$key],
                    'diskon_rp' => $request->diskon_rp[$key],
                    'subtotal' => $request->subtotal[$key],
                    // 'created_at' => now(),
                    // 'updated_at' => now(),
                ]);
            }

            session(['kode_po' => $request->kode_po]);
    
            DB::commit();
    
            return redirect()->route('penerimaan.index')
                ->with('success', 'Data penerimaan berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Terjadi kesalahan: ' . $e->getMessage());
    
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan: ' . $e->getMessage());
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
        // $user = User::all();
        // $barang = Barang::all();
        // $satuan = Satuan::all();
        // $po = PoHeader::all();
        // $suplier = Suplier::all();
        // $penerimaan_detail = PenerimaanDetail::all();
        // $penerimaan = PenerimaanBarang::where('kode_penerimaan', $kode_penerimaan)->first();
        // return  view('penerimaan/edit', [
        //     'user' => $user,
        //     'penerimaan' => $penerimaan,
        //     'penerimaan_detail' => $penerimaan_detail,
        //     'barang' => $barang,
        //     'satuan' => $satuan,
        //     'po' => $po,
        //     'suplier' => $suplier,
        // ]);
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
