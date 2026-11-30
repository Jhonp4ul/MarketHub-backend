<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class MarketHubProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Wireless Earbuds',
                'description' => 'Enjoy clear sound and wireless convenience.',
                'price' => 1299,
                'stock' => 25,
                'image' => 'https://images.unsplash.com/photo-1606220945770-b5b6c2c55bf1?w=600',
            ],
            [
                'name' => 'Smart Watch',
                'description' => 'A stylish smartwatch for everyday activities.',
                'price' => 2499,
                'stock' => 18,
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600',
            ],
            [
                'name' => 'Laptop',
                'description' => 'A reliable laptop for school and work.',
                'price' => 32999,
                'stock' => 10,
                'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=600',
            ],
            [
                'name' => 'Smartphone',
                'description' => 'A modern smartphone with a stylish design.',
                'price' => 12999,
                'stock' => 15,
                'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=600',
            ],
            [
                'name' => 'Bluetooth Headphones',
                'description' => 'Comfortable headphones with great sound.',
                'price' => 1899,
                'stock' => 20,
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600',
            ],
            [
                'name' => 'Gaming Mouse',
                'description' => 'A responsive mouse for gaming and productivity.',
                'price' => 899,
                'stock' => 30,
                'image' => 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=600',
            ],
            [
                'name' => 'Mechanical Keyboard',
                'description' => 'A comfortable mechanical keyboard for your setup.',
                'price' => 2299,
                'stock' => 12,
                'image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=600',
            ],
            [
                'name' => 'Wireless Charger',
                'description' => 'A convenient wireless charging accessory.',
                'price' => 799,
                'stock' => 22,
                'image' => 'https://images.unsplash.com/photo-1591290619762-c5886d2c7f8c?w=600',
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['name' => $product['name']],
                array_merge($product, [
                    'category_id' => 1,
                    'status' => true,
                ])
            );
        }
    }
}
