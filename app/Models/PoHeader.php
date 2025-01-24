<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoHeader extends Model
{

    use HasFactory;

    protected $fillable = [
        'kode_po',
        'tgl_po',
        'tgl_kirim',
        'suplier',
        'nominal',
        'tipe_po',
        'top',
        'tipe_top',
        'pic_terima',
        'ongkir',
    ];

    public function poDetail()
    {
        return $this->hasMany(PoDetail::class, 'kode_po', 'kode_po');
    }

    public function suplier()
    {
        return $this->belongsTo(Suplier::class, 'id_suplier', 'kode_po');
    }

    public $timestamps = false;

    protected $table = 'po_header';
    protected $primaryKey = 'kode_po'; // Ganti dengan nama kolom primary key
    public $incrementing = false; // Jika primary key bukan angka auto increment
    protected $keyType = 'string'; // Jika primary key berupa string
}
