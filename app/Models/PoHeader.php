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
        return $this->belongsTo(Suplier::class, 'suplier', 'id_suplier');  // Asumsi relasi ini benar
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
    
            // Menyimpan Header PO
            $poHeader = PoHeader::create([
                'kode_po' => $kodePo,
                'tgl_po' => $request->tgl_po,
                'tgl_kirim' => $request->tgl_kirim ?? null,
                'suplier' => $request->suplier,
                'nominal' => $request->total,
                'ongkir' => $request->ongkir ?? 0,
                'tipe_po' => $request->tipe_po,
                'top' => $request->top,
                'tipe_top' => $request->tipe_top,
                'pic_terima' => $request->pic_terima,
            ]);
    
            // Proses Detail PO
            $poDetails = [];
            foreach ($request->nama_barang as $key => $namaBarang) {
                // Cari barang di database
                $barang = DB::table('xtb_barang')
                    ->where('nama_barang', $namaBarang)
                    ->first();
    
                if (!$barang) {
                    throw new \Exception("Barang tidak ditemukan: {$namaBarang}");
                }
    
                // Validasi data sebelum penyimpanan
                $qty = $request->qty_po[$key] ?? 0;
                $hargaBeli = $request->harga_beli[$key] ?? 0;
                $diskon = $request->diskon[$key] ?? 0;
                $diskonRp = $request->diskon_rp[$key] ?? 0;
                $subtotal = $request->subtotal[$key] ?? 0;
    
                if ($qty <= 0 || $hargaBeli < 0) {
                    throw new \Exception("Qty atau harga beli tidak valid untuk barang: {$namaBarang}");
                }
    
                $poDetail = PoDetail::create([
                    'kode_po' => $poHeader->kode_po,
                    'kode_barang' => $barang->kode_barang,
                    'nama_barang' => $namaBarang,
                    'satuan' => $barang->satuan,
                    'qty_po' => $qty,
                    'diskon' => $diskon,
                    'diskon_rp' => $diskonRp,
                    'harga_beli' => $hargaBeli,
                    'subtotal' => $subtotal,
                ]);
    
                $poDetails[] = $poDetail;
            }
    
            DB::commit();
            return $poHeader; 
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e; 
        }
    }
}
