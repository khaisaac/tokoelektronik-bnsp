<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed the products table.
     */
    public function run(): void
    {
        $products = [
            [
                'produk'    => 'Iphone',
                'kategori'  => 'Iphone 13 Pro',
                'harga'     => 12000000,
                'thumbnail' => null,
            ],
            [
                'produk'    => 'Samsung',
                'kategori'  => 'Samsung Z Flip',
                'harga'     => 20000000,
                'thumbnail' => null,
            ],
            [
                'produk'    => 'Xiaomi',
                'kategori'  => 'Xiaomi Redmi Note 11 Pro',
                'harga'     => 3200000,
                'thumbnail' => null,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
