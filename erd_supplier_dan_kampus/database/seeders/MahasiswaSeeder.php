<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;
use Faker\Factory as Faker;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        
        for ($i = 1; $i <= 10; $i++) {
            Mahasiswa::create([
                'npm' => '2022' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'nama_mahasiswa' => $faker->name(),
                'jurusan' => $faker->randomElement(['Teknik Informatika', 'Sistem Informasi', 'Ilmu Komputer']),
            ]);
        }
    }
}