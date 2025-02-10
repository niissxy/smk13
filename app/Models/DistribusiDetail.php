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

    public $timestamps = false; // If your table does not have created_at and updated_at columns

    public function distribusiHeader()
    {
        return $this->belongsTo(DistribusiHeader::class, 'kode', 'kode');
    }
}
