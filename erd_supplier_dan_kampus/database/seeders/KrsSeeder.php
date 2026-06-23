<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Faker\Factory as Faker;

class KrsSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $mahasiswas = Mahasiswa::all();
        $matakuliahs = Matakuliah::all();
        
        $usedCombination = [];
        
        foreach ($mahasiswas as $mahasiswa) {
            $jumlahKrs = $faker->numberBetween(1, 3);
            $semester = $faker->numberBetween(1, 8);
            $tahun_akademik = $faker->randomElement(['2023', '2024']);
            
            for ($j = 0; $j < $jumlahKrs; $j++) {
                $matakuliah = $matakuliahs->random();
                $key = $mahasiswa->npm . '_' . $matakuliah->kode_matakuliah . '_' . $semester . '_' . $tahun_akademik;
                
                if (!in_array($key, $usedCombination)) {
                    Krs::create([
                        'npm' => $mahasiswa->npm,
                        'kode_matakuliah' => $matakuliah->kode_matakuliah,
                        'semester' => $semester,
                        'tahun_akademik' => $tahun_akademik,
                    ]);
                    $usedCombination[] = $key;
                }
            }
        }
    }
}