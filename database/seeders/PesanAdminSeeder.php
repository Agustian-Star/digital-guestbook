<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Carbon\Carbon;

class PesanAdminSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        // Hapus data yang ada (opsional)
        DB::table('pesan_admin')->truncate();

        // Buat data contoh untuk tabel pesan_admin
        $data = [];

        for ($i = 0; $i < 10; $i++) {
            $data[] = [
                'nama_tamu' => $faker->name,
                'pesan' => $faker->sentence,
                'is_read' => false,  // Menandai pesan sebagai belum dibaca
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        DB::table('pesan_admin')->insert($data);
    }
}
