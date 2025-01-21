<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gudang;

class GudangController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $gudang = DB::table('xtb_barang')
            ->leftJoin('users as creator', 'creator.id', '=', 'xtb_barang.user_id')
            ->leftJoin('users as updater', 'updater.id', '=', 'xtb_barang.updated_id')
            ->leftJoin('xtb_stok', 'xtb_stok.kode_barang', '=', 'xtb_barang.kode_barang')
            ->leftJoin('xtb_satuan', 'xtb_satuan.id_satuan', '=', 'xtb_barang.satuan')
            ->select(
                'xtb_barang.*',
                'creator.name as user_name',
                'updater.name as updated_by',
                DB::raw('IFNULL(xtb_stok.stok, 0) as stok_barang'),
                'xtb_satuan.satuan as satuan_barang'
            )
            ->get();

        $gudangDipilih = $request->get('gudang', 'gudang_1'); // Default ke Gudang 1

        $dataGudang = [];
        if ($gudangDipilih === 'gudang_1') {
            $dataGudang = DB::table('xtb_gudang1')
            ->leftJoin('users as creator', 'creator.id', '=', 'xtb_gudang1.user_id')
            ->leftJoin('users as updater', 'updater.id', '=', 'xtb_gudang1.updated_id')
            ->leftJoin('xtb_stok1', 'xtb_stok1.kode_barang', '=', 'xtb_gudang1.kode_barang')
            ->leftJoin('xtb_satuan', 'xtb_satuan.id_satuan', '=', 'xtb_gudang1.satuan')
            ->select(
                'xtb_gudang1.*',
                'creator.name as user_name',
                'updater.name as updated_by',
                DB::raw('IFNULL(xtb_stok1.stok, 0) as stok_barang'),
                'xtb_satuan.satuan as satuan_barang'
            )
            ->get();
        } elseif ($gudangDipilih === 'gudang_2') {
            $dataGudang = DB::table('xtb_gudang2')
            ->leftJoin('users as creator', 'creator.id', '=', 'xtb_gudang2.user_id')
            ->leftJoin('users as updater', 'updater.id', '=', 'xtb_gudang2.updated_id')
            ->leftJoin('xtb_stok2', 'xtb_stok2.kode_barang', '=', 'xtb_gudang2.kode_barang')
            ->leftJoin('xtb_satuan', 'xtb_satuan.id_satuan', '=', 'xtb_gudang2.satuan')
            ->select(
                'xtb_gudang2.*',
                'creator.name as user_name',
                'updater.name as updated_by',
                DB::raw('IFNULL(xtb_stok2.stok, 0) as stok_barang'),
                'xtb_satuan.satuan as satuan_barang'
            )
            ->get();
        } elseif ($gudangDipilih === 'gudang_3') {
            $dataGudang = DB::table('xtb_gudang3')
            ->leftJoin('users as creator', 'creator.id', '=', 'xtb_gudang3.user_id')
            ->leftJoin('users as updater', 'updater.id', '=', 'xtb_gudang3.updated_id')
            ->leftJoin('xtb_stok3', 'xtb_stok3.kode_barang', '=', 'xtb_gudang3.kode_barang')
            ->leftJoin('xtb_satuan', 'xtb_satuan.id_satuan', '=', 'xtb_gudang3.satuan')
            ->select(
                'xtb_gudang3.*',
                'creator.name as user_name',
                'updater.name as updated_by',
                DB::raw('IFNULL(xtb_stok3.stok, 0) as stok_barang'),
                'xtb_satuan.satuan as satuan_barang'
            )
            ->get();
        }

        // Assign the correct value to $gudangUtama
        $gudangUtama = $gudang;

        // Kirim data ke view
        return view('gudang.index', compact('gudangUtama', 'dataGudang', 'gudangDipilih'));
    }

    public function create()
    {
        
    }

    public function store(Request $request)
    {
        
    }

    public function edit(string $kode_barang)
    {
    }

    public function update(Request $request, string $kode_barang)
    {
        

    }

    public function destroy(string $kode_barang)
    {
    }

}