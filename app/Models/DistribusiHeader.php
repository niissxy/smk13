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
    
    public function distribusiDetails()
    {
        return $this->hasMany(DistribusiDetail::class, 'distribusi_id');
    }
    
    protected $primaryKey = 'kode'; // Ganti dengan nama kolom primary key
    public $incrementing = false; // Jika primary key bukan angka auto increment
    protected $keyType = 'string'; // Jika primary key berupa string

    public $timestamps = false;
}
