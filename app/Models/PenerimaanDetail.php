<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerimaanDetail extends Model
{
    use HasFactory;

    protected $table = 'pb_detail';
    protected $primaryKey = 'kode_penerimaan';
    public $incrementing = false;
    protected $keyType = 'string';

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
        'subtotal'
    ];

    public $timestamps = false;
}
