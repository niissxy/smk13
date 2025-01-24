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
        $po = PoHeader::all();
        $suplier1Items = DB::table('xtb_suplier1')->select('kode_barang', 'nama_barang', 'satuan', 'diskon', 'harga_beli')->get();
        $suplier2Items = DB::table('xtb_suplier2')->select('kode_barang', 'nama_barang', 'satuan', 'diskon', 'harga_beli')->get();
        $suplier3Items = DB::table('xtb_suplier3')->select('kode_barang', 'nama_barang', 'satuan', 'diskon', 'harga_beli')->get();
        $penerimaanDetail = PenerimaanDetail::all();
        $penerimaan = PenerimaanBarang::all();
        $poDetails = PoDetail::all(); 

        $poDetails = DB::table('po_detail')
        ->join('pb_header', 'pb_header.kode_po', '=', DB::raw("po_detail.kode_po COLLATE utf8mb4_general_ci"))
        ->select(
            'po_detail.kode_po AS kode_po',
            'po_detail.qty_po AS jumlah_po',
            'po_detail.kode_barang AS kode_barang' // Menambahkan kolom kode_barang
        )
        ->get();
    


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

    
        return view('penerimaan.create', compact('penerimaanDetail', 'penerimaan', 'po', 'satuan', 'barang', 'suplier1Items', 'suplier2Items', 'suplier3Items', 'poDetails'));
    }


    // Store the penerimaan data
    public function store(Request $request)
{
    // Menampilkan data request yang diterima di log
    Log::debug('Request Data: ', $request->all());

    try {
        // Validasi data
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
            'jumlah_po' => 'required|array',
            'belum_terima' => 'nullable|array',
            'jumlah_terima' => 'nullable|array',
            'harga_beli' => 'nullable|array',
            'diskon' => 'nullable|array',
            'diskon_rp' => 'nullable|array',
            'subtotal' => 'nullable|array',
        ]);

        // Menyimpan penerimaan data
        $penerimaan = new PenerimaanBarang();
        $penerimaan->tgl_penerimaan = $request->tgl_penerimaan;
        $penerimaan->kode_penerimaan = implode(',', $request->kode_penerimaan); // Gabungkan array ke string
        $penerimaan->suplier = $request->suplier;
        $penerimaan->kode_po = $request->kode_po;
        $penerimaan->no_faktur = $request->no_faktur;
        $penerimaan->tgl_faktur = $request->tgl_faktur;
        $penerimaan->pic_penerima = $request->pic_penerima;
        $penerimaan->nominal = $request->nominal;
        $penerimaan->tipe_penerimaan = $request->tipe_penerimaan;
        $penerimaan->tipe_pembayaran = $request->tipe_pembayaran;

        if (!$penerimaan->save()) {
            Log::error('Failed to save penerimaan', ['data' => $request->all()]);
            return redirect()->back()->with('error', 'Failed to save penerimaan data.');
        }

        // Menyimpan data detail penerimaan
        foreach ($request->kode_barang as $key => $kode_barang) {
            $penerimaanDetail = new PenerimaanDetail();
            $penerimaanDetail->kode_penerimaan = $penerimaan->kode_penerimaan;
            $penerimaanDetail->kode_barang = $kode_barang;
            $penerimaanDetail->nama_barang = $request->nama_barang[$key];
            $penerimaanDetail->satuan = $request->satuan[$key];
            $penerimaanDetail->exp_date = $request->exp_date[$key] ?? null;
            $penerimaanDetail->jumlah_po = $request->jumlah_po[$key];
            $penerimaanDetail->belum_terima = $request->belum_terima[$key] ?? null;
            $penerimaanDetail->jumlah_terima = $request->jumlah_terima[$key] ?? null;
            $penerimaanDetail->harga_beli = $request->harga_beli[$key] ?? null;
            $penerimaanDetail->diskon = $request->diskon[$key] ?? null;
            $penerimaanDetail->diskon_rp = $request->diskon_rp[$key] ?? null;
            $penerimaanDetail->subtotal = $request->subtotal[$key] ?? null;

            if (!$penerimaanDetail->save()) {
                Log::error('Failed to save penerimaan detail', ['detail' => $request->all()]);
                return redirect()->back()->with('error', 'Failed to save penerimaan detail.');
            }
        }

        Log::info('Penerimaan data successfully saved', ['kode_penerimaan' => $penerimaan->kode_penerimaan]);
        return redirect()->route('penerimaan.index')
                ->with('success', 'Penerimaan barang berhasil disimpan.');
    } catch (\Exception $e) {
        // Menangkap exception dan mencatatnya di log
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
    public function show(PenerimaanBarang $penerimaanBarang)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $kode_penerimaan)
    {
        $penerimaan = PenerimaanBarang::findOrFail($kode_penerimaan);
        $penerimaanDetails = PenerimaanDetail::where('kode_penerimaan', $penerimaan->kode_penerimaan)->get();

        // Ambil data dari tabel suplier
        $suplier1Items = DB::table('xtb_suplier1')->select('kode_barang', 'nama_barang', 'satuan', 'diskon', 'harga_beli')->get();
        $suplier2Items = DB::table('xtb_suplier2')->select('kode_barang', 'nama_barang', 'satuan', 'diskon', 'harga_beli')->get();
        $suplier3Items = DB::table('xtb_suplier3')->select('kode_barang', 'nama_barang', 'satuan', 'diskon', 'harga_beli')->get();

        // Menggabungkan semua suplier ke dalam satu array
        $suplierData = $suplier1Items->merge($suplier2Items)->merge($suplier3Items);

        // dd($suplierData);

        return view('penerimaan.edit', compact('penerimaan', 'penerimaanDetails', 'suplierData', 'suplier1Items', 'suplier2Items', 'suplier3Items'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $kode_penerimaan)
    {
        $validatedData = $request->validate([
            'tgl_penerimaan' => 'required|date',
            'kode_penerimaan' => 'required|string',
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
            'jumlah_po' => 'required|array',
            'belum_terima' => 'nullable|array',
            'jumlah_terima' => 'nullable|array',
            'harga_beli' => 'nullable|array',
            'diskon' => 'nullable|array',
            'diskon_rp' => 'nullable|array',
            'subtotal' => 'nullable|array',
        ]);
    
        try {
            // Update data penerimaan
            $penerimaan = PenerimaanBarang::where('kode_penerimaan', $kode_penerimaan)->firstOrFail();
            $penerimaan->tgl_penerimaan = $request->tgl_penerimaan;
            $penerimaan->kode_penerimaan = $request->kode_penerimaan; // Pastikan ini sesuai dengan format yang diinginkan
            $penerimaan->suplier = $request->suplier;
            $penerimaan->kode_po = $request->kode_po;
            $penerimaan->no_faktur = $request->no_faktur;
            $penerimaan->tgl_faktur = $request->tgl_faktur;
            $penerimaan->pic_penerima = $request->pic_penerima;
            $penerimaan->nominal = $request->nominal;
            $penerimaan->tipe_penerimaan = $request->tipe_penerimaan;
            $penerimaan->tipe_pembayaran = $request->tipe_pembayaran;
            $penerimaan->save();
    
            // Update detail penerimaan yang ada
            foreach ($request->kode_barang as $key => $kode_barang) {
                // Cek apakah detail sudah ada
                $penerimaanDetail = PenerimaanDetail::where('kode_penerimaan', $kode_penerimaan)
                    ->where('kode_barang', $kode_barang)
                    ->first();
    
                if ($penerimaanDetail) {
                    // Jika detail sudah ada, update
                    $penerimaanDetail->nama_barang = $request->nama_barang[$key];
                    $penerimaanDetail->satuan = $request->satuan[$key];
                    $penerimaanDetail->exp_date = $request->exp_date[$key] ?? null;
                    $penerimaanDetail->jumlah_po = $request->jumlah_po[$key];
                    $penerimaanDetail->belum_terima = $request->belum_terima[$key] ?? null;
                    $penerimaanDetail->jumlah_terima = $request->jumlah_terima[$key] ?? null;
                    $penerimaanDetail->harga_beli = $request->harga_beli[$key] ?? null;
                    $penerimaanDetail->diskon = $request->diskon[$key] ?? null;
                    $penerimaanDetail->diskon_rp = $request->diskon_rp[$key] ?? null;
                    $penerimaanDetail->subtotal = $request->subtotal[$key] ?? null;
    
                    $penerimaanDetail->save();
                }
                // Jika detail tidak ada, tidak melakukan apa-apa
            }
    
            return redirect()->route('penerimaan.index')->with('success', 'Data berhasil diperbarui!');
        } catch (\Exception $e) {
            Log::error('Error during updating penerimaan data', [
                'message' => $e->getMessage(),
                'data' => $request->all(),
            ]);
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memperbarui data. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $kode_penerimaan)
    {
        try {
            // Mulai transaksi
            DB::beginTransaction();
    
            // Hapus data dari tabel PenerimaanDetail
            $detailDeleted = PenerimaanDetail::where('kode_penerimaan', $kode_penerimaan)->delete();
            Log::info('Deleted details for kode_penerimaan: ' . $kode_penerimaan);
    
            // Hapus data dari tabel PenerimaanBarang
            $headerDeleted = PenerimaanBarang::where('kode_penerimaan', $kode_penerimaan)->delete();
            Log::info('Deleted header for kode_penerimaan: ' . $kode_penerimaan);
    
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
