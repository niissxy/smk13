<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenjualanHeader extends Model
{
    protected $fillable = ['kode', 'tanggal', 'gudang_asal', 'customer_name', 'harga_jual', 'keterangan_header', 'diskon_persen', 'diskon', 'subtotal', 'total'];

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
    protected $primaryKey = 'kode'; // Jika bukan 'id', pastikan ini benar
    public $incrementing = true; // Pastikan auto-increment aktif
    protected $keyType = 'int'; // Jika `kode` adalah integer
}

