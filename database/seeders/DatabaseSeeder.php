<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Vegetables', 'image' => 'categories/vegetables.jpg'],
            ['name' => 'Fruits', 'image' => 'categories/fruits.jpg'],
            ['name' => 'Dairy', 'image' => 'categories/dairy.jpg'],
        ];

        foreach ($categories as $data) {
            Category::updateOrCreate(
                ['name' => $data['name']], // unique by name
                ['image' => $data['image']]
            );
        }
    }
}
