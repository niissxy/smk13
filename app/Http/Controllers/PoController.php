<?php

namespace App\Http\Controllers;

use App\Models\PoHeader;
use App\Models\PoDetail;
use App\Models\User;
use App\Models\Satuan;
use App\Models\Suplier;
use App\Models\Barang;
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
        $po_header = PoHeader::all();
        $po_detail = PoDetail::all();
        return view('po.index', ['po_header' => $po_header, 'po_detail' => $po_detail]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = User::all();
        $po_header = PoHeader::all();
        $po_detail = PoDetail::all();
        $barang = Barang::all();
        $satuan = Satuan::all();
        $suplier = Suplier::all();

        // Fetch data for each supplier table
        $suplier1Items = DB::table('xtb_suplier1')->select('kode_barang', 'nama_barang', 'satuan', 'diskon', 'harga_beli')->get();
        $suplier2Items = DB::table('xtb_suplier2')->select('kode_barang', 'nama_barang', 'satuan', 'diskon', 'harga_beli')->get();
        $suplier3Items = DB::table('xtb_suplier3')->select('kode_barang', 'nama_barang', 'satuan', 'diskon', 'harga_beli')->get();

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

        return view('po.create', compact(
            'user', 
            'po_header', 
            'po_detail', 
            'barang',
            'satuan',
            'suplier',
            'suplier1Items',
            'suplier2Items',
            'suplier3Items'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_po' => 'required|unique:po_headers,kode_po',
            'tgl_po' => 'required|date',
            'tgl_kirim' => 'nullable|date',
            'suplier' => 'required|string|in:xtb_suplier1,xtb_suplier2,xtb_suplier3',
            'nominal' => 'nullable|numeric',
            'tipe_po' => 'required|in:Normal,Urgent',
            'top' => 'required|in:1 Hari,7 Hari,14 Hari,30 Hari',
            'tipe_top' => 'required|in:Sebelum Terima Barang,Setelah Terima Barang',
            'pic_terima' => 'nullable|string',
            'kode_pr' => 'required|array',
        ]);
    
        DB::transaction(function () use ($request) {
            // Simpan data header PO
            $poHeader = PoHeader::create([
                'kode_po' => $request->kode_po,
                'tgl_po' => $request->tgl_po,
                'tgl_kirim' => $request->tgl_kirim,
                'suplier' => $request->suplier,
                'nominal' => $request->nominal,
                'tipe_po' => $request->tipe_po,
                'top' => $request->top,
                'tipe_top' => $request->tipe_top,
                'pic_terima' => $request->pic_terima,
            ]);
    
            // Ambil data barang dari tabel suplier yang dipilih
            $suplierTable = $request->suplier;
            foreach($request->kode_pr as $index => $kodePR) {
                $barangData = DB::table($suplierTable)
                    ->where('kode_barang', $kodePR)
                    ->first();
    
                if ($barangData) {
                    $harga = floatval($barangData->harga_jual);
                    $qty = floatval($request->quantity[$index]);
                    $disc = floatval($barangData->diskon);
                    $discNominal = ($harga * $disc) / 100;
                    $subtotal = ($harga - $discNominal) * $qty;
    
                    PoDetail::create([
                        'kode_po' => $request->kode_po,
                        'kode_pr' => $kodePR,
                        'nama_barang' => $barangData->nama_barang,
                        'satuan' => $barangData->satuan,
                        'qty_po' => $qty,
                        'harga' => $harga,
                        'disc' => $disc,
                        'disc_nominal' => $discNominal,
                        'subtotal' => $subtotal,
                    ]);
                }
            }
        });
    
        return redirect()->route('po.index')->with('success', 'Purchase Order berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show (string $kode_po)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit (string $kode_po)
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
    public function update(Request $request, string $kode_po)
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
    public function destroy (string $kode_po)
    {
        $po = DB::table('po_header')->where('kode_po', $kode_po)->delete();
        return redirect()->route('po.index')->with('status', 'Data PO barang berhasil dihapus.');
    }

    public function getSupplierItems($supplier)
{
    // Sesuaikan dengan struktur database Anda
    $items = DB::table('barang')
        ->where('supplier', $supplier)
        ->select('kode_barang', 'nama_barang', 'harga_jual', 'stok', 'disc')
        ->get();

    return response()->json($items);
}
}
