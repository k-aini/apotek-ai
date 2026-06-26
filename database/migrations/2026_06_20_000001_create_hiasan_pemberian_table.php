<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHiasanPemberianTable extends Migration
{
    public function up()
    {
        Schema::create('hiasan_pemberian', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('no_transaksi', 50);
            $table->string('kd_pasien', 20);
            $table->string('nama_pasien', 150);
            $table->string('kd_kamar', 30)->nullable();
            $table->string('nama_kamar', 100)->nullable();
            $table->string('penjamin', 60)->nullable();
            $table->unsignedBigInteger('barang_id');
            $table->string('barang_kode', 50)->nullable();
            $table->string('barang_nama', 200);
            $table->datetime('tgl_pemberian');
            $table->unsignedBigInteger('user_id');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hiasan_pemberian');
    }
}
