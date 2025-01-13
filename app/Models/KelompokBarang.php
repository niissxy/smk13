<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelompokBarang extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_kelompok',
        'id_golongan',
        'nama_kelompok',
        'deskripsi',
        'created_id'
    ];

    public $timestamp = false;

    protected $table = 'kelompok_barang';
}
