<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSessionsTable extends Migration
{
    public function up()
    {
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary(); // Primary key untuk ID sesi
            $table->string('user_id')->nullable(); // Kolom untuk ID pengguna terkait (opsional)
            $table->text('payload'); // Kolom untuk menyimpan data sesi
            $table->integer('last_activity'); // Kolom untuk menyimpan timestamp aktivitas terakhir
            $table->string('ip_address', 45)->nullable(); // Kolom untuk menyimpan alamat IP (panjang disesuaikan)
            $table->text('user_agent')->nullable(); // Kolom untuk menyimpan informasi user agent
        });
    }

    public function down()
    {
        Schema::dropIfExists('sessions');
    }
}
