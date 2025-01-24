<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoDetail extends Model
{

    use HasFactory;

    protected $fillable = [
        'kode_pr', 
        'kode_po',
        'kode_barang', 
        'nama_barang', 
        'satuan', 
        'qty_po', 
        'harga_beli', 
        'diskon', 
        'diskon_rp', 
        'subtotal'
    ];


    public $timestamps = false;

    protected $table = 'po_detail';

    public function poHeader()
    {
        return $this->belongsTo(PoHeader::class, 'kode_po', 'kode_po');
    }
}
