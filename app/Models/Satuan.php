<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Satuan extends Model
{
    use HasFactory;

    protected $table = 'xtb_satuan';

    protected $fillable = [
        'id_satuan',
        'satuan',
        'deskripsi'
    ];

    public $timestamps = false;
    use HasFactory;
}