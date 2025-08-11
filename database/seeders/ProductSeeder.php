<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            // Vegetables
            [
                'name' => 'Tomato',
                'price' => 30.00,
                'category_id' => 1, // adjust to your Vegetables category ID
                'image' => 'products/tomato.jpg',
            ],
            [
                'name' => 'Potato',
                'price' => 25.00,
                'category_id' => 1,
                'image' => 'products/potato.jpg',
            ],
            [
                'name' => 'Carrot',
                'price' => 40.00,
                'category_id' => 1,
                'image' => 'products/carrot.jpg',
            ],

            // Fruits
            [
                'name' => 'Apple',
                'price' => 120.00,
                'category_id' => 2, // adjust to your Fruits category ID
                'image' => 'products/apple.jpg',
            ],
            [
                'name' => 'Banana',
                'price' => 60.00,
                'category_id' => 2,
                'image' => 'products/banana.jpg',
            ],
            [
                'name' => 'Orange',
                'price' => 80.00,
                'category_id' => 2,
                'image' => 'products/orange.jpg',
            ],

            // Dairy
            [
                'name' => 'Milk (1 Litre)',
                'price' => 50.00,
                'category_id' => 3, // adjust to your Dairy category ID
                'image' => 'products/milk.jpg',
            ],
            [
                'name' => 'Cheese (200g)',
                'price' => 150.00,
                'category_id' => 3,
                'image' => 'products/cheese.jpg',
            ],
            [
                'name' => 'Butter (100g)',
                'price' => 70.00,
                'category_id' => 3,
                'image' => 'products/butter.jpg',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
