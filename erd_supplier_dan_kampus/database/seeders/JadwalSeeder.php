<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jadwal;
use App\Models\Matakuliah;
use App\Models\Dosen;
use Faker\Factory as Faker;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $matakuliahs = Matakuliah::all();
        $dosens = Dosen::all();
        
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $kelasList = ['A', 'B', 'C', 'D', 'E'];
        
        foreach ($matakuliahs as $matakuliah) {
            Jadwal::create([
                'kode_matakuliah' => $matakuliah->kode_matakuliah,
                'nidn' => $dosens->random()->nidn,
                'kelas' => $faker->randomElement($kelasList),
                'hari' => $faker->randomElement($hariList),
                'jam_mulai' => $faker->time('H:i:s', '10:00:00'),
                'jam_selesai' => $faker->time('H:i:s', '16:00:00'),
            ]);
        }
    }
}