<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerimaanHeader extends Model
{
    use HasFactory;

     protected $table = 'pb_header';

    protected $fillable = [
        'tgl_penerimaan',
        'kode_penerimaan',
        'suplier',
        'kode_po',
        'no_faktur',
        'tgl_faktur',
        'user',
        'nominal',
        'tipe_penerimaan',
        'tipe_pembayaran',
        'created_id'
    ];

    public $timestamps = false;

    public function penerimaanDetail()
    {

    }
}
