<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category' => 'Consumer Product',
                'title' => 'Minuman Susu Kambing',
                'description' => 'Produk berbasis susu kambing dengan profil rasa dan ukuran kemasan yang disesuaikan dengan segmen pasar.',
                'order' => 1,
            ],
            [
                'category' => 'Bahan Baku',
                'title' => 'Konsentrat Dairy',
                'description' => 'Bahan antara untuk kebutuhan formulasi lanjutan, food service, atau produksi produk turunan.',
                'order' => 2,
            ],
            [
                'category' => 'Private Label',
                'title' => 'Produk Merek Pelanggan',
                'description' => 'Pengembangan produk yang membawa identitas, positioning, serta kemasan milik brand owner.',
                'order' => 3,
            ],
            [
                'category' => 'Consumer Product',
                'title' => 'Premiks Berbasis Susu',
                'description' => 'Formula campuran susu, gula, dan bahan pendukung sesuai karakter produk yang direncanakan.',
                'order' => 4,
            ],
            [
                'category' => 'Bahan Baku',
                'title' => 'Dairy Food Service',
                'description' => 'Solusi kemasan dan formulasi untuk hotel, restoran, kafe, bakery, serta jaringan distribusi.',
                'order' => 5,
            ],
            [
                'category' => 'Private Label',
                'title' => 'Formula Khusus',
                'description' => 'Pengembangan berbasis target rasa, tekstur, harga, konsumen, dan strategi penjualan pelanggan.',
                'order' => 6,
            ],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['title' => $product['title']],
                $product + ['is_active' => true]
            );
        }
    }
}
