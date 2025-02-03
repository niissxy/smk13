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
use Illuminate\Support\Facades\Auth;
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
    $user = User::all();
    $barang = Barang::all();
    $satuan = Satuan::all();

    // Fetch all PO data along with supplier information
    $po = DB::table('po_header')
        ->join('po_detail', 'po_header.kode_po', '=', 'po_detail.kode_po')
        ->select('po_header.kode_po', 'po_header.suplier', 'po_detail.kode_barang', 'po_detail.nama_barang', 'po_detail.satuan', 'po_detail.qty_po', 'po_detail.harga_beli', 'po_detail.diskon')
        ->get();

    // Fetch all PO details
    $poDetails = PoDetail::all();

    return view('penerimaan.create', compact('barang', 'satuan', 'po', 'poDetails'));
    }


    // Store the penerimaan data
    public function store(Request $request)
{
    // Menampilkan data request yang diterima di log
    Log::debug('Request Data: ', $request->all());

    try {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'tgl_penerimaan' => 'required|date',
            'kode_penerimaan' => 'required|array',
            'kode_penerimaan.*' => 'required|string',
            'suplier' => 'required|string',
            'kode_po' => 'required|string',
            'no_faktur' => 'required|string',
            'tgl_faktur' => 'required|date',
            'pic_penerima' => 'required|string',
            'nominal' => 'required|numeric',
            'tipe_penerimaan' => 'required|string',
            'tipe_pembayaran' => 'required|string',
            'kode_barang' => 'required|array',
            'nama_barang' => 'required|array',
            'satuan' => 'required|array',
            'exp_date' => 'nullable|array',
            'belum_terima' => 'nullable|array', 
            'jumlah_terima' => 'nullable|array',
            'harga_beli' => 'nullable|array',
            'diskon' => 'nullable|array',
            'diskon_rp' => 'nullable|array',
            'subtotal' => 'nullable|array',
        ]);

        // Create a new PenerimaanBarang instance
        $penerimaan = new PenerimaanBarang();
        $penerimaan->tgl_penerimaan = $request->tgl_penerimaan;
        $penerimaan->kode_penerimaan = implode(',', $request->kode_penerimaan); // Combine array to string
        $penerimaan->suplier = $request->suplier;
        $penerimaan->kode_po = $request->kode_po;
        $penerimaan->no_faktur = $request->no_faktur;
        $penerimaan->tgl_faktur = $request->tgl_faktur;
        $penerimaan->pic_penerima = $request->pic_penerima;
        $penerimaan->nominal = $request->nominal;
        $penerimaan->tipe_penerimaan = $request->tipe_penerimaan;
        $penerimaan->tipe_pembayaran = $request->tipe_pembayaran;

        // Save the main penerimaan data
        if (!$penerimaan->save()) {
            Log::error('Failed to save penerimaan', ['data' => $request->all()]);
            return redirect()->back()->with('error', 'Failed to save penerimaan data.');
        }

        // Save the associated PenerimaanDetail records
        foreach ($request->kode_barang as $key => $kode_barang) {
            $penerimaanDetail = new PenerimaanDetail();
            $penerimaanDetail->kode_penerimaan = $penerimaan->kode_penerimaan; // Link to the main penerimaan
            $penerimaanDetail->kode_barang = $kode_barang;
            $penerimaanDetail->nama_barang = $request->nama_barang[$key];
            $penerimaanDetail->satuan = $request->satuan[$key];
            $penerimaanDetail->exp_date = $request->exp_date[$key] ?? null;
            $penerimaanDetail->qty_po = $request->jumlah_po[$key];
            $penerimaanDetail->belum_terima = $request->belum_terima[$key] ?? null;
            $penerimaanDetail->jumlah_terima = $request->jumlah_terima[$key] ?? null;
            $penerimaanDetail->harga_beli = $request->harga_beli[$key] ?? null;
            $penerimaanDetail->diskon = $request->diskon[$key] ?? null;
            $penerimaanDetail->diskon_rp = $request->diskon_rp[$key] ?? null;
            $penerimaanDetail->subtotal = $request->subtotal[$key] ?? null;

            // Save each detail record
            if (!$penerimaanDetail->save()) {
                Log::error('Failed to save penerimaan detail', ['detail' => $request->all()]);
                return redirect()->back()->with('error', 'Failed to save penerimaan detail.');
            }
        }

        Log::info('Penerimaan data successfully saved', ['kode_penerimaan' => $penerimaan->kode_penerimaan]);
        return redirect()->route('penerimaan.index')
                ->with('success', 'Penerimaan barang berhasil disimpan.');
    } catch (\Exception $e) {
        // Log any exceptions that occur
        Log::error('Error during saving penerimaan data', [
            'message' => $e->getMessage(),
            'stack' => $e->getTraceAsString(),
            'data' => $request->all(),
        ]);
        return redirect()->back()->with('error', 'Something went wrong. Please try again later.');
    }
}


    // Helper function to fetch items for a specific supplier
    private function getSuplierItems($suplier)
    {
        // Replace this with actual query logic to get items for a supplier
        return Suplier::where('suplier_name', $suplier)->get();
    }
    

    /**
     * Display the specified resource.
     */
    public function show(string $kode_penerimaan)
    {
       // Ambil data penerimaan barang beserta detailnya
    $penerimaan = PenerimaanBarang::with('penerimaanDetail') // Pastikan relasi ini ada
    ->where('kode_penerimaan', $kode_penerimaan)
    ->first();

// Jika data tidak ditemukan, kembalikan 404
if (!$penerimaan) {
abort(404, 'Penerimaan tidak ditemukan');
}

// Kirim data ke view
return view('penerimaan.show', compact('penerimaan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $kode_penerimaan)
    {
       // Fetch the main penerimaan data
    // $penerimaan = PenerimaanBarang::findOrFail($kode_penerimaan);
    
    // // Fetch the related details
    // $penerimaanDetails = PenerimaanDetail::where('kode_penerimaan', $penerimaan->kode_penerimaan)->get();

    // // Fetch all PO data along with supplier information
    // $po = DB::table('po_header')
    //     ->join('po_detail', 'po_header.kode_po', '=', 'po_detail.kode_po')
    //     ->select('po_header.kode_po', 'po_header.suplier', 'po_detail.kode_barang', 'po_detail.nama_barang', 'po_detail.satuan', 'po_detail.qty_po', 'po_detail.harga_beli', 'po_detail.diskon')
    //     ->get();

    //     $poDetails = PoDetail::all();


    // return view('penerimaan.edit', compact('penerimaan', 'penerimaanDetails', 'po', 'poDetails'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $kode_penerimaan)
    {
        // Validate the incoming request data
    // $validatedData = $request->validate([
    //     'tgl_penerimaan' => 'required|date',
    //     'kode_penerimaan' => 'required|string',
    //     'suplier' => 'required|string',
    //     'kode_po' => 'required|string',
    //     'no_faktur' => 'required|string',
    //     'tgl_faktur' => 'required|date',
    //     'pic_penerima' => 'required|string',
    //     'nominal' => 'required|numeric',
    //     'tipe_penerimaan' => 'required|string',
    //     'tipe_pembayaran' => 'required|string',
    //     'kode_barang' => 'required|array',
    //     'nama_barang' => 'required|array',
    //     'satuan' => 'required|array',
    //     'exp_date' => 'nullable|array',
    //     'qty_po' => 'required|array',
    //     'belum_terima' => 'nullable|array',
    //     'jumlah_terima' => 'nullable|array',
    //     'harga_beli' => 'nullable|array',
    //     'diskon' => 'nullable|array',
    //     'diskon_rp' => 'nullable|array',
    //     'subtotal' => 'nullable|array',
    // ]);

    // try {
    //     // Update the main penerimaan data
    //     $penerimaan = PenerimaanBarang::where('kode_penerimaan', $kode_penerimaan)->firstOrFail();
    //     $penerimaan->tgl_penerimaan = $request->tgl_penerimaan;
    //     $penerimaan->suplier = $request->suplier;
    //     $penerimaan->kode_po = $request->kode_po;
    //     $penerimaan->no_faktur = $request->no_faktur;
    //     $penerimaan->tgl_faktur = $request->tgl_faktur;
    //     $penerimaan->pic_penerima = $request->pic_penerima;
    //     $penerimaan->nominal = $request->nominal;
    //     $penerimaan->tipe_penerimaan = $request->tipe_penerimaan;
    //     $penerimaan->tipe_pembayaran = $request->tipe_pembayaran;
    //     $penerimaan->save();

    //     // Update the details
    //     foreach ($request->kode_barang as $key => $kode_barang) {
    //         $penerimaanDetail = PenerimaanDetail::where('kode_penerimaan', $kode_penerimaan)
    //             ->where('kode_barang', $kode_barang)
    //             ->first();

    //         if ($penerimaanDetail) {
    //             // If detail exists, update it
    //             $penerimaanDetail->nama_barang = $request->nama_barang[$key];
    //             $penerimaanDetail->satuan = $request->satuan[$key];
    //             $penerimaanDetail->exp_date = $request->exp_date[$key] ?? null;
    //             $penerimaanDetail->qty_po = $request->jumlah_po[$key];
    //             $penerimaanDetail->belum_terima = $request->belum_terima[$key] ?? null;
    //             $penerimaanDetail->jumlah_terima = $request->jumlah_terima[$key] ?? null;
    //             $penerimaanDetail->harga_beli = $request->harga_beli[$key] ?? null;
    //             $penerimaanDetail->diskon = $request->diskon[$key] ?? null;
    //             $penerimaanDetail->diskon_rp = $request->diskon_rp[$key] ?? null;
    //             $penerimaanDetail->subtotal = $request->subtotal[$key] ?? null;

    //             $penerimaanDetail->save();
    //         } else {
    //             // If detail does not exist, you may choose to create a new one or skip
    //         }
    //     }

    //     return redirect()->route('penerimaan.index')->with('success', 'Data berhasil diperbarui!');
    // } catch (\Exception $e) {
    //     Log::error('Error during updating penerimaan data', [
    //         'message' => $e->getMessage(),
    //         'data' => $request->all(),
    //     ]);
    //     return redirect()->back()->with('error', 'Terjadi kesalahan saat memperbarui data. Silakan coba lagi.');
    // }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $kode_penerimaan)
    {
            try {
                // Ambil semua kode_barang yang terkait dengan kode_penerimaan
                $kodeBarangList = PenerimaanDetail::where('kode_penerimaan', $kode_penerimaan)
                    ->pluck('kode_barang')
                    ->toArray();
        
                // Cek apakah kode_barang sudah digunakan dalam distribusi
                $existsInDistribusi = DB::table('distribusi_detail')
                    ->whereIn('kode_barang', $kodeBarangList)
                    ->exists();
        
                // Cek apakah kode_barang sudah digunakan dalam penjualan
                $existsInPenjualan = DB::table('penjualan_detail')
                    ->whereIn('kode_barang', $kodeBarangList)
                    ->exists();
        
                // Jika data sudah ada di distribusi atau penjualan, tidak bisa dihapus
                if ($existsInDistribusi || $existsInPenjualan) {
                    return redirect()->route('penerimaan.index')->with('error', 'Data penerimaan tidak bisa dihapus karena sudah digunakan dalam distribusi atau penjualan.');
                }
        
                // Mulai transaksi
                DB::beginTransaction();
        
                // Hapus data dari tabel PenerimaanDetail
                PenerimaanDetail::where('kode_penerimaan', $kode_penerimaan)->delete();
        
                // Hapus data dari tabel PenerimaanBarang
                PenerimaanBarang::where('kode_penerimaan', $kode_penerimaan)->delete();
        
                // Commit transaksi jika berhasil
                DB::commit();
        
                return redirect()->route('penerimaan.index')->with('success', 'Data penerimaan berhasil dihapus.');
            } catch (\Exception $e) {
                // Rollback transaksi jika ada kesalahan
                DB::rollBack();
        
                // Catat error ke dalam log
                Log::error('Error during deleting penerimaan data', [
                    'message' => $e->getMessage(),
                    'kode_penerimaan' => $kode_penerimaan,
                ]);
        
                return redirect()->route('penerimaan.index')->with('error', 'Terjadi kesalahan saat menghapus data. Silakan coba lagi.');
            }
        }
        
    }
