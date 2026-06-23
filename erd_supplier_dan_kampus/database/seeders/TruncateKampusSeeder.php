<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TruncateKampusSeeder extends Seeder
{
    public function run(): void
    {
        // Matikan foreign key check
        DB::connection('mysql_kampus')->statement('SET FOREIGN_KEY_CHECKS=0');
        
        // Truncate tabel dengan urutan anak ke parent
        DB::connection('mysql_kampus')->table('krs')->truncate();
        DB::connection('mysql_kampus')->table('jadwal')->truncate();
        DB::connection('mysql_kampus')->table('dosen')->truncate();
        DB::connection('mysql_kampus')->table('mahasiswa')->truncate();
        DB::connection('mysql_kampus')->table('matakuliah')->truncate();
        
        // Nyalakan kembali foreign key check
        DB::connection('mysql_kampus')->statement('SET FOREIGN_KEY_CHECKS=1');
        
        $this->command->info('All kampus tables truncated successfully!');
    }
}