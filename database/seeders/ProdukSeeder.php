<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $produks = [
            ['kode' => 'JJN001', 'nama' => 'Chitato Sapi Panggang', 'kategori' => 'Snack', 'harga' => 8000, 'stok' => 20, 'stok_minimum' => 5],
            ['kode' => 'JJN002', 'nama' => 'Teh Botol Sosro', 'kategori' => 'Minuman', 'harga' => 5000, 'stok' => 3, 'stok_minimum' => 10],
            ['kode' => 'JJN003', 'nama' => 'Indomie Goreng', 'kategori' => 'Mie Instan', 'harga' => 3500, 'stok' => 50, 'stok_minimum' => 15],
            ['kode' => 'JJN004', 'nama' => 'Kopiko', 'kategori' => 'Permen', 'harga' => 1000, 'stok' => 2, 'stok_minimum' => 10],
            ['kode' => 'JJN005', 'nama' => 'Aqua 600ml', 'kategori' => 'Minuman', 'harga' => 4000, 'stok' => 30, 'stok_minimum' => 20],
        ];

        foreach ($produks as $p) {
            Produk::create($p);
        }
    }
}
