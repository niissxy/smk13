<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistribusiHeader extends Model
{
    use HasFactory;

    protected $table = 'distribusi_header';

    protected $primaryKey = 'kode'; // Define the primary key
    public $incrementing = false; // If the primary key is not auto-incremented
    protected $keyType = 'string'; // If the primary key is a string

    protected $fillable = [
        'kode',
        'tanggal',
        'gudang_asal',
        'gudang_tujuan',
        'keterangan_header',
    ];

    public $timestamps = false; // If your table does not have created_at and updated_at columns
    
    
    public function distribusiDetail()
    {
        return $this->hasMany(DistribusiDetail::class, 'kode', 'kode');
    }
}

