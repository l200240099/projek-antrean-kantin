<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            // Makanan
            ['nama_menu' => 'Nasi Goreng Biasa', 'harga' => 12000, 'kategori' => 'Makanan'],
            ['nama_menu' => 'Nasi Goreng Spesial', 'harga' => 15000, 'kategori' => 'Makanan'],
            ['nama_menu' => 'Magelang Biasa', 'harga' => 12000, 'kategori' => 'Makanan'],
            ['nama_menu' => 'Magelang Spesial', 'harga' => 15000, 'kategori' => 'Makanan'],
            ['nama_menu' => 'Mie Goreng', 'harga' => 10000, 'kategori' => 'Makanan'],
            ['nama_menu' => 'Mie Kuah', 'harga' => 10000, 'kategori' => 'Makanan'],
            ['nama_menu' => 'Mie Ayam', 'harga' => 10000, 'kategori' => 'Makanan'],
            ['nama_menu' => 'Nasi Ayam Geprek', 'harga' => 12000, 'kategori' => 'Makanan'],
            ['nama_menu' => 'Nasi Ayam Kremes', 'harga' => 12000, 'kategori' => 'Makanan'],
            ['nama_menu' => 'Nasi Ayam Katsu', 'harga' => 16000, 'kategori' => 'Makanan'],
            ['nama_menu' => 'Steak Ayam', 'harga' => 18000, 'kategori' => 'Makanan'],
            ['nama_menu' => 'Steak Daging', 'harga' => 20000, 'kategori' => 'Makanan'],

            // Minuman
            ['nama_menu' => 'Es Teh', 'harga' => 3000, 'kategori' => 'Minuman'],
            ['nama_menu' => 'Es Jeruk', 'harga' => 4000, 'kategori' => 'Minuman'],
            ['nama_menu' => 'Air Mineral', 'harga' => 4000, 'kategori' => 'Minuman'],
            ['nama_menu' => 'Es Susu', 'harga' => 5000, 'kategori' => 'Minuman'],
            ['nama_menu' => 'Es Kopi', 'harga' => 5000, 'kategori' => 'Minuman'],
        ];

        foreach ($menus as $menu) {
            DB::table('menus')->updateOrInsert(
                ['nama_menu' => $menu['nama_menu']],
                $menu
            );
        }
    }
}
