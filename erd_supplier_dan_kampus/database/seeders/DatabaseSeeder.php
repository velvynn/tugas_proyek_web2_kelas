<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Truncate tables first (untuk reset data)
        $this->call(TruncateKampusSeeder::class);
        
        // Seeder untuk database erd_supplier
        $this->call([
            SupplierSeeder::class,
            ProdukSeeder::class,
        ]);
        
        // Seeder untuk database kampus_db
        $this->call([
            MatakuliahSeeder::class,
            DosenSeeder::class,
            MahasiswaSeeder::class,
            JadwalSeeder::class,
            KrsSeeder::class,
        ]);
    }
}