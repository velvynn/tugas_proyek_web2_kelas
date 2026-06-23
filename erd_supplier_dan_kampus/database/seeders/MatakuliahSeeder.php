<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Matakuliah;
use Faker\Factory as Faker;

class MatakuliahSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        
        $matakuliahList = [
            ['kode' => 'IF22001', 'nama' => 'Pemrograman Web', 'sks' => 3],
            ['kode' => 'IF22002', 'nama' => 'Basis Data', 'sks' => 3],
            ['kode' => 'IF22003', 'nama' => 'Jaringan Komputer', 'sks' => 2],
            ['kode' => 'IF22004', 'nama' => 'Sistem Operasi', 'sks' => 3],
            ['kode' => 'IF22005', 'nama' => 'Pemrograman Mobile', 'sks' => 3],
            ['kode' => 'IF22006', 'nama' => 'Rekayasa Perangkat Lunak', 'sks' => 3],
            ['kode' => 'IF22007', 'nama' => 'Kecerdasan Buatan', 'sks' => 2],
            ['kode' => 'IF22008', 'nama' => 'Struktur Data', 'sks' => 3],
            ['kode' => 'IF22009', 'nama' => 'Algoritma', 'sks' => 3],
            ['kode' => 'IF22010', 'nama' => 'PBO (Pemrograman Berorientasi Objek)', 'sks' => 3],
        ];
        
        foreach ($matakuliahList as $mk) {
            Matakuliah::create([
                'kode_matakuliah' => $mk['kode'],
                'nama_matakuliah' => $mk['nama'],
                'sks' => $mk['sks'],
            ]);
        }
    }
}