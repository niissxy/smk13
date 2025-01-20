<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateXtbGudang3Table extends Migration
{
    public function up()
    {
        Schema::create('xtb_gudang3', function (Blueprint $table) {
            $table->id();
            $table->string('kode_gudang')->unique(); // Kolom kode_gudang yang unik
            $table->string('nama_gudang');
            $table->string('alamat');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('xtb_gudang3');
    }
}

