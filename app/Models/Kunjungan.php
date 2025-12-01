<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Kunjungan extends Model
{
    // Nama tabel yang digunakan oleh model ini
    protected $table = 'kunjungans';

    // Atribut yang dapat diisi secara massal
    protected $fillable = [
        'nama',
        'alamat',
        'no_hp',
        'instansi',
        'gender',
        'tujuan',
        'rincian',
        'tanggal',
        'lokasi',
        'jam',
        'bertemu',
        'photo',
    ];

    // Tanggal dan waktu yang perlu di-cast
    protected $casts = [
        'tanggal' => 'date',
        'jam' => 'datetime:H:i',
    ];

    // Accessor untuk format tanggal tanpa waktu
    public function getTanggalAttribute($value)
    {
        return Carbon::parse($value)->format('d-m-Y');
    }

    // Accessor untuk format jam hanya menampilkan jam dan menit
    public function getJamAttribute($value)
    {
        return Carbon::parse($value)->format('H:i');
    }

    // Menentukan format penyimpanan foto
    public function getPhotoUrlAttribute()
    {
        return asset('storage/' . $this->photo);
    }
}
