<?php

namespace App\Http\Controllers;

use App\Models\PoHeader;
use App\Models\PoDetail;
use App\Models\User;
use App\Models\Satuan;
use App\Models\Suplier;
use App\Models\PenerimaanBarang;
use GuzzleHttp\RetryMiddleware;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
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
        return view('po.index', ['user' => $user, 'po_header' => $po_header, 'po_detail' => $po_detail]);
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

        // Fetch items from xtb_barang
        $barangItems = DB::table('xtb_barang')->get();

        $lastPo = PoHeader::orderBy('kode_po', 'desc')->first();

        if ($lastPo) {
            // Ambil angka setelah "PO" dari kode_po terakhir
            $lastKodePoNumber = substr($lastPo->kode_po, 2); // Mengambil bagian setelah "PO"
            $nextKodePoNumber = str_pad(intval($lastKodePoNumber) + 1, 3, '0', STR_PAD_LEFT); // Increment angka dan pad dengan 0
            $kodePo = 'PO' . $nextKodePoNumber; // Format kode_po baru
        } else {
            // Jika belum ada kode_po sebelumnya, set kode_po pertama
            $kodePo = 'PO001';
        }

        return view('po.create', compact(
            'user',
            'po_header',
            'satuan',
            'kodePo',
            'suplier',
            'barangItems',
            'po_detail'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    // Controller Method
    public function store(Request $request)
    {
        try {
            // Validasi input
            $validatedData = $request->validate([
                'kode_po' => 'nullable|string|max:20',
                'nama_barang' => 'required|array|min:1',
                'nama_barang.*' => 'required|string|exists:xtb_barang,nama_barang',
                'tgl_po' => 'required|date',
                'tgl_kirim' => 'nullable|date',
                'suplier' => 'required|string',
                'tipe_po' => 'required|in:Normal,Urgent',
                'top' => 'required|in:1 Hari,7 Hari,14 Hari,30 Hari',
                'tipe_top' => 'required|in:Sebelum Terima Barang,Setelah Terima Barang',
                'pic_terima' => 'nullable|string',
                'qty_po' => 'required|array|min:1',
                'qty_po.*' => 'required|numeric|min:1',
                'harga_beli' => 'required|array',
                'harga_beli.*' => 'required|numeric|min:0',
                'diskon' => 'nullable|array',
                'diskon.*' => 'nullable|numeric|min:0|max:100',
                'diskon_rp' => 'nullable|array',
                'diskon_rp.*' => 'nullable|numeric|min:0',
                'subtotal' => 'required|array',
                'subtotal.*' => 'required|numeric|min:0',
                'ongkir' => 'nullable|numeric|min:0',
                'total' => 'required|numeric|min:0'
            ]);

            // Panggil method createPoHeaderWithDetails untuk menyimpan PO Header dan Detail
            $poHeader = PoHeader::createPoHeaderWithDetails($request);

            return redirect()->route('po.index')
                ->with('success', 'Purchase Order berhasil disimpan.');
        } catch (\Exception $e) {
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

        // Ambil data barang dari tabel xtb_barang
        $barangItems = DB::table('xtb_barang')->get();

        return view('po.show', compact('poHeader', 'barangItems'));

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

        // Fetch items from xtb_barang
        $barangItems = DB::table('xtb_barang')->get();

        // Kirim data ke view
        return view('po.edit', compact('po_header', 'po_detail', 'suplier', 'barangItems'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $kode_po)
{
    try {
        DB::beginTransaction();

        // Debugging: Dump the entire request to see its structure
        \Log::info('Full Request Data:', $request->all());

        // Find the PO Header
        $poHeader = PoHeader::where('kode_po', $kode_po)->first();
        
        if (!$poHeader) {
            return redirect()->route('po.index')->with('error', 'Purchase Order not found');
        }

        // Add null checks and type conversion
        $nominal = is_array($request->total) ? ($request->total[0] ?? 0) : ($request->total ?? 0);
        $ongkir = is_array($request->ongkir) ? ($request->ongkir[0] ?? 0) : ($request->ongkir ?? 0);

        // Update PO Header
        $poHeader->update([
            'tgl_po' => $request->tgl_po,
            'tgl_kirim' => $request->tgl_kirim,
            'suplier' => $request->suplier,
            'tipe_po' => $request->tipe_po,
            'top' => $request->top,
            'tipe_top' => $request->tipe_top,
            'nominal' => $nominal,
            'ongkir' => $ongkir,
            'pic_terima' => $request->pic_terima,
        ]);

        // Add debugging for nama_barang
        if (!is_array($request->nama_barang)) {
            \Log::error('nama_barang is not an array', ['nama_barang' => $request->nama_barang]);
            throw new \Exception('Invalid nama_barang data');
        }

        // Delete existing PO Details
        PoDetail::where('kode_po', $kode_po)->delete();

        // Create new PO Details
        foreach ($request->nama_barang as $key => $namaBarang) {
            // Get barang data from xtb_barang
            $barang = DB::table('xtb_barang')
                ->where('nama_barang', $namaBarang)
                ->first();

            PoDetail::create([
                'kode_po' => $kode_po,
                'kode_barang' => $barang ? $barang->kode_barang : null,
                'nama_barang' => $namaBarang,
                'satuan' => $request->satuan[$key] ?? null,
                'qty_po' => $request->qty_po[$key] ?? null,
                'harga_beli' => $request->harga_beli[$key] ?? null,
                'diskon' => $request->diskon[$key] ?? null,
                'diskon_rp' => $request->diskon_rp[$key] ?? null,
                'subtotal' => $request->subtotal[$key] ?? null,
            ]);
        }

        DB::commit();

        return redirect()->route('po.index')->with('success', 'Purchase Order updated successfully');
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Update Error: ' . $e->getMessage(), ['exception' => $e]);
        return redirect()->back()->with('error', 'Update failed: ' . $e->getMessage());
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $kode_po)
    {
        try {

            $isUsed = PenerimaanBarang::where('kode_po', $kode_po)->exists();

            if ($isUsed) {
                return redirect()->route('po.index')->with('error', 'Gagal menghapus PO: PO ini sudah digunakan dalam transaksi penerimaan barang.');
            } else {
                DB::beginTransaction();

                PoDetail::where('kode_po', $kode_po)->delete();

                PoHeader::where('kode_po', $kode_po)->delete();

                DB::commit();

                return redirect()->route('po.index')->with('success', 'Data PO barang berhasil dihapus.');
            }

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
