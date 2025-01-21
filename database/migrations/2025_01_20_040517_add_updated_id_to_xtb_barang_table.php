<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('xtb_barang', function (Blueprint $table) {
            $table->unsignedBigInteger('updated_id')->nullable()->after('user_id');
            $table->foreign('updated_id')->references('id')->on('users');
        });
    }

    public function down()
    {
        Schema::table('xtb_barang', function (Blueprint $table) {
            $table->dropForeign(['updated_id']);
            $table->dropColumn('updated_id');
        });
    }

};
