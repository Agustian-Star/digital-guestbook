<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KunjungansSeeder extends Seeder
{
    public function run()
    {
        $data = [];
        $names = [
            'John Doe', 'Jane Smith', 'Michael Johnson', 'Emily Davis', 'Robert Brown',
            'Sophia Wilson', 'David Lee', 'Olivia Harris', 'James Miller', 'Ava Thompson',
            'Alice Green', 'Lucas Wilson'
        ];
        $instansi = [
            'Universitas Pakuan', 'Universitas Indonesia', 'Sekolah Tinggi Teknologi',
            'Politeknik Negeri Jakarta', 'Institut Teknologi Bandung', 'Universitas Kristen Satya Wacana',
            'Universitas Brawijaya', 'Universitas Gadjah Mada', 'Universitas Padjadjaran',
            'Universitas Pembangunan Nasional', 'Institut Teknologi Sepuluh Nopember', 'Universitas Airlangga'
        ];
        $tujuan = [
            'Kunjungan', 'Koordinasi', 'Rapat', 'Konsultasi/Permintaan Informasi (PPID)',
            'Lain-lain',
        ];
        $bertemu = [
            'Kepala Balai', 'Kepala Sub Bagian Umum/Kepala Tim Kerja Manajerial', 'Kepala Tim Kerja/Penyuluhan Perikanan',
            'PPID', 'Penanggung Jawab Instalasi'
        ];

        $startDate = Carbon::create(2024, 1, 1); // Start date
        $endDate = Carbon::create(2024, 12, 31); // End date

        while ($startDate <= $endDate) {
            if ($startDate->isWeekday() && rand(0, 1)) { // 50% chance to include data for the day
                // Randomize number of entries per day (0 to 3 entries per day)
                $entriesCount = rand(0, 3);

                for ($i = 0; $i < $entriesCount; $i++) {
                    $data[] = [
                        'nama' => $names[array_rand($names)],
                        'alamat' => 'Alamat ' . $startDate->format('d-m-Y'),
                        'no_hp' => '08123456790' . rand(0, 9),
                        'instansi' => $instansi[array_rand($instansi)],
                        'gender' => ['Laki-laki', 'Wanita'][array_rand(['Laki-laki', 'Wanita'])],
                        'tujuan' => $tujuan[array_rand($tujuan)],
                        'rincian' => 'Detail kunjungan pada ' . $startDate->format('d-m-Y'),
                        'tanggal' => $startDate->format('Y-m-d'),
                        'jam' => sprintf('%02d:%02d:%02d', rand(8, 16), rand(0, 59), rand(0, 59)),
                        'bertemu' => $bertemu[array_rand($bertemu)],
                        'photo' => 'photo_' . strtolower(str_replace(' ', '_', $names[array_rand($names)])) . '.png',
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ];
                }
            }
            $startDate->addDay(); // Move to the next day
        }

        DB::table('kunjungans')->insert($data);
    }
}
