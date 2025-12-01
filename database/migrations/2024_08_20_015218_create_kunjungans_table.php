<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKunjungansTable extends Migration
{
    public function up()
    {
        Schema::create('kunjungans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('alamat');
            $table->string('no_hp');
            $table->string('instansi');
            $table->string('gender');
            $table->string('tujuan');
            $table->text('rincian');
            $table->date('tanggal');
            $table->string('lokasi'); // Tambahkan ini di migration
            $table->time('jam');
            $table->string('bertemu');
            $table->text('photo')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kunjungans');
    }
}
