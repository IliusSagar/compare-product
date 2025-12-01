<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $products = [
            [
                'name' => 'Classic Cotton T-Shirt',
                'price' => 450.00,
                'image' => 'uploads/products/tshirt1.jpg',
                'description' => 'High-quality cotton t-shirt.',
            ],
            [
                'name' => 'Premium Polo Shirt',
                'price' => 750.00,
                'image' => 'uploads/products/polo.jpg',
                'description' => 'Premium quality polo shirt.',
            ],
            [
                'name' => 'Sports Joggers',
                'price' => 950.00,
                'image' => 'uploads/products/joggers.jpg',
                'description' => 'Comfortable joggers for daily use.',
            ],
            [
                'name' => 'Sneakers Shoes',
                'price' => 1500.00,
                'image' => 'uploads/products/sneakers.jpg',
                'description' => 'Stylish lightweight sneakers.',
            ],
            [
                'name' => 'Leather Belt',
                'price' => 350.00,
                'image' => 'uploads/products/belt.jpg',
                'description' => 'Genuine leather belt.',
            ],
            [
                'name' => 'Digital Watch',
                'price' => 500.00,
                'image' => 'uploads/products/watch.jpg',
                'description' => 'Digital wrist watch with multiple features.',
            ],
            [
                'name' => 'Bluetooth Headphones',
                'price' => 850.00,
                'image' => 'uploads/products/headphones.jpg',
                'description' => 'Wireless Bluetooth headphones.',
            ],
            [
                'name' => 'Sunglasses',
                'price' => 600.00,
                'image' => 'uploads/products/sunglass.jpg',
                'description' => 'UV protection sunglasses.',
            ],
            [
                'name' => 'Backpack Bag',
                'price' => 900.00,
                'image' => 'uploads/products/bag.jpg',
                'description' => 'Durable backpack bag for students.',
            ],
            [
                'name' => 'Hoodie Jacket',
                'price' => 1100.00,
                'image' => 'uploads/products/hoodie.jpg',
                'description' => 'Warm hoodie jacket for winter.',
            ],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert([
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'description' => $product['description'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
