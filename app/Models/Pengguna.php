<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    use HasFactory;

    protected $table = 'xtb_userx';

    protected $fillable = [
        'user_id',
        'nm_user',
        'level',
        'password'
    ];

    public $timestamp = false;
}
