<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenanggungJawabCibalagung extends Model
{
    use HasFactory;

    protected $table = 'penanggung_jawab_cibalagung'; // Nama tabel di database
    protected $fillable = [
        'nama',
        'alamat',
        'no_hp',
        'instansi',
        'gender',
        'tujuan',
        'rincian',
        'tanggal',
        'jam',
        'bertemu',
        'photo',
    ]; // Kolom yang dapat diisi massal
}
