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
    
        try {
            // Validasi input
            $request->validate([
                'kode' => 'required|string|max:20',
                'tanggal' => 'required|date',
                'gudang_asal' => 'required|string|in:gudang1,gudang2,gudang3',
                'customer_name' => 'required|string|max:255',
                'kode_barang' => 'required|array',
                'kode_barang.*' => 'required|string|max:20',
                'quantity' => 'required|array',
                'quantity.*' => 'required|numeric|min:1',
                'harga' => 'required|array',
                'harga.*' => 'required|numeric|min:0',
            ]);
    
            DB::beginTransaction();
    
            // Simpan Header
            $penjualanHeader = PenjualanHeader::create([
                'kode' => $request->kode,
                'tanggal' => $request->tanggal,
                'gudang_asal' => $request->gudang_asal,
                'customer_name' => $request->customer_name,
                'keterangan_header' => $request->keterangan_header,
                'total' => $request->total,
                'diskon' => $request->diskon,
            ]);
    
            if (!$penjualanHeader) {
                throw new \Exception('Gagal menyimpan header penjualan');
            }
    
            // Tentukan tabel stok berdasarkan gudang_asal
            $stockTable = 'xtb_stok' . substr($request->gudang_asal, -1);
    
            // Proses Detail
            foreach ($request->kode_barang as $key => $kode_barang) {
                $barang = DB::table($stockTable)
                    ->where('kode_barang', $kode_barang)
                    ->lockForUpdate()
                    ->first();
    
                if (!$barang) {
                    throw new \Exception("Barang {$kode_barang} tidak ditemukan di {$stockTable}");
                }
    
                $requestedQuantity = (int)$request->quantity[$key];
                if ($barang->stok < $requestedQuantity) {
                    throw new \Exception("Stok tidak mencukupi untuk {$kode_barang}. Tersedia: {$barang->stok}, Diminta: {$requestedQuantity}");
                }
    
                // Update stok barang
                DB::table($stockTable)
                    ->where('kode_barang', $kode_barang)
                    ->update([
                        'stok' => DB::raw("stok - {$requestedQuantity}"),
                    ]);
    
                // Insert detail penjualan
                DB::table('penjualan_detail')->insert([
                    'kode' => $penjualanHeader->kode,
                    'kode_barang' => $kode_barang,
                    'nama_barang' => $request->nama_barang[$key],
                    'stok' => $barang->stok - $requestedQuantity,
                    'quantity' => $requestedQuantity,
                    'harga' => $request->harga[$key],
                    'keterangan_detail' => $request->keterangan_detail[$key] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
    
            DB::commit();
    
            return redirect()->route('penjualan.index')
                ->with('success', 'Data penjualan berhasil disimpan.');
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
