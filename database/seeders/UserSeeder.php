<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 50; $i++) {

            // Angkatan berputar
            $angkatanList = [21, 22, 23, 24, 25];
            $angkatan = $angkatanList[$i % 5];

            // Ambil nama dulu
            $firstName = fake()->firstName();
            $lastName = fake()->lastName();

            DB::table('users')->insert([
                'npm' => "55201".$angkatan.str_pad($i,3,'0',STR_PAD_LEFT),
                'username' => strtolower($firstName.$i),
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => strtolower($firstName.$i.'@gmail.com'), // ✅ email sesuai nama
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}