<?php

namespace App\Http\Controllers;

use App\Models\PoHeader;
use App\Models\PoDetail;
use App\Models\User;
use App\Models\Satuan;
use App\Models\Suplier;
use GuzzleHttp\RetryMiddleware;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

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
        $user = User::all();
        $po_header = PoHeader::all();
        $po_detail = PoDetail::all();
        $satuan = Satuan::all();
        return view('po.index', ['user' => $user, 'po_header' => $po_header, 'po_detail' => $po_detail, 'satuan' => $satuan]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Fetch necessary data
        $user = User::all();
        $po_header = PoHeader::all();
        $po_detail = PoDetail::all();
        $satuan = Satuan::all();
        $suplier = Suplier::all();

        // Fetch items for each supplier
        $suplier1Items = DB::table('xtb_suplier1')->get();
        $suplier2Items = DB::table('xtb_suplier2')->get();
        $suplier3Items = DB::table('xtb_suplier3')->get();

        return view('po.create', compact(
            'user',
            'po_header',
            'satuan',
            'suplier',
            'suplier1Items',
            'suplier2Items',
            'suplier3Items',
            'po_detail'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validasi input
            $request->validate([
                'kode_po' => 'required|string|max:20',
                'nama_barang' => 'required|array',
                'nama_barang.*' => 'required|string',
                'tgl_po' => 'required|date',
                'tgl_kirim' => 'nullable|date',
                'suplier' => 'required|string|in:suplier1,suplier2,suplier3',
                'tipe_po' => 'required|in:Normal,Urgent',
                'top' => 'required|in:1 Hari,7 Hari,14 Hari,30 Hari',
                'tipe_top' => 'required|in:Sebelum Terima Barang,Setelah Terima Barang',
                'pic_terima' => 'nullable|string',
                'qty_po' => 'required|array',
                'qty_po.*' => 'required|string',
                'harga_beli' => 'nullable|array',
                'diskon' => 'nullable|array',
                'diskon_rp' => 'nullable|array',
                'ongkir' => 'required|array',
                'ongkir.*' => 'required|numeric',
            ]);

            DB::beginTransaction();

            // Menyimpan Header PO
            $poHeader = PoHeader::create([
                'kode_po' => $request->kode_po,
                'tgl_po' => $request->tgl_po,
                'tgl_kirim' => $request->tgl_kirim,
                'suplier' => $request->suplier,
                'nominal' => $request->total[0],
                'ongkir' => $request->ongkir[0],
                'tipe_po' => $request->tipe_po,
                'top' => $request->top,
                'tipe_top' => $request->tipe_top,
                'pic_terima' => $request->pic_terima,
            ]);

            if (!$poHeader) {
                throw new \Exception('Gagal menyimpan header PO');
            }

            // Menentukan tabel stok berdasarkan suplier yang dipilih
            $suplierTable = [
                'suplier1' => 'xtb_suplier1',
                'suplier2' => 'xtb_suplier2',
                'suplier3' => 'xtb_suplier3',
            ][$request->suplier];

            // Proses Detail PO
            foreach ($request->nama_barang as $key => $namaBarang) {
                // Mengambil data barang dari tabel supplier berdasarkan nama_barang
                $barang = DB::table($suplierTable)
                    ->where('nama_barang', $namaBarang) // Mencari berdasarkan nama_barang
                    ->first();

                if (!$barang) {
                    throw new \Exception("Barang tidak ditemukan untuk nama barang {$namaBarang}");
                }

                // Insert detail PO
                PoDetail::create([
                    'kode_po' => $poHeader->kode_po,
                    'kode_pr' => $request->kode_pr[$key],
                    'kode_barang' => $barang->kode_barang,
                    'nama_barang' => $namaBarang,
                    'satuan' => $barang->satuan,
                    'qty_po' => $request->qty_po[$key],
                    'diskon' => $barang->diskon,
                    'diskon_rp' => $request->diskon_rp[$key],
                    'harga_beli' => $request->harga_beli[$key],
                    'subtotal' => $request->subtotal[$key],
                ]);
            }

            DB::commit();

            return redirect()->route('po.index')
                ->with('success', 'Purchase Order berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Terjadi kesalahan: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan PO: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $kode_po)
    {
        $poHeader = PoHeader::with(['poDetail', 'suplier'])->findOrFail($kode_po);

        $suplier1Items = DB::table('xtb_suplier1')->get();
        $suplier2Items = DB::table('xtb_suplier2')->get();
        $suplier3Items = DB::table('xtb_suplier3')->get();
        
        return view('po.show', compact('poHeader', 'suplier1Items', 'suplier2Items', 'suplier3Items'));

        if (!$poHeader) {
            abort(404, "Data dengan kode_po {$kode_po} tidak ditemukan.");
        }
    
        dd($poHeader->toArray());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $kode_po)
    {
        // Ambil data header PO berdasarkan kode_po
        $po_header = PoHeader::where('kode_po', $kode_po)->firstOrFail();

        // Ambil data detail PO terkait
        $po_detail = PoDetail::where('kode_po', $kode_po)->get();

        // Ambil data supplier
        $suplier = Suplier::all();

        // Ambil data barang berdasarkan supplier (dummy table untuk contoh)
        $suplier1Items = DB::table('xtb_suplier1')->get();
        $suplier2Items = DB::table('xtb_suplier2')->get();
        $suplier3Items = DB::table('xtb_suplier3')->get();

        // Kirim data ke view
        return view('po.edit', compact('po_header', 'po_detail', 'suplier', 'suplier1Items', 'suplier2Items', 'suplier3Items'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $kode_po)
    {
        try {
            DB::beginTransaction();

            $poHeader = PoHeader::where('kode_po', $kode_po)->first();

            $suplierTable = [
                'suplier1' => 'xtb_suplier1',
                'suplier2' => 'xtb_suplier2',
                'suplier3' => 'xtb_suplier3',
            ][$request->suplier];

            
            if (!$poHeader) {
                return redirect()->route('po.index')->with('error', 'Purchase Order not found');
            }

            $poHeader->update([
                'tgl_po' => $request->tgl_po,
                'tgl_kirim' => $request->tgl_kirim,
                'suplier' => $request->suplier,
                'tipe_po' => $request->tipe_po,
                'top' => $request->top,
                'tipe_top' => $request->tipe_top,
                'nominal' => $request->total[0],
                'ongkir' => $request->ongkir[0],
                'pic_terima' => auth()->user()->name,
            ]);

            PoDetail::where('kode_po', $kode_po)->delete();

            foreach ($request->nama_barang as $key => $namaBarang) {

                $barang = DB::table($suplierTable)
                    ->where('nama_barang', $namaBarang) // Mencari berdasarkan nama_barang
                    ->first();

                PoDetail::create([
                    'kode_po' => $kode_po,
                    'kode_pr' => $request->kode_pr[$key],
                    'kode_barang' => $barang->kode_barang,
                    'nama_barang' => $namaBarang,
                    'satuan' => $request->satuan[$key],
                    'qty_po' => $request->qty_po[$key],
                    'harga_beli' => $request->harga_beli[$key],
                    'diskon' => $request->diskon[$key],
                    'diskon_rp' => $request->diskon_rp[$key],
                    'subtotal' => $request->subtotal[$key],
                ]);
            }

            DB::commit();

            return redirect()->route('po.index')->with('success', 'Purchase Order updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Update failed: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $kode_po)
    {
        try {
            DB::beginTransaction();

            PoDetail::where('kode_po', $kode_po)->delete();

            PoHeader::where('kode_po', $kode_po)->delete();
    
            DB::commit();
    
            return redirect()->route('po.index')->with('success', 'Data PO barang berhasil dihapus.');
    
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Terjadi kesalahan saat menghapus PO: ' . $e->getMessage());
            return redirect()->route('po.index')->with('error', 'Gagal menghapus PO: ' . $e->getMessage());
        }
    }

    public function getSupplierItems($supplier)
    {
        $items = DB::table('barang')
            ->where('supplier', $supplier)
            ->select('kode_barang', 'nama_barang', 'harga_beli', 'stok', 'disc')
            ->get();

        return response()->json($items);
    }
}
