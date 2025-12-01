<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePesanAdminTable extends Migration
{
    public function up()
    {
        Schema::create('pesan_admin', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tamu')->nullable();
            $table->text('pesan');
            $table->date('tanggal')->nullable(); // Kolom untuk tanggal
            $table->time('jam')->nullable(); // Kolom untuk jam
            $table->boolean('is_read')->default(false); // Penanda baca
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pesan_admin');
    }
}
