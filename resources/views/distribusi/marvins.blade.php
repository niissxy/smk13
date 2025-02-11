<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Jenis;
use App\Models\User;
use App\Models\DistribusiHeader;
use App\Models\DistribusiDetail;
use Illuminate\Support\Facades\Log;

class DistribusiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function getBarangByGudang(Request $request)
    {
        $gudang = $request->input('gudang_asal');
        
        $stockTables = [
            'gudang' => 'xtb_stok',
            'gudang1' => 'xtb_stok1',
            'gudang2' => 'xtb_stok2',
            'gudang3' => 'xtb_stok3'
        ];
    
        $stockTable = $stockTables[$gudang] ?? 'xtb_stok';
    
        $barang = DB::table($stockTable)
            ->join('xtb_barang', "$stockTable.kode_barang", '=', 'xtb_barang.kode_barang')
            ->select('xtb_barang.kode_barang', 'xtb_barang.nama_barang', "$stockTable.stok")
            ->get();
    
        dd($barang); // Debugging: Cek hasil query sebelum dikirim ke frontend
    }
    

    public function index()
    {
        $distribusi = DistribusiHeader::all();
        return view('distribusi.index', compact('distribusi'));
    }

    public function create()
    {
        $barang = Barang::all();
        $stokGudang = DB::table('xtb_stok')->get();
        $stokGudang1 = DB::table('xtb_stok1')->get();
        $stokGudang2 = DB::table('xtb_stok2')->get();
        $stokGudang3 = DB::table('xtb_stok3')->get();
        $distribusi_detail = DistribusiDetail::all();
        
        $gudang1Items = DB::table('xtb_gudang1')
            ->join('xtb_barang', 'xtb_gudang1.kode_barang', '=', 'xtb_barang.kode_barang')
            ->select('xtb_gudang1.kode_barang', 'xtb_barang.nama_barang', 'xtb_stok.stok',)
            ->get();

        $gudang1Items = DB::table('xtb_gudang1')
            ->join('xtb_barang', 'xtb_gudang1.kode_barang', '=', 'xtb_barang.kode_barang')
            ->select('xtb_stok1.kode_barang', 'xtb_barang.nama_barang', 'xtb_stok1.stok',)
            ->get();

        $gudang2Items = DB::table('xtb_gudang2')
            ->join('xtb_barang', 'xtb_gudang2.kode_barang', '=', 'xtb_barang.kode_barang')
            ->select('xtb_stok2.kode_barang', 'xtb_barang.nama_barang', 'xtb_stok2.stok',)
            ->get();

        $gudang3Items = DB::table('xtb_gudang3')
            ->join('xtb_barang', 'xtb_gudang3.kode_barang', '=', 'xtb_barang.kode_barang')
            ->select('xtb_stok3.kode_barang', 'xtb_barang.nama_barang', 'xtb_stok3.stok',)
            ->get();
        return view('distribusi.create', compact('distribusi_detail', 'distribusi', 'barang', 'gudang1Items', 'gudang2Items', 'gudang3Items', 'stokGudang1', 'stokGudang2', 'stokGudang3'));
    }

    /**
     * Store a newly created resource in storage.
     */



    public function store(Request $request)
    {
        try {
            $request->validate([
                'tanggal' => 'required|date',
                'gudang_asal' => 'required|string',
                'gudang_tujuan' => 'required|string',
                'keterangan_header' => 'required|string|max:255',
                'quantity' => 'required|array',
                'quantity.*' => 'required|integer|min:1',
                'kode_barang' => 'required|array',
                'kode_barang.*' => 'required|string',
            ]);

            DB::beginTransaction();

            // Ambil kode distribusi terakhir dari database
            $lastKodeDistribusi = DB::table('distribusi_header')
                ->where('kode', 'like', 'DST-%')
                ->orderBy('kode', 'desc')
                ->value('kode');

            // Jika ada kode terakhir, buat kode baru dengan format DST-XXXX
            if ($lastKodeDistribusi) {
                $nextKode = 'DST-' . str_pad((intval(substr($lastKodeDistribusi, 4)) + 1), 4, '0', STR_PAD_LEFT);
            } else {
                $nextKode = 'DST-0001';
            }

            // Menyimpan header distribusi
            $distribusiHeader = new DistribusiHeader([
                'kode' => $nextKode,
                'tanggal' => $request->tanggal,
                'gudang_asal' => $request->gudang_asal,
                'gudang_tujuan' => $request->gudang_tujuan,
                'keterangan_header' => $request->keterangan_header,
            ]);
            $distribusiHeader->save();

            // Simpan detail distribusi
            foreach ($request->kode_barang as $key => $kode_barang) {
                $quantity = $request->quantity[$key];

                // Mapping stock tables based on source warehouse
                $stockTables = [
                    'gudang' => 'xtb_stok',
                    'gudang1' => 'xtb_stok1',
                    'gudang2' => 'xtb_stok2',
                    'gudang3' => 'xtb_stok3'
                ];

                // Mengecek apakah stok barang tersedia di gudang asal
                $stockTable = $stockTables[$request->gudang_asal] ?? 'xtb_stok';
                $barangStok = DB::table($stockTable)->where('kode_barang', $kode_barang)->first();
                
                if (!$barangStok || $barangStok->stok < $quantity) {
                    throw new \Exception("Stok tidak mencukupi untuk barang {$kode_barang}");
                }

                // Mengurangi stok barang di gudang asal
                DB::table($stockTable)
                    ->where('kode_barang', $kode_barang)
                    ->update([
                        'stok' => $barangStok->stok - $quantity,
                    ]);

                // Menentukan nama tabel stok tujuan berdasarkan gudang tujuan
                $stockTableTujuan = $stockTables[$request->gudang_tujuan] ?? 'xtb_stok';

                // Menambahkan stok ke gudang tujuan
                $barangTujuan = DB::table($stockTableTujuan)->where('kode_barang', $kode_barang)->first();
                if ($barangTujuan) {
                    DB::table($stockTableTujuan)
                        ->where('kode_barang', $kode_barang)
                        ->update([
                            'stok' => $barangTujuan->stok + $quantity,
                        ]);
                } else {
                    DB::table($stockTableTujuan)->insert([
                        'kode_barang' => $kode_barang,
                        'nama_barang' => DB::table('xtb_barang')->where('kode_barang', $kode_barang)->value('nama_barang'),
                        'stok' => $quantity,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // Menyimpan Detail Distribusi
                DistribusiDetail::create([
                    'kode' => $nextKode,
                    'kode_barang' => $kode_barang,
                    'nama_barang' => DB::table('xtb_barang')->where('kode_barang', $kode_barang)->value('nama_barang'),
                    'quantity' => $quantity,
                    'keterangan' => $request->keterangan[$key] ?? null,
                ]);
            }

            DB::commit();

            return redirect()->route('distribusi.index')
                ->with('success', 'Data distribusi berhasil disimpan dan stok berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data distribusi: ' . $e->getMessage());
        }
    }

    public function edit($kode)
{
    $distribusiHeader = DistribusiHeader::with('distribusiDetail')->where('kode', $kode)->firstOrFail();

    $barang = Barang::all();
    
    $stockTables = [
        'gudang' => 'xtb_stok',
        'gudang1' => 'xtb_stok1',
        'gudang2' => 'xtb_stok2',
        'gudang3' => 'xtb_stok3'
    ];

    $gudangAsalTable = $stockTables[$distribusiHeader->gudang_asal] ?? null;
    $gudangTujuanTable = $stockTables[$distribusiHeader->gudang_tujuan] ?? null;

    $gudangAsal = $gudangAsalTable ? DB::table($gudangAsalTable)->get() : [];
    $gudangTujuan = $gudangTujuanTable ? DB::table($gudangTujuanTable)->get() : [];

    return view('distribusi.edit', compact('distribusiHeader', 'barang', 'gudangAsal', 'gudangTujuan'));
}

public function update(Request $request, $kode)
{
    try {
        $request->validate([
            'tanggal' => 'required|date',
            'gudang_asal' => 'required|string',
            'gudang_tujuan' => 'required|string',
            'keterangan_header' => 'required|string|max:255',
            'quantity' => 'required|array',
            'quantity.*' => 'required|integer|min:1',
            'kode_barang' => 'required|array',
            'kode_barang.*' => 'required|string',
        ]);

        DB::beginTransaction();

        $distribusiHeader = DistribusiHeader::where('kode', $kode)->firstOrFail();
        $oldDetails = DistribusiDetail::where('kode', $kode)->get();

        $stockTables = [
            'gudang' => 'xtb_stok',
            'gudang1' => 'xtb_stok1',
            'gudang2' => 'xtb_stok2',
            'gudang3' => 'xtb_stok3'
        ];

        $oldStockTableAsal = $stockTables[$distribusiHeader->gudang_asal] ?? null;
        $oldStockTableTujuan = $stockTables[$distribusiHeader->gudang_tujuan] ?? null;

        // Kembalikan stok sebelum update
        if ($oldStockTableAsal && $oldStockTableTujuan) {
            foreach ($oldDetails as $detail) {
                DB::table($oldStockTableAsal)->where('kode_barang', $detail->kode_barang)->increment('stok', $detail->quantity);
                DB::table($oldStockTableTujuan)->where('kode_barang', $detail->kode_barang)->decrement('stok', $detail->quantity);
            }
        }

        // Update header distribusi
        $distribusiHeader->update([
            'tanggal' => $request->tanggal,
            'gudang_asal' => $request->gudang_asal,
            'gudang_tujuan' => $request->gudang_tujuan,
            'keterangan_header' => $request->keterangan_header,
        ]);

        // Hapus detail lama
        DistribusiDetail::where('kode', $kode)->delete();

        // Gunakan tabel stok baru berdasarkan gudang asal & tujuan
        $newStockTableAsal = $stockTables[$request->gudang_asal] ?? null;
        $newStockTableTujuan = $stockTables[$request->gudang_tujuan] ?? null;

        if (!$newStockTableAsal || !$newStockTableTujuan) {
            throw new \Exception("Gudang tidak valid.");
        }

        // Simpan detail distribusi baru dan perbarui stok
        foreach ($request->kode_barang as $key => $kode_barang) {
            $quantity = $request->quantity[$key];

            $barangStok = DB::table($newStockTableAsal)->where('kode_barang', $kode_barang)->first();
            if (!$barangStok || $barangStok->stok < $quantity) {
                throw new \Exception("Stok tidak mencukupi untuk barang {$kode_barang} di {$request->gudang_asal}");
            }

            // Kurangi stok di gudang asal
            DB::table($newStockTableAsal)
                ->where('kode_barang', $kode_barang)
                ->update([
                    'stok' => $barangStok->stok - $quantity,
                ]);

            // Tambahkan stok di gudang tujuan
            $barangTujuan = DB::table($newStockTableTujuan)->where('kode_barang', $kode_barang)->first();
            if ($barangTujuan) {
                DB::table($newStockTableTujuan)
                    ->where('kode_barang', $kode_barang)
                    ->update([
                        'stok' => $barangTujuan->stok + $quantity,
                    ]);
            } else {
                DB::table($newStockTableTujuan)->insert([
                    'kode_barang' => $kode_barang,
                    'nama_barang' => DB::table('xtb_barang')->where('kode_barang', $kode_barang)->value('nama_barang'),
                    'stok' => $quantity,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Simpan detail distribusi baru
            DistribusiDetail::create([
                'kode' => $kode,
                'kode_barang' => $kode_barang,
                'nama_barang' => DB::table('xtb_barang')->where('kode_barang', $kode_barang)->value('nama_barang'),
                'quantity' => $quantity,
                'keterangan' => $request->keterangan[$key] ?? null,
            ]);
        }

        DB::commit();

        return redirect()->route('distribusi.index')
            ->with('success', 'Data distribusi berhasil diperbarui dan stok diperbarui dengan benar.');
    } catch (\Exception $e) {
        DB::rollBack();

        return redirect()->back()
            ->withInput()
            ->with('error', 'Gagal memperbarui data distribusi: ' . $e->getMessage());
    }
}


    public function destroy(string $kode)
    {
        try {
            DB::beginTransaction();

            $distribusiHeader = DistribusiHeader::where('kode', $kode)->first();

            if (!$distribusiHeader) {
                throw new \Exception('Data distribusi tidak ditemukan');
            }

            $distribusiDetail = DistribusiDetail::where('kode', $distribusiHeader->kode)->get();

            foreach ($distribusiDetail as $detail) {
                // Mengembalikan stok barang yang terdistribusi ke gudang asal
                DB::table('xtb_stok')
                    ->where('kode_barang', $detail->kode_barang)
                    ->increment('stok', $detail->quantity);

                $stockTableTujuan = 'xtb_stok' . substr($distribusiHeader->gudang_tujuan, -1);

                DB::table($stockTableTujuan)
                    ->where('kode_barang', $detail->kode_barang)
                    ->decrement('stok', $detail->quantity);
            }

            DistribusiDetail::where('kode', $distribusiHeader->kode)->delete();
            $distribusiHeader->delete();

            DB::commit();

            return response()->json(['message' => 'Data berhasil dihapus dan stok berhasil dikembalikan'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal menghapus data distribusi: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal menghapus data: ' . $e->getMessage()], 500);
        }
    }

    public function show($kode)
    {
        $distribusiHeader = DistribusiHeader::with(['distribusiDetail'])->findOrFail($kode);

        return view('distribusi.show', compact('distribusiHeader'));
    }
}



$barang = DB::table('xtb_barang')
            ->leftJoin('xtb_stok', 'xtb_barang.kode_barang', '=', 'xtb_stok.kode_barang')
            ->select(
                'xtb_barang.kode_barang',
                'xtb_barang.nama_barang',
                DB::raw('COALESCE(xtb_stok.stok, 0) AS stok_barang')
            )
            ->get();

        $stok = DB::table('xtb_stok')->get();







        public function create()
    {
        $barang = Barang::all();
        $stokGudang = DB::table('xtb_stok')->get();
        $stokGudang1 = DB::table('xtb_stok1')->get();
        $stokGudang2 = DB::table('xtb_stok2')->get();
        $stokGudang3 = DB::table('xtb_stok3')->get();
        $distribusi_detail = DistribusiDetail::all();
        
        $barang = Barang::all();

        // Ambil stok untuk setiap gudang
        $gudang1Items = DB::table('xtb_stok1')
            ->leftJoin('xtb_barang', 'xtb_stok1.kode_barang', '=', 'xtb_barang.kode_barang')
            ->select('xtb_barang.kode_barang', 'xtb_barang.nama_barang', DB::raw('COALESCE(xtb_stok1.stok, 0) AS stok'))
            ->get();

        $gudang2Items = DB::table('xtb_stok2')
            ->leftJoin('xtb_barang', 'xtb_stok2.kode_barang', '=', 'xtb_barang.kode_barang')
            ->select('xtb_barang.kode_barang', 'xtb_barang.nama_barang', DB::raw('COALESCE(xtb_stok2.stok, 0) AS stok'))
            ->get();

        $gudang3Items = DB::table('xtb_stok3')
            ->leftJoin('xtb_barang', 'xtb_stok3.kode_barang', '=', 'xtb_barang.kode_barang')
            ->select('xtb_barang.kode_barang', 'xtb_barang.nama_barang', DB::raw('COALESCE(xtb_stok3.stok, 0) AS stok'))
            ->get();

            
            
        return view('distribusi.create', compact('distribusi_detail', 'barang', 'gudang1Items', 'gudang2Items', 'gudang3Items', 'stokGudang1', 'stokGudang2', 'stokGudang3'));
    }








    <script>
    document.addEventListener('DOMContentLoaded', function () {
    const addRowBtn = document.getElementById('addRow');
    const distribusiDetail = document.getElementById('distribusi_detail');
    const gudangSelect = document.getElementById('gudang_asal');

    // Proper JSON encoding to avoid syntax errors
    const stokData = {!! json_encode([
        'gudang' => $stokGudang,
        'gudang1' => $stokGudang1,
        'gudang2' => $stokGudang2,
        'gudang3' => $stokGudang3
    ]) !!};

    function getSelectedItems() {
        return Array.from(document.querySelectorAll('select[name="nama_barang[]"]'))
            .map(select => select.value)
            .filter(value => value !== "");
    }

    function updateDropdownOptions() {
        const selectedItems = getSelectedItems();
        const currentGudang = gudangSelect.value;
        const currentStockData = stokData[currentGudang] || [];

        document.querySelectorAll('select[name="nama_barang[]"]').forEach(select => {
            const currentSelection = select.value;
            select.innerHTML = '<option value="">-- Pilih Nama Barang --</option>';

            currentStockData.forEach(item => {
                if (!selectedItems.includes(item.nama_barang) || currentSelection === item.nama_barang) {
                    select.innerHTML += `
                        <option value="${item.nama_barang}" 
                                data-kode="${item.kode_barang}" 
                                data-stok="${item.stok}">
                            ${item.nama_barang}
                        </option>`;
                }
            });

            select.value = currentSelection;

            // Update stock for current selection if it exists
            if (currentSelection) {
                const row = select.closest('tr');
                const selectedOption = select.querySelector(`option[value="${currentSelection}"]`);
                if (selectedOption) {
                    const stokBarang = selectedOption.getAttribute('data-stok') || 0;
                    const kodeBarang = selectedOption.getAttribute('data-kode');
                    
                    row.querySelector('input[name="stok[]"]').value = stokBarang;
                    row.querySelector('input[name="kode_barang[]"]').value = kodeBarang;
                    
                    const quantityInput = row.querySelector('input[name="quantity[]"]');
                    if (quantityInput) {
                        quantityInput.max = stokBarang;
                        // Reset quantity if it exceeds new max stock
                        if (parseInt(quantityInput.value) > parseInt(stokBarang)) {
                            quantityInput.value = '';
                        }
                    }
                } else {
                    // If the item doesn't exist in new warehouse, reset the row
                    row.querySelector('input[name="stok[]"]').value = '0';
                    row.querySelector('input[name="kode_barang[]"]').value = '';
                    row.querySelector('input[name="quantity[]"]').value = '';
                    select.value = ''; // Reset selection
                }
            }
        });
    }

    // Update dropdowns when warehouse changes
    gudangSelect.addEventListener('change', function() {
        updateDropdownOptions();
    });

    addRowBtn.addEventListener('click', function () {
        const currentGudang = gudangSelect.value;
        const currentStockData = stokData[currentGudang] || [];
        
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td>
                <select name="nama_barang[]" class="form-control">
                    <option value="">-- Pilih Nama Barang --</option>
                    ${currentStockData.map(item => `
                        <option value="${item.nama_barang}" 
                                data-kode="${item.kode_barang}" 
                                data-stok="${item.stok}">
                            ${item.nama_barang}
                        </option>
                    `).join('')}
                </select>
            </td>
            <td>
                <input type="text" class="form-control" name="kode_barang[]" readonly>
            </td>
            <td>
                <input type="text" class="form-control" name="stok[]" readonly>
            </td>
            <td><input type="number" class="form-control" name="quantity[]" min="1"></td>
            <td><input type="text" class="form-control" name="keterangan[]"></td>
            <td>
                <button type="button" class="btn btn-outline-danger btn-sm delete-row-btn">
                    <span class="bi bi-x-circle" style="font-size: 16px"></span>
                </button>
            </td>`;

        distribusiDetail.appendChild(newRow);

        newRow.querySelector('.delete-row-btn').addEventListener('click', function () {
            newRow.remove();
            updateDropdownOptions();
        });
    });

    distribusiDetail.addEventListener('change', function (event) {
        if (event.target && event.target.name === 'nama_barang[]') {
            const selectedOption = event.target.selectedOptions[0];
            if (!selectedOption) return;

            const row = event.target.closest('tr');
            const kodeBarang = selectedOption.getAttribute('data-kode');
            const stokBarang = selectedOption.getAttribute('data-stok') || 0;

            row.querySelector('input[name="stok[]"]').value = stokBarang;
            row.querySelector('input[name="kode_barang[]"]').value = kodeBarang;

            const quantityInput = row.querySelector('input[name="quantity[]"]');
            if (quantityInput) {
                quantityInput.max = stokBarang;
            }

            updateDropdownOptions();
        }
    });
});
    </script>






    public function edit($kode)
{
    $distribusiHeader = DistribusiHeader::with('distribusiDetail')->where('kode', $kode)->firstOrFail();

    $barang = Barang::all();
    
    $stockTables = [
        'gudang' => 'xtb_stok',
        'gudang1' => 'xtb_stok1',
        'gudang2' => 'xtb_stok2',
        'gudang3' => 'xtb_stok3'
    ];

    $gudangAsalTable = $stockTables[$distribusiHeader->gudang_asal] ?? null;
    $gudangTujuanTable = $stockTables[$distribusiHeader->gudang_tujuan] ?? null;

    $gudangAsal = $gudangAsalTable ? DB::table($gudangAsalTable)->get() : [];
    $gudangTujuan = $gudangTujuanTable ? DB::table($gudangTujuanTable)->get() : [];

    return view('distribusi.edit', compact('distribusiHeader', 'barang', 'gudangAsal', 'gudangTujuan'));
}

public function update(Request $request, $kode)
{
    try {
        $request->validate([
            'tanggal' => 'required|date',
            'gudang_asal' => 'required|string',
            'gudang_tujuan' => 'required|string',
            'keterangan_header' => 'required|string|max:255',
            'quantity' => 'required|array',
            'quantity.*' => 'required|integer|min:1',
            'kode_barang' => 'required|array',
            'kode_barang.*' => 'required|string',
        ]);

        DB::beginTransaction();

        $distribusiHeader = DistribusiHeader::where('kode', $kode)->firstOrFail();
        $oldDetails = DistribusiDetail::where('kode', $kode)->get();

        $stockTables = [
            'gudang' => 'xtb_stok',
            'gudang1' => 'xtb_stok1',
            'gudang2' => 'xtb_stok2',
            'gudang3' => 'xtb_stok3'
        ];

        $oldStockTableAsal = $stockTables[$distribusiHeader->gudang_asal] ?? null;
        $oldStockTableTujuan = $stockTables[$distribusiHeader->gudang_tujuan] ?? null;

        // Kembalikan stok sebelum update
        if ($oldStockTableAsal && $oldStockTableTujuan) {
            foreach ($oldDetails as $detail) {
                DB::table($oldStockTableAsal)->where('kode_barang', $detail->kode_barang)->increment('stok', $detail->quantity);
                DB::table($oldStockTableTujuan)->where('kode_barang', $detail->kode_barang)->decrement('stok', $detail->quantity);
            }
        }

        // Update header distribusi
        $distribusiHeader->update([
            'tanggal' => $request->tanggal,
            'gudang_asal' => $request->gudang_asal,
            'gudang_tujuan' => $request->gudang_tujuan,
            'keterangan_header' => $request->keterangan_header,
        ]);

        // Hapus detail lama
        DistribusiDetail::where('kode', $kode)->delete();

        // Gunakan tabel stok baru berdasarkan gudang asal & tujuan
        $newStockTableAsal = $stockTables[$request->gudang_asal] ?? null;
        $newStockTableTujuan = $stockTables[$request->gudang_tujuan] ?? null;

        if (!$newStockTableAsal || !$newStockTableTujuan) {
            throw new \Exception("Gudang tidak valid.");
        }

        // Simpan detail distribusi baru dan perbarui stok
        foreach ($request->kode_barang as $key => $kode_barang) {
            $quantity = $request->quantity[$key];

            $barangStok = DB::table($newStockTableAsal)->where('kode_barang', $kode_barang)->first();
            if (!$barangStok || $barangStok->stok < $quantity) {
                throw new \Exception("Stok tidak mencukupi untuk barang {$kode_barang} di {$request->gudang_asal}");
            }

            // Kurangi stok di gudang asal
            DB::table($newStockTableAsal)
                ->where('kode_barang', $kode_barang)
                ->update([
                    'stok' => $barangStok->stok - $quantity,
                ]);

            // Tambahkan stok di gudang tujuan
            $barangTujuan = DB::table($newStockTableTujuan)->where('kode_barang', $kode_barang)->first();
            if ($barangTujuan) {
                DB::table($newStockTableTujuan)
                    ->where('kode_barang', $kode_barang)
                    ->update([
                        'stok' => $barangTujuan->stok + $quantity,
                    ]);
            } else {
                DB::table($newStockTableTujuan)->insert([
                    'kode_barang' => $kode_barang,
                    'nama_barang' => DB::table('xtb_barang')->where('kode_barang', $kode_barang)->value('nama_barang'),
                    'stok' => $quantity,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Simpan detail distribusi baru
            DistribusiDetail::create([
                'kode' => $kode,
                'kode_barang' => $kode_barang,
                'nama_barang' => DB::table('xtb_barang')->where('kode_barang', $kode_barang)->value('nama_barang'),
                'quantity' => $quantity,
                'keterangan' => $request->keterangan[$key] ?? null,
            ]);
        }

        DB::commit();

        return redirect()->route('distribusi.index')
            ->with('success', 'Data distribusi berhasil diperbarui dan stok diperbarui dengan benar.');
    } catch (\Exception $e) {
        DB::rollBack();

        return redirect()->back()
            ->withInput()
            ->with('error', 'Gagal memperbarui data distribusi: ' . $e->getMessage());
    }
}


public function edit($kode)
{
    // Ambil data header distribusi berdasarkan kode dan relasi detailnya
    $distribusiHeader = DistribusiHeader::with('distribusiDetail')->where('kode', $kode)->first();

    // Jika data tidak ditemukan, redirect ke index dengan pesan error
    if (!$distribusiHeader) {
        return redirect()->route('distribusi.index')->with('error', 'Data tidak ditemukan.');
    }

    // Kirim data ke view edit.blade.php
    return view('distribusi.edit', compact('distribusiHeader'));

    // Warehouse List
    $gudangList = [
        'gudang' => 'Gudang Utama',
        'gudang1' => 'Gudang 1',
        'gudang2' => 'Gudang 2',
        'gudang3' => 'Gudang 3'
    ];

    // Get all items from the master table
    $barang = DB::table('xtb_barang')->get();

    // Prepare stock data for each warehouse
    $gudangItems = [
        'gudang1' => DB::table('xtb_stok1')->where('stok', '>', 0)->get(),
        'gudang2' => DB::table('xtb_stok2')->where('stok', '>', 0)->get(),
        'gudang3' => DB::table('xtb_stok3')->where('stok', '>', 0)->get(),
        'gudang'  => DB::table('xtb_stok')->where('stok', '>', 0)->get(),
    ];

    return view('distribusi.edit', compact(
        'distribusi',
        'gudangList',
        'barang',
        'gudangItems'
    ));
}


public function update(Request $request, $kode)
{
    try {
        $request->validate([
            'tanggal' => 'required|date',
            'gudang_asal' => 'required|string',
            'gudang_tujuan' => 'required|string',
            'keterangan_header' => 'required|string|max:255',
            'quantity' => 'required|array',
            'quantity.*' => 'required|integer|min:1',
            'kode_barang' => 'required|array',
            'kode_barang.*' => 'required|string',
        ]);

        DB::beginTransaction();

        // Find the distribution header
        $distribusiHeader = DistribusiHeader::with('distribusiDetail')->where('kode', $kode)->first();

        if (!$distribusiHeader) {
            throw new \Exception("Distribusi tidak ditemukan.");
        }

        // Restore old stock
        foreach ($distribusiHeader->distribusiDetail as $detail) {
            DB::table("xtb_stok{$distribusiHeader->gudang_asal}")
                ->where('kode_barang', $detail->kode_barang)
                ->increment('stok', $detail->quantity);

            DB::table("xtb_stok{$distribusiHeader->gudang_tujuan}")
                ->where('kode_barang', $detail->kode_barang)
                ->decrement('stok', $detail->quantity);
        }

        // Update header
        $distribusiHeader->update([
            'tanggal' => $request->tanggal,
            'gudang_asal' => $request->gudang_asal,
            'gudang_tujuan' => $request->gudang_tujuan,
            'keterangan_header' => $request->keterangan_header,
        ]);

        // Delete old details
        DistribusiDetail::where('kode', $kode)->delete();

        // Insert new details
        foreach ($request->kode_barang as $key => $kode_barang) {
            $quantity = $request->quantity[$key];

            // Update stock for the source warehouse
            DB::table("xtb_stok{$request->gudang_asal}")
                ->where('kode_barang', $kode_barang)
                ->decrement('stok', $quantity);

            // Update stock for the destination warehouse
            DB::table("xtb_stok{$request->gudang_tujuan}")
                ->where('kode_barang', $kode_barang)
                ->increment('stok', $quantity);

            // Create new detail record
            DistribusiDetail::create([
                'kode' => $kode,
                'kode_barang' => $kode_barang,
                'nama_barang' => DB::table('xtb_barang')->where('kode_barang', $kode_barang)->value('nama_barang'),
                'quantity' => $quantity,
                'keterangan_detail' => $request->keterangan[$key] ?? null,
            ]);
        }

        DB::commit();

        return redirect()->route('distribusi.index')
            ->with('success', 'Data distribusi berhasil diperbarui.');
    } catch (\Exception $e) {
        DB::rollBack();

        return redirect()->back()
            ->withInput()
            ->with('error', 'Gagal memperbarui data distribusi: ' . $e->getMessage());
    }
}



public function edit($kode)
{
    // Get list of warehouses
    $gudangList = [
        'gudang' => 'Gudang Utama',
        'gudang1' => 'Gudang 1',
        'gudang2' => 'Gudang 2',
        'gudang3' => 'Gudang 3'
    ];

    // Get distribution header and details using kode
    $distribusi = DistribusiHeader::with('details')->where('kode', $kode)->firstOrFail();

    // Get all items from master table
    $barang = DB::table('xtb_barang')->get();

    // Prepare stock data for each warehouse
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

    return view('distribusi.edit', compact(
        'distribusi',
        'gudangList',
        'barang',
        'gudang1Items',
        'gudang2Items',
        'gudang3Items',
        'gudangItems',
        'stokGudang1',
        'stokGudang2',
        'stokGudang3',
        'stokGudang'
    ));
}

public function update(Request $request, $kode)
{
    try {
        $request->validate([
            'tanggal' => 'required|date',
            'gudang_asal' => 'required|string',
            'gudang_tujuan' => 'required|string',
            'keterangan_header' => 'required|string|max:255',
            'quantity' => 'required|array',
            'quantity.*' => 'required|integer|min:1',
            'kode_barang' => 'required|array',
            'kode_barang.*' => 'required|string',
        ]);

        DB::beginTransaction();

        // Get current distribution using kode
        $distribusiHeader = DistribusiHeader::with('details')->where('kode', $kode)->firstOrFail();
        $oldDetails = $distribusiHeader->details;

        // Restore old quantities to source warehouse
        foreach ($oldDetails as $detail) {
            $stockTable = 'xtb_stok' . substr($distribusiHeader->gudang_asal, -1);
            if ($distribusiHeader->gudang_asal === 'gudang') {
                $stockTable = 'xtb_stok';
            }

            // Add back to source
            DB::table($stockTable)
                ->where('kode_barang', $detail->kode_barang)
                ->increment('stok', $detail->quantity);

            // Remove from destination
            $destStockTable = 'xtb_stok' . substr($distribusiHeader->gudang_tujuan, -1);
            if ($distribusiHeader->gudang_tujuan === 'gudang') {
                $destStockTable = 'xtb_stok';
            }

            DB::table($destStockTable)
                ->where('kode_barang', $detail->kode_barang)
                ->decrement('stok', $detail->quantity);
        }

        // Update header
        $distribusiHeader->update([
            'tanggal' => $request->tanggal,
            'gudang_asal' => $request->gudang_asal,
            'gudang_tujuan' => $request->gudang_tujuan,
            'keterangan_header' => $request->keterangan_header,
        ]);

        // Delete old details
        DistribusiDetail::where('kode', $kode)->delete();

        // Process new details
        foreach ($request->kode_barang as $key => $kode_barang) {
            $quantity = $request->quantity[$key];

            // Mapping stock tables based on source warehouse
            $stockTables = [
                'gudang' => 'xtb_stok',
                'gudang1' => 'xtb_stok1',
                'gudang2' => 'xtb_stok2',
                'gudang3' => 'xtb_stok3'
            ];

            // Check stock availability
            $stockTable = $stockTables[$request->gudang_asal] ?? 'xtb_stok';
            $barangStok = DB::table($stockTable)->where('kode_barang', $kode_barang)->first();
            
            if (!$barangStok || $barangStok->stok < $quantity) {
                throw new \Exception("Stok tidak mencukupi untuk barang {$kode_barang}");
            }

            // Update source warehouse stock
            DB::table($stockTable)
                ->where('kode_barang', $kode_barang)
                ->decrement('stok', $quantity);

            // Update destination warehouse stock
            $stockTableTujuan = $stockTables[$request->gudang_tujuan] ?? 'xtb_stok';
            $barangTujuan = DB::table($stockTableTujuan)->where('kode_barang', $kode_barang)->first();

            if ($barangTujuan) {
                DB::table($stockTableTujuan)
                    ->where('kode_barang', $kode_barang)
                    ->increment('stok', $quantity);
            } else {
                DB::table($stockTableTujuan)->insert([
                    'kode_barang' => $kode_barang,
                    'nama_barang' => DB::table('xtb_barang')->where('kode_barang', $kode_barang)->value('nama_barang'),
                    'stok' => $quantity,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Create new detail record
            DistribusiDetail::create([
                'kode' => $kode,
                'kode_barang' => $kode_barang,
                'nama_barang' => DB::table('xtb_barang')->where('kode_barang', $kode_barang)->value('nama_barang'),
                'quantity' => $quantity,
                'keterangan' => $request->keterangan[$key] ?? null,
            ]);
        }

        DB::commit();

        return redirect()->route('distribusi.index')
            ->with('success', 'Data distribusi berhasil diperbarui.');
    } catch (\Exception $e) {
        DB::rollBack();

        return redirect()->back()
            ->withInput()
            ->with('error', 'Gagal memperbarui data distribusi: ' . $e->getMessage());
    }
}



