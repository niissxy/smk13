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
        return $this->belongsTo(PenjualanHeader::class);
    }

    protected $table = 'penjualan_detail';

    public $timestamps = false;
}


