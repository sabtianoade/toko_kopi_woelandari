<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('produks')->insert([
            [
                'nama_produk' => 'Nasi Goreng',
                'harga' => 15000,
                'stok' => 50,
                'kategori' => 'Makanan',
                'gambar' => 'gallery1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_produk' => 'Ayam Bakar',
                'harga' => 25000,
                'stok' => 30,
                'kategori' => 'Makanan',
                'gambar' => 'gallery2.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_produk' => 'Es Teh Manis',
                'harga' => 5000,
                'stok' => 100,
                'kategori' => 'Minuman',
                'gambar' => 'gallery3.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_produk' => 'Jus Jeruk',
                'harga' => 8000,
                'stok' => 75,
                'kategori' => 'Minuman',
                'gambar' => 'gallery4.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_produk' => 'Kentang Goreng',
                'harga' => 12000,
                'stok' => 40,
                'kategori' => 'Snack',
                'gambar' => 'gallery5.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_produk' => 'Sate Ayam',
                'harga' => 20000,
                'stok' => 25,
                'kategori' => 'Makanan',
                'gambar' => 'gallery6.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_produk' => 'Bakso',
                'harga' => 18000,
                'stok' => 35,
                'kategori' => 'Makanan',
                'gambar' => 'gallery7.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
