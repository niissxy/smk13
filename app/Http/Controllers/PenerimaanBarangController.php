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
    ->whereNotIn('po_header.kode_po', function ($query) {
        $query->select('kode_po')->from('pb_header');
    })
    ->select('po_header.kode_po', 'po_header.suplier', 'po_header.ongkir', 'po_detail.kode_barang', 'po_detail.nama_barang', 'po_detail.satuan', 'po_detail.qty_po', 'po_detail.harga_beli', 'po_detail.diskon')
    ->distinct()
    ->get();

    // Fetch all PO details
    $poDetails = PoDetail::all();

    $po = collect($po)->unique('kode_po')->values()->all();

     // Ambil kode penerimaan terakhir dari database
     $lastKode = PenerimaanBarang::latest()->first();
    
     if ($lastKode) {
         $lastNumber = (int) substr($lastKode->kode_penerimaan, 3); // Ambil angka terakhir
         $newNumber = $lastNumber + 1; // Tambah 1
     } else {
         $newNumber = 1; // Jika belum ada data, mulai dari 1
     }
 
     // Format kode penerimaan baru
     $newKode = 'PB-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

    return view('penerimaan.create', compact('barang', 'satuan', 'po', 'poDetails', 'newKode'));
    }


    // Store the penerimaan data
    public function store(Request $request)
{
    // Menampilkan data request yang diterima di log
    Log::debug('Request Data: ', $request->all());

    $request->merge([
        'nominal' => preg_replace('/[^0-9]/', '', $request->nominal),
        'harga_beli' => preg_replace('/[^0-9]/', '', $request->harga_beli),
        'diskon_rp' => preg_replace('/[^0-9]/', '', $request->diskon_rp),
        'subtotal' => preg_replace('/[^0-9]/', '', $request->subtotal),
        'ongkir' => preg_replace('/[^0-9]/', '', $request->ongkir)
    ]);

    try {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'tgl_penerimaan' => 'required|date',
            'kode_penerimaan' => 'required|array',
            'kode_penerimaan.*' => 'string',
            'suplier' => 'required|string',
            'kode_po' => 'required|string',
            'no_faktur' => 'required|string',
            'tgl_faktur' => 'required|date',
            'pic_penerima' => 'required|string',
            'nominal' => 'required|numeric',
            'tipe_penerimaan' => 'required|string',
            'tipe_pembayaran' => 'required|string',
            'gudang' => 'required|in:gudang1,gudang2,gudang3,gudang_utama',
            'ongkir' => 'required|numeric',
            'kode_barang' => 'required|array|min:1',
            'kode_barang.*' => 'required|string',
            'nama_barang' => 'required|array',
            'nama_barang.*' => 'required|string',
            'satuan' => 'required|array', 
            'satuan.*' => 'required|string',
            'qty_po' => 'required|array', 
            'qty_po.*' => 'required|numeric',  
            'exp_date' => 'nullable|array',
            'exp_date.*' => 'nullable|date',
            'belum_terima' => 'nullable|array', 
            'belum_terima.*' => 'nullable|numeric',
            'jumlah_terima' => 'nullable|array',
            'jumlah_terima.*' => 'nullable|numeric',
            'harga_beli' => 'nullable|array',
            'diskon' => 'nullable|array',
            'diskon.*' => 'required|numeric',
            'diskon_rp' => 'nullable|array',
            'diskon_rp.*' => 'nullable|numeric',
            'subtotal' => 'nullable|array',
            'subtotal.*' => 'nullable|numeric',
        ]);

        // Create a new PenerimaanBarang instance
        $penerimaan = new PenerimaanBarang();
        $penerimaan->tgl_penerimaan = $request->tgl_penerimaan;
        $penerimaan->kode_penerimaan = is_array($request->kode_penerimaan) ? $request->kode_penerimaan[0] : $request->kode_penerimaan;        // Combine array to string
        $penerimaan->suplier = $request->suplier;
        $penerimaan->kode_po = $request->kode_po;
        $penerimaan->no_faktur = $request->no_faktur;
        $penerimaan->tgl_faktur = $request->tgl_faktur;
        $penerimaan->pic_penerima = $request->pic_penerima;
        $penerimaan->nominal = $request->nominal;
        $penerimaan->tipe_penerimaan = $request->tipe_penerimaan;
        $penerimaan->tipe_pembayaran = $request->tipe_pembayaran;
        $penerimaan->gudang = $request->gudang;
        $penerimaan->ongkir = $request->ongkir;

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
            $penerimaanDetail->qty_po = $request->qty_po[$key];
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

        $gudangMap = $request->gudang;

        $gudangMap = [
            'gudang_utama' => 'xtb_stok',  // Gudang utama menggunakan xtb_stok
            'gudang1' => 'xtb_stok1',
            'gudang2' => 'xtb_stok2',
            'gudang3' => 'xtb_stok3',
        ];
        
        if (!isset($gudangMap[$request->gudang])) {
            return response()->json(['error' => 'Gudang tidak valid'], 400);
        }
        
        $tabelStok = $gudangMap[$request->gudang];
        
        foreach ($request->kode_barang as $key => $kode_barang) {
            $jumlahTerima = $request->jumlah_terima[$key] ?? 0;
        
            if ($jumlahTerima > 0) {
                // Jika gudang utama, update stok di xtb_stok
                if ($request->gudang === 'gudang_utama') {
                    DB::table('xtb_stok')->updateOrInsert(
                        ['kode_barang' => $kode_barang],
                        ['stok' => DB::raw("stok + $jumlahTerima")]
                    );
                } else {
                    // Update stok di gudang spesifik (xtb_stok1, xtb_stok2, xtb_stok3)
                    DB::table($tabelStok)->updateOrInsert(
                        ['kode_barang' => $kode_barang],
                        ['stok' => DB::raw("stok + $jumlahTerima")]
                    );
                }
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
    $penerimaan = PenerimaanBarang::findOrFail($kode_penerimaan);
    
    // Fetch the related details
    $penerimaanDetails = PenerimaanDetail::where('kode_penerimaan', $penerimaan->kode_penerimaan)->get();

    // Fetch all PO data along with supplier information
    $po = DB::table('po_header')
        ->join('po_detail', 'po_header.kode_po', '=', 'po_detail.kode_po')
        ->select('po_header.kode_po', 'po_header.suplier', 'po_header.ongkir', 'po_detail.kode_barang', 'po_detail.nama_barang', 'po_detail.satuan', 'po_detail.qty_po', 'po_detail.harga_beli', 'po_detail.diskon')
        ->get();

        $poDetails = PoDetail::all();


    return view('penerimaan.edit', compact('penerimaan', 'penerimaanDetails', 'po', 'poDetails'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $kode_penerimaan)
    {

        Log::debug('Request Data: ', $request->all());

        $request->merge([
            'nominal' => preg_replace('/[^0-9]/', '', $request->nominal),
            'harga_beli' => preg_replace('/[^0-9]/', '', $request->harga_beli),
            'diskon_rp' => preg_replace('/[^0-9]/', '', $request->diskon_rp),
            'subtotal' => preg_replace('/[^0-9]/', '', $request->subtotal),
            'ongkir' => preg_replace('/[^0-9]/', '', $request->ongkir)
        ]);

        // Validate the incoming request data
        $validatedData = $request->validate([
            'tgl_penerimaan' => 'required|date',
            'kode_penerimaan.*' => 'required|string',
            'suplier' => 'required|string',
            'kode_po' => 'required|string',
            'no_faktur' => 'required|string',
            'tgl_faktur' => 'required|date',
            'pic_penerima' => 'required|string',
            'nominal' => 'required|numeric',
            'tipe_penerimaan' => 'required|string',
            'tipe_pembayaran' => 'required|string',
            'gudang' => 'required|string',
            'ongkir' => 'required|numeric',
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


    try {
       
        DB::beginTransaction();

        $penerimaan = PenerimaanBarang::where('kode_penerimaan', $kode_penerimaan)->first();

        if (!$penerimaan) {
            return redirect()->route('penerimaan.index')->with('error', 'Penerimaan not found');
        }   

        $penerimaan->update([
            'tgl_penerimaan' => $request->tgl_penerimaan,
            'suplier' => $request->suplier,
            'kode_po' => $request->kode_po,
            'no_faktur' => $request->no_faktur,
            'tgl_faktur' => $request->tgl_faktur,
            'pic_penerima' => auth()->user()->name,
            'nominal' => $request->nominal,
            'tipe_penerimaan' => $request->tipe_penerimaan,
            'tipe_pembayaran' => $request->tipe_pembayaran,
            'gudang'=> $request->gudang,
            'ongkir'=> $request->ongkir,
        ]);


        foreach ($request->kode_barang as $key => $kode_barang) {
            $penerimaanDetail = PenerimaanDetail::where('kode_penerimaan', $kode_penerimaan)
                ->where('kode_barang', $kode_barang)
                ->first();

            if ($penerimaanDetail) {
            // If detail exists, update it
                DB::table('pb_detail')
                ->where('kode_penerimaan', $kode_penerimaan)
                ->where('kode_barang', $kode_barang)
                ->update([
                'nama_barang' => $request->nama_barang[$key],
                'satuan' => $request->satuan[$key],
                'exp_date' => $request->exp_date[$key] ?? null,
                'qty_po' => $request->qty_po[$key],
                'belum_terima' => $request->belum_terima[$key] ?? null,
                'jumlah_terima' => $request->jumlah_terima[$key] ?? null,
                'harga_beli' => $request->harga_beli[$key] ?? null,
                'diskon' => $request->diskon[$key] ?? null,
                'diskon_rp' => $request->diskon_rp[$key] ?? null,
                'subtotal' => $request->subtotal[$key] ?? null,
            ]);

            } else {
                // If detail does not exist, you may choose to create a new one or skip
                PenerimaanDetail::create([
                    'kode_barang' => $request->kode_barang[$key],
                    'nama_barang' => $request->nama_barang[$key],
                    'satuan' => $request->satuan[$key],
                    'exp_date' => $request->exp_date[$key] ?? null,
                    'qty_po' => $request->qty_po[$key],
                    'belum_terima' => $request->belum_terima[$key] ?? null,
                    'jumlah_terima' => $request->jumlah_terima[$key] ?? null,
                    'harga_beli' => $request->harga_beli[$key] ?? null,
                    'diskon' => $request->diskon[$key] ?? null,
                    'diskon_rp' => $request->diskon_rp[$key] ?? null,
                    'subtotal' => $request->subtotal[$key] ?? null,
                ]);
            }
        }

        $gudangMap = [
            'gudang_utama' => 'xtb_stok',  
            'gudang1' => 'xtb_stok1',
            'gudang2' => 'xtb_stok2',
            'gudang3' => 'xtb_stok3',
        ];
        
        if (!isset($gudangMap[$request->gudang])) {
            return response()->json(['error' => 'Gudang tidak valid'], 400);
        }
        
        $tabelStok = $gudangMap[$request->gudang];
        
        foreach ($request->kode_barang as $key => $kode_barang) {
            $jumlahBaru = $request->jumlah_terima[$key] ?? 0;
        
            // Pastikan jumlah baru adalah angka valid
            if (!is_numeric($jumlahBaru) || $jumlahBaru <= 0) {
                Log::error("jumlah_terima harus berupa angka positif", ['jumlah_terima' => $jumlahBaru]);
                continue; // Skip jika tidak valid
            }
        
            // Jika gudang utama, update stok di xtb_stok
            if ($request->gudang === 'gudang_utama') {
                DB::table('xtb_stok')->updateOrInsert(
                    ['kode_barang' => $kode_barang],
                    ['stok' => DB::raw("stok + $jumlahBaru")] // Menambahkan stok baru ke stok lama
                );
            } else {
                // Update stok di gudang spesifik (xtb_stok1, xtb_stok2, xtb_stok3)
                DB::table($tabelStok)->updateOrInsert(
                    ['kode_barang' => $kode_barang],
                    ['stok' => DB::raw("stok + $jumlahBaru")] // Menambahkan stok baru ke stok lama
                );
            }
        }
        
        DB::commit();

        return redirect()->route('penerimaan.index')->with('success', 'Penerimaan berhasil diperbarui');
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error during updating penerimaan data', [
            'message' => $e->getMessage(),
            'kode_penerimaan' => $kode_penerimaan,
        ]);
        return redirect()->back()->with('error', 'Update failed: ' . $e->getMessage());
    }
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

        Log::info('Kode barang yang akan diperiksa:', $kodeBarangList);

        // Cek apakah ada kode_barang yang sudah digunakan dalam distribusi
        $kodeBarangInDistribusi = DB::table('distribusi_detail')
            ->whereIn('kode_barang', $kodeBarangList)
            ->pluck('kode_barang')
            ->toArray();

        Log::info('Kode barang yang ada di distribusi:', $kodeBarangInDistribusi);

        // Cek apakah ada kode_barang yang sudah digunakan dalam penjualan
        $kodeBarangInPenjualan = DB::table('penjualan_detail')
            ->whereIn('kode_barang', $kodeBarangList)
            ->pluck('kode_barang')
            ->toArray();

        Log::info('Kode barang yang ada di penjualan:', $kodeBarangInPenjualan);

        // Gabungkan kode_barang yang ada di distribusi dan penjualan
        $kodeBarangUsed = array_merge($kodeBarangInDistribusi, $kodeBarangInPenjualan);

        // Dapatkan kode_barang yang TIDAK ada di distribusi dan penjualan (yaitu yang bisa dihapus)
        $kodeBarangCanDelete = array_diff($kodeBarangList, $kodeBarangUsed);

        // Ambil kode_barang yang tidak bisa dihapus untuk ditampilkan di pesan
        $kodeBarangCannotDelete = array_intersect($kodeBarangList, $kodeBarangUsed);

        Log::info('Kode barang yang bisa dihapus:', $kodeBarangCanDelete);
        Log::info('Kode barang yang tidak bisa dihapus:', $kodeBarangCannotDelete);

        // Mulai transaksi
        DB::beginTransaction();

        // Hapus data dari tabel PenerimaanDetail yang kode_barang-nya tidak digunakan di penjualan atau distribusi
        if (!empty($kodeBarangCanDelete)) {
            PenerimaanDetail::where('kode_penerimaan', $kode_penerimaan)
                ->whereIn('kode_barang', $kodeBarangCanDelete)
                ->delete();

            // Hapus data dari tabel PenerimaanBarang yang kode_barang-nya tidak digunakan di penjualan atau distribusi
            PenerimaanBarang::where('kode_penerimaan', $kode_penerimaan)
                ->whereIn('kode_penerimaan', $kodeBarangCanDelete)
                ->delete();
        }

        // Cek apakah masih ada kode_barang yang tertinggal di PenerimaanDetail
        $remainingKodeBarangInDetail = PenerimaanDetail::where('kode_penerimaan', $kode_penerimaan)
            ->pluck('kode_barang')
            ->toArray();

        // Jika tidak ada kode_barang yang tersisa, hapus header Penerimaan
        if (empty($remainingKodeBarangInDetail)) {
            // Hapus hanya berdasarkan kode_penerimaan
            PenerimaanBarang::where('kode_penerimaan', $kode_penerimaan)->delete();
        }

        // Commit transaksi jika berhasil
        DB::commit();

        // Menyiapkan pesan sukses
        $message = 'Data penerimaan berhasil dihapus.';

        // Jika ada kode_barang yang tidak bisa dihapus, tambahkan pesan alert
        if (!empty($kodeBarangCannotDelete)) {
            $message .= ' Namun, kode_barang berikut tidak dapat dihapus karena sudah digunakan di distribusi atau penjualan: ' . implode(', ', $kodeBarangCannotDelete);
        }

        return redirect()->route('penerimaan.index')->with('success', $message);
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
