<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerimaanBarang extends Model
{
    use HasFactory;

    protected $table = 'pb_header';
    protected $primaryKey = 'kode_penerimaan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'tgl_penerimaan',
        'kode_penerimaan',
        'suplier',
        'kode_po',
        'no_faktur',
        'tgl_faktur',
        'pic_penerima',
        'nominal',
        'tipe_penerimaan',
        'tipe_pembayaran'
    ];
    public $timestamps = false;
}
