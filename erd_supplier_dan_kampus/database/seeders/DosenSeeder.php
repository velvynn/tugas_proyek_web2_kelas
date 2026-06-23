<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dosen;
use Faker\Factory as Faker;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        
        for ($i = 0; $i < 10; $i++) {
            // Buat nidn 10 digit dengan format: 123456789 + 1 digit (0-9)
            $nidn = '123456789' . $i; // Hasil: 1234567890, 1234567891, ..., 1234567899
            
            Dosen::create([
                'nidn' => $nidn,
                'nama_dosen' => $faker->name(),
                'email' => $faker->email(),
            ]);
        }
    }
}