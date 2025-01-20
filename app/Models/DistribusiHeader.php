<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistribusiHeader extends Model
{
    use HasFactory;

    protected $table = 'distribusi_header';

    protected $fillable = [
        'kode_barang',
        'tanggal',
        'gudang_asal',
        'gudang_tujuan',
        'keterangan'
    ];

    public $timestamps = false;
}

