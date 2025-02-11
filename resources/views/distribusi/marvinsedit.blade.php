@php
                function getStock($gudangAsal, $kodeBarang, $stokGudang1, $stokGudang2, $stokGudang3, $stokGudang) {
                    switch ($gudangAsal) {
                        case 'gudang1':
                            $stokData = $stokGudang1->where('kode_barang', $kodeBarang)->first();
                            break;
                        case 'gudang2':
                            $stokData = $stokGudang2->where('kode_barang', $kodeBarang)->first();
                            break;
                        case 'gudang3':
                            $stokData = $stokGudang3->where('kode_barang', $kodeBarang)->first();
                            break;
                        default: // Default to Gudang Utama
                            $stokData = $stokGudang->where('kode_barang', $kodeBarang)->first();
                            break;
                    }
                    return $stokData->stok ?? 0; // Return stok or 0 if not found
                }
                @endphp


public function edit($kode)
{
    // Get list of warehouses
    $gudangList = [
        'gudang' => 'Gudang Utama',
        'gudang1' => 'Gudang 1',
        'gudang2' => 'Gudang 2',
        'gudang3' => 'Gudang 3'
    ];

    // Get distribusi header and detail
    $distribusiHeader = DistribusiHeader::with('distribusiDetail')->where('kode', $kode)->firstOrFail();

    // Get all items from master table
    $barang = DB::table('xtb_barang')->get();

    // Prepare stock data for each warehouse (same as create function)
    $gudang1Items = DB::table('xtb_stok1')
        ->join('xtb_barang', 'xtb_stok1.kode_barang', '=', 'xtb_barang.kode_barang')
        ->select('xtb_stok1.*', 'xtb_barang.nama_barang')
        ->where('xtb_stok1.stok', '>', 0)
        ->get();

    $gudang2Items = DB::table('xtb_stok2')
        ->join('xtb_barang', 'xtb_stok2.kode_barang', '=', 'xtb_barang.kode_barang')
        ->select('xtb_stok2.*', 'xtb_barang.nama_barang')
        ->where('xtb_stok2.stok', '>', 0)
        ->get();

    $gudang3Items = DB::table('xtb_stok3')
        ->join('xtb_barang', 'xtb_stok3.kode_barang', '=', 'xtb_barang.kode_barang')
        ->select('xtb_stok3.*', 'xtb_barang.nama_barang')
        ->where('xtb_stok3.stok', '>', 0)
        ->get();

    $gudangItems = DB::table('xtb_stok')
        ->join('xtb_barang', 'xtb_stok.kode_barang', '=', 'xtb_barang.kode_barang')
        ->select('xtb_stok.*', 'xtb_barang.nama_barang')
        ->where('xtb_stok.stok', '>', 0)
        ->get();

    // Get stock data for each warehouse
    $stokGudang1 = DB::table('xtb_stok1')
        ->join('xtb_barang', 'xtb_stok1.kode_barang', '=', 'xtb_barang.kode_barang')
        ->select('xtb_stok1.kode_barang', 'xtb_barang.nama_barang', 'xtb_stok1.stok')
        ->where('xtb_stok1.stok', '>', 0)
        ->get();

    $stokGudang2 = DB::table('xtb_stok2')
        ->join('xtb_barang', 'xtb_stok2.kode_barang', '=', 'xtb_barang.kode_barang')
        ->select('xtb_stok2.kode_barang', 'xtb_barang.nama_barang', 'xtb_stok2.stok')
        ->where('xtb_stok2.stok', '>', 0)
        ->get();

    $stokGudang3 = DB::table('xtb_stok3')
        ->join('xtb_barang', 'xtb_stok3.kode_barang', '=', 'xtb_barang.kode_barang')
        ->select('xtb_stok3.kode_barang', 'xtb_barang.nama_barang', 'xtb_stok3.stok')
        ->where('xtb_stok3.stok', '>', 0)
        ->get();

    $stokGudang = DB::table('xtb_stok')
        ->join('xtb_barang', 'xtb_stok.kode_barang', '=', 'xtb_barang.kode_barang')
        ->select('xtb_stok.kode_barang', 'xtb_barang.nama_barang', 'xtb_stok.stok')
        ->where('xtb_stok.stok', '>', 0)
        ->get();

        return view('distribusi.edit', [
            'distribusiHeader' => $distribusiHeader,
            'gudangList' => $gudangList,
            'barang' => $barang,
            'gudang1Items' => $gudang1Items,
            'gudang2Items' => $gudang2Items,
            'gudang3Items' => $gudang3Items,
            'gudangItems' => $gudangItems,
            'stokGudang1' => collect($stokGudang1),
            'stokGudang2' => collect($stokGudang2),
            'stokGudang3' => collect($stokGudang3),
            'stokGudang' => collect($stokGudang)
        ]);
}