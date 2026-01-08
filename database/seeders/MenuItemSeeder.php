<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menuItems = [
            [
                'category_id' => 1, // Fruits
                'name' => 'Fresh Green Fruits Juice Combo',
                'description' => 'Refreshing blend of apple, spinach, and kiwi for a healthy boost',
                'price' => 9.20,
                'image_path' => 'images/juice_combo.jpg',
                'is_available' => true,
            ],
            [
                'category_id' => 1, // Fruits
                'name' => 'Avocado Salad With Yoghurt',
                'description' => 'Creamy avocado salad with fresh lettuce and Greek yoghurt dressing',
                'price' => 5.80,
                'image_path' => 'images/avocado_salad.jpg',
                'is_available' => true,
            ],
            [
                'category_id' => 2, // Vegetables
                'name' => 'Basil Leaves and Avocado on Slice',
                'description' => 'Fresh bread slices topped with avocado and aromatic basil leaves',
                'price' => 5.80,
                'image_path' => 'images/avocado_toast.jpg',
                'is_available' => true,
            ],
            [
                'category_id' => 5, // Meat & Poultry
                'name' => 'Chicken Egg Indonesia',
                'description' => 'Traditional Indonesian chicken and egg dish with fresh avocado',
                'price' => 9.20,
                'image_path' => 'images/chicken_egg.jpg',
                'is_available' => true,
            ],
            [
                'category_id' => 3, // Beverages
                'name' => 'Green Tea Latte',
                'description' => 'Smooth green tea blended with milk for a calming experience',
                'price' => 6.50,
                'image_path' => 'images/green_tea_latte.jpg',
                'is_available' => true,
            ],
            [
                'category_id' => 3, // Beverages
                'name' => 'Fresh Orange Juice',
                'description' => 'Freshly squeezed orange juice, rich in vitamin C',
                'price' => 4.50,
                'image_path' => 'images/orange_juice.jpg',
                'is_available' => true,
            ],
            [
                'category_id' => 2, // Vegetables
                'name' => 'Grilled Vegetable Platter',
                'description' => 'Assortment of seasonal grilled vegetables with herbs',
                'price' => 8.90,
                'image_path' => 'images/grilled_veggies.jpg',
                'is_available' => true,
            ],
            [
                'category_id' => 4, // Dairy
                'name' => 'Greek Yoghurt Parfait',
                'description' => 'Layers of Greek yoghurt, fresh berries, and granola',
                'price' => 7.20,
                'image_path' => 'images/yoghurt_parfait.jpg',
                'is_available' => true,
            ],
        ];

        foreach ($menuItems as $menuItem) {
            MenuItem::create($menuItem);
        }
    }
}
