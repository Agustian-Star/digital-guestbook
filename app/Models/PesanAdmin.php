<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PesanAdmin extends Model
{
    use HasFactory;

    protected $table = 'pesan_admin';

    protected $fillable = [
        'nama_tamu',
        'pesan',
        'tanggal',
        'jam',
        'is_read',
    ];

    public $timestamps = true;
}
