<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerimaanDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_penerimaan', 'kode_barang', 'nama_barang', 'satuan', 'exp_date', 'qty_po', 'belum_terima', 'jumlah_terima', 'harga_beli', 'diskon', 'diskon_rp', 'subtotal',
    ];

    protected $table = "pb_detail";
    // Define the relationship back to penerimaan
    public function penerimaanBarang()
    {
        return $this->belongsTo(PenerimaanBarang::class, 'kode_penerimaan', 'kode_penerimaan');
    }

    
}
