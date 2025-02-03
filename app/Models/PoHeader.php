<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Models\PoDetail;
use App\Models\Suplier;

class PoHeader extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_po',
        'tgl_po',
        'tgl_kirim',
        'suplier',
        'nominal',
        'tipe_po',
        'top',
        'tipe_top',
        'pic_terima',
        'ongkir',
    ];

    public function poDetail()
    {
        return $this->hasMany(PoDetail::class, 'kode_po', 'kode_po');
    }

    public function suplier()
    {
        return $this->belongsTo(Suplier::class, 'suplier', 'kode_suplier');  // Asumsi relasi ini benar
    }

    public $timestamps = false;

    protected $table = 'po_header';
    protected $primaryKey = 'kode_po'; // Nama kolom primary key
    public $incrementing = false; // Jika primary key bukan angka auto increment
    protected $keyType = 'string'; // Jika primary key berupa string

    /**
     * Fungsi untuk menyimpan PO header dan detail.
     *
     * @param \Illuminate\Http\Request $request
     * @return \App\Models\PoHeader
     */
    public static function createPoHeaderWithDetails($request)
    {
        DB::beginTransaction();

        try {
            // Menentukan kode PO otomatis
            $lastPo = PoHeader::orderBy('id', 'desc')->first(); // Mengambil PO terakhir berdasarkan id
            $lastPoId = $lastPo ? $lastPo->id : 0; // Jika tidak ada PO sebelumnya, set id ke 0
            $kodePo = 'PO' . str_pad($lastPoId + 1, 3, '0', STR_PAD_LEFT); // Generate kode PO baru

            // Menyimpan Header PO
            $poHeader = PoHeader::create([
                'kode_po' => $kodePo,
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

            // Menentukan tabel stok berdasarkan suplier yang dipilih
            $suplierTable = [
                'suplier1' => 'xtb_suplier1',
                'suplier2' => 'xtb_suplier2',
                'suplier3' => 'xtb_suplier3',
            ][$request->suplier];

            // Proses Detail PO
            foreach ($request->nama_barang as $key => $namaBarang) {
                $barang = DB::table($suplierTable)
                    ->where('nama_barang', $namaBarang)
                    ->first();

                if (!$barang) {
                    throw new \Exception("Barang tidak ditemukan untuk nama barang {$namaBarang}");
                }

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
            return $poHeader; // Return PO Header yang baru disimpan
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e; // Lempar exception kembali untuk ditangani di controller
        }
    }
}
