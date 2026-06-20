<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Electronics',
            'Computers',
            'Smartphones',
            'Gaming',
            'Books',
            'Clothing',
            'Shoes',
            'Sports',
            'Fitness',
            'Health',
            'Beauty',
            'Home',
            'Kitchen',
            'Furniture',
            'Garden',
            'Tools',
            'Automotive',
            'Toys',
            'Baby',
            'Pets',
        ];

        for ($i = 1; $i <= 100; $i++) {
            Category::create([
                'name' => $categories[array_rand($categories)] . " {$i}",
                'description' => fake()->sentence(rand(8, 15)),
            ]);
        }
    }
}