<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{

    use HasFactory;

    protected $fillable = [
        'customer_id',
        'customer_name',
        'email',
        'nomor_telepon',
        'alamat',
        'diskon',
        'created_at',
        'updated_at'
    ];

    public $timestamps = false;


    protected $table = 'xtb_customer';

    protected $primaryKey = 'customer_id'; // Ganti dengan nama kolom primary key
    public $incrementing = false; // Jika primary key bukan angka auto increment
    protected $keyType = 'string'; // Jika primary key berupa string
}
