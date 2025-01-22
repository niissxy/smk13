<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerimaanDetail extends Model
{
    use HasFactory;

    protected $table = 'pb_detail';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'satuan',
        'exp_date',
        'kode_penerimaan',
        'jumlah_po',
        'belum_terima',
        'jumlah_terima',
        'harga_beli',
        'diskon',
        'diskon_rp',
        'subtotal',
        'created_id'
    ];

    public $timestamps = false;
}
