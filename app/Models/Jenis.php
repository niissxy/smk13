<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jenis extends Model
{

    use HasFactory;

    protected $fillable = [
        'id_jenis',
        'jenis_barang',
        'created_id',
        'updated_id'
    ];

    public $timestamp = false;

    protected $table = 'xtb_jenis_barang';
}
