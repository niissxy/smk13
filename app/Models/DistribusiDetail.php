<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistribusiDetail extends Model
{
    use HasFactory;

    protected $table = 'distribusi_detail';

    protected $fillable = [
        'kode',
        'kode_barang',
        'nama_barang',
        'quantity',
        'keterangan_detail',
    ];
    
    public function distribusiHeader()
    {
        return $this->belongsTo(DistribusiHeader::class, 'kode');
    }

    public $timestamps = false;
}

