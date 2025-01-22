<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistribusiHeader extends Model
{
    use HasFactory;

    protected $table = 'distribusi_header';

    protected $fillable = [
        'kode',
        'tanggal',
        'gudang_tujuan',
        'keterangan_header',
    ];
    
    

    public $timestamps = false;
}

