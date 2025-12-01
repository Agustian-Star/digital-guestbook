<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    public function show($lokasi)
    {
        // Ambil data tamu berdasarkan lokasi
        $kunjungans = Kunjungan::where('lokasi', $lokasi)->get();
        return view('tamu.detail', compact('kunjungans', 'lokasi'));
    }
}
