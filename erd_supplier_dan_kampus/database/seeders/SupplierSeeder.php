<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        Supplier::create([
            'nama_supplier' => 'PT Sumber Makmur',
            'alamat' => 'Jakarta'
        ]);

        Supplier::create([
            'nama_supplier' => 'CV Jaya Abadi',
            'alamat' => 'Bandung'
        ]);
    }
}