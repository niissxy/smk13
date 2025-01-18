<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualan_header';

    protected $fillable = [
        'kode',
        'tanggal',
        'gudang_asal',
        'customer',
        'keterangan'
    ];

    public $timestamp = false;
}
