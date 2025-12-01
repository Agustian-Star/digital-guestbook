<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Menambahkan user
        DB::table('users')->insert([
            'name' => 'User',
            'email' => 'User@gmail.com',
            'password' => Hash::make('user123'),
        ]);
    }
}
