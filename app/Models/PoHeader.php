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

    public function poDetails()
    {
        return $this->hasMany(PoDetail::class, 'kode_po', 'kode_po');
    }


    public $timestamp = false;

    protected $table = 'po_header';
}
