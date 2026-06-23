<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class DetailBukuSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        
        // Hapus data lama
        DB::table('detail_buku')->delete();

        // Ambil semua ID buku yang ada
        $bukuIds = DB::table('buku')->pluck('id')->toArray();

        $detailData = [];
        foreach ($bukuIds as $bukuId) {
            $detailData[] = [
                'buku_id' => $bukuId,
                'isbn' => $faker->unique()->isbn13(),
                'jumlah_halaman' => $faker->numberBetween(100, 500),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('detail_buku')->insert($detailData);
    }
}