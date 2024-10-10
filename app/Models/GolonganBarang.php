<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GolonganBarang extends Model
{

    use HasFactory;

    protected $fillable = [
        'id_golongan',
        'nama_golongan',
        'deskripsi'
    ];

    public $timestamp = false;

    protected $table = 'xtb_golongan_barang';
}
