<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'xtb_barang';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'satuan',
        'stok',
        'harga_jual',
        'id_jenis',
        'user_id'
    ];

    public $timestamps = false;
}
