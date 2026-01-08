<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Fruits', 'icon_path' => 'icons/grape.png'],
            ['name' => 'Vegetables', 'icon_path' => 'icons/carrot.png'],
            ['name' => 'Beverages', 'icon_path' => 'icons/drink.png'],
            ['name' => 'Dairy', 'icon_path' => 'icons/milk.png'],
            ['name' => 'Meat & Poultry', 'icon_path' => 'icons/meat.png'],
            ['name' => 'Seafood', 'icon_path' => 'icons/fish.png'],
            ['name' => 'Grains', 'icon_path' => 'icons/wheat.png'],
            ['name' => 'Snacks', 'icon_path' => 'icons/snack.png'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
