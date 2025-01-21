<?php

namespace App\Http\Controllers;

use App\Models\PoHeader;
use App\Models\PoDetail;
use App\Models\User;
use App\Models\Satuan;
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
        $user = User::all();
        $po_header = PoHeader::all();
        $po_detail = PoDetail::all();
        $satuan = Satuan::all();
        return view('po.create', ['user' => $user, 'po_header' => $po_header, 'po_detail' => $po_detail, 'satuan' => $satuan]);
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
            'suplier' => 'required|string',
            'nominal' => 'nullable|numeric',
            'tipe_po' => 'required|in:Normal,Urgent',
            'top' => 'required|in:1 Hari,7 Hari,14 Hari,30 Hari',
            'tipe_top' => 'required|in:Sebelum Terima Barang,Setelah Terima Barang',
            'pic_terima' => 'nullable|string',
            'kode_pr' => 'required|array', // Menangani banyak kode PR
            'nama_barang' => 'required|array', // Menangani banyak barang
            'satuan' => 'required|array', // Menangani banyak satuan
            'quantity' => 'required|array', // Menangani banyak quantity
            'harga' => 'required|array', // Menangani banyak harga
            'disc' => 'nullable|array', // Diskon dalam persentase
            'disc_nominal' => 'nullable|array', // Diskon nominal
            'subtotal' => 'required|array', // Subtotal untuk setiap barang
        ]);
    
        $user = auth()->user();
    
        DB::transaction(function () use ($request, $user) {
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
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    
            // Simpan data detail PO
            foreach ($request->kode_pr as $key => $kodePr) {
                PoDetail::create([
                    'kode_pr' => $kodePr,
                    'nama_barang' => $request->nama_barang[$key],
                    'satuan' => $request->satuan[$key],
                    'qty_po' => $request->quantity[$key],
                    'harga' => $request->harga[$key],
                    'disc' => $request->disc[$key] ?? null,
                    'disc_nominal' => $request->disc_nominal[$key] ?? null,
                    'subtotal' => $request->subtotal[$key],
                ]);
            }
        });

        return redirect()->back()->with('success', 'Purchase Order berhasil dibuat.');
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
}
