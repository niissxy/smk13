<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerimaanBarang extends Model
{
    use HasFactory;

    protected $fillable = [
        'tgl_penerimaan', 'kode_penerimaan', 'suplier', 'kode_po', 'no_faktur', 'tgl_faktur', 'pic_penerima', 'nominal', 'tipe_penerimaan', 'tipe_pembayaran',
    ];

    protected $table = "pb_header";
    protected $primaryKey = 'kode_penerimaan'; // Tentukan kunci utama
    public $incrementing = false; // Jika kunci utama bukan auto-increment
    protected $keyType = 'string'; // Jika tipe datanya string
    // Define the relationship with the details (assuming PenerimaanDetail is a related model)
    public function details()
    {
        return $this->hasMany(PenerimaanDetail::class);
    }
}
