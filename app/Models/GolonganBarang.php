<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GolonganBarang extends Model
{

    use HasFactory;

    protected $primaryKey = 'id_golongan';

    protected $fillable = [
        'id_golongan',
        'nama_golongan',
        'created_id',
        'updated_id'
    ];

    public $timestamp = false;

    protected $table = 'xtb_golongan';
}
