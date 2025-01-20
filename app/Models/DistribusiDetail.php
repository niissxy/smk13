<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistribusiDetail extends Model
{
    use HasFactory;

    protected $table = 'distribusi_detail';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'satuan',
        'quantity',
        'keterangan'
    ];

    public $timestamps = false;
}
