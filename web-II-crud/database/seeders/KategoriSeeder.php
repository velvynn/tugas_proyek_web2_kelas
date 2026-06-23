<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama
        DB::table('kategori')->delete();

        $kategori = [
            [
                'nama_kategori' => 'Pemrograman',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_kategori' => 'Database',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_kategori' => 'Web Design',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_kategori' => 'Mobile Development',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_kategori' => 'Multimedia',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_kategori' => 'Jaringan Komputer',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ];
        DB::table('kategori')->insert($kategori);
    }
}