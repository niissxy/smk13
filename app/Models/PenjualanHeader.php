<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenjualanHeader extends Model
{
    protected $fillable = ['kode', 'tanggal', 'gudang_asal', 'customer_name', 'keterangan_header'];

    public function details()
    {
        return $this->hasMany(PenjualanDetail::class);
    }

     // Definisikan relasi one-to-many dengan PenjualanDetail
    public function penjualanDetail()
    {
        return $this->hasMany(PenjualanDetail::class, 'kode', 'kode');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_name', 'customer_name');
    }

    public $timestamps = false;
    protected $table = 'penjualan_header';
    protected $primaryKey = 'kode'; // Ganti dengan nama kolom primary key
    public $incrementing = false; // Jika primary key bukan angka auto increment
    protected $keyType = 'string'; // Jika primary key berupa string
}

