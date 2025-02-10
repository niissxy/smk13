<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerimaanBarang extends Model
{
    use HasFactory;

    protected $table = 'pb_header';

    protected $fillable = [
        'tgl_penerimaan', 'kode_penerimaan', 'suplier', 'kode_po', 'no_faktur', 'tgl_faktur', 'pic_penerima', 'nominal', 'tipe_penerimaan', 'tipe_pembayaran','gudang', 'ongkir'
    ];

    public function penerimaanDetail()
    {
        return $this->hasMany(PenerimaanDetail::class, 'kode_penerimaan', 'kode_penerimaan');
    }

    protected $primaryKey = 'kode_penerimaan'; // Ganti dengan nama kolom primary key
    public $incrementing = false; // Jika primary key bukan angka auto increment
    protected $keyType = 'string';
}
