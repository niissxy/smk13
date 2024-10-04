<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('xtb_barang', function (Blueprint $table) {
            $table->string("kode_barang")->unique();
            $table->string('nama_barang');
            $table->string('satuan');
            $table->string('stok');
            $table->string('harga_jual');
            $table->string('id_jenis');
            $table->string('user_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('xtb_barang');
    }
};
