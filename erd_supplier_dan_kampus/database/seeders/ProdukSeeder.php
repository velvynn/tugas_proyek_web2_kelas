<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;
use App\Models\Supplier;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $supplier1 = Supplier::first();
        $supplier2 = Supplier::find(2);

        Produk::create([
            'nama_produk' => 'Laptop',
            'harga' => 10000000,
            'supplier_id' => $supplier1->id
        ]);

        Produk::create([
            'nama_produk' => 'Mouse',
            'harga' => 200000,
            'supplier_id' => $supplier2->id
        ]);
    }
}