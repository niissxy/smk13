<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// PenjualanDetail Model
class PenjualanDetail extends Model
{
    protected $fillable = [
        'kode',
        'kode_barang',
        'nama_barang',
        'stok',
        'quantity',
        'harga',
        'keterangan_detail'
    ];

    public function penjualanHeader()
    {
        return $this->belongsTo(PenjualanHeader::class, 'kode', 'kode'); 
    }


    protected $table = 'penjualan_detail';

    public $timestamps = false;

    protected $primaryKey = 'kode'; // Jika bukan 'id', pastikan ini benar
    public $incrementing = true; // Pastikan auto-increment aktif
    protected $keyType = 'int'; // Jika `kode` adalah integer
}


