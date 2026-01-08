<?php

namespace Database\Seeders;

use App\Models\Review;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reviews = [
            // Chicken Egg Indonesia (menu_item_id: 4) - target rating: 4.5, reviews: 128
            ['user_id' => 3, 'menu_item_id' => 4, 'rating' => 5, 'comment' => 'Amazing traditional dish! The flavors are authentic and delicious.'],
            ['user_id' => 4, 'menu_item_id' => 4, 'rating' => 4, 'comment' => 'Very tasty, though a bit spicy for my taste.'],
            ['user_id' => 5, 'menu_item_id' => 4, 'rating' => 4, 'comment' => 'Great portion and fresh ingredients.'],

            // Basil Leaves and Avocado on Slice (menu_item_id: 3) - target rating: 4.7, reviews: 152
            ['user_id' => 3, 'menu_item_id' => 3, 'rating' => 5, 'comment' => 'Fresh and healthy breakfast option. Love the basil flavor!'],
            ['user_id' => 4, 'menu_item_id' => 3, 'rating' => 5, 'comment' => 'Perfect avocado toast. Simple but delicious.'],
            ['user_id' => 5, 'menu_item_id' => 3, 'rating' => 4, 'comment' => 'Great taste, but could use more basil.'],

            // Fresh Green Fruits Juice Combo (menu_item_id: 1) - target rating: 4.6, reviews: 97
            ['user_id' => 3, 'menu_item_id' => 1, 'rating' => 5, 'comment' => 'Refreshing and nutritious. Great energy boost!'],
            ['user_id' => 4, 'menu_item_id' => 1, 'rating' => 4, 'comment' => 'Good combination of fruits. Very healthy.'],
            ['user_id' => 5, 'menu_item_id' => 1, 'rating' => 5, 'comment' => 'Perfect balance of sweet and healthy.'],

            // Avocado Salad With Yoghurt (menu_item_id: 2) - target rating: 4.8, reviews: 185
            ['user_id' => 3, 'menu_item_id' => 2, 'rating' => 5, 'comment' => 'Creamy and delicious. Perfect light meal!'],
            ['user_id' => 4, 'menu_item_id' => 2, 'rating' => 5, 'comment' => 'Fresh avocado with the perfect dressing.'],
            ['user_id' => 5, 'menu_item_id' => 2, 'rating' => 5, 'comment' => 'Healthy and satisfying. My go-to salad!'],
        ];

        foreach ($reviews as $review) {
            Review::create($review);
        }
    }
}
