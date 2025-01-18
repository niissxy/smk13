<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suplier extends Model
{
    use HasFactory;

    protected $table = 'xtb_suplier';

    protected $fillable = [
        'id_suplier',
        'nama_suplier',
        'alamat_suplier',
        'telepon_suplier',
        'top',
        'diskon_suplier',
        'created_id'
    ];

    public $timestamps = false;
}
