<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductsTableSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Pork Adobo Rice Meal',
                'category' => 'rice_meals',
                'selling_price' => 75.00,
                'investment_cost' => 45.00,
            ],
            [
                'name' => 'Chicken Curry Rice Meal',
                'category' => 'rice_meals',
                'selling_price' => 80.00,
                'investment_cost' => 50.00,
            ],
            [
                'name' => 'Sinigang na Baboy',
                'category' => 'rice_meals',
                'selling_price' => 85.00,
                'investment_cost' => 55.00,
            ],
            [
                'name' => 'Coke 1.5L',
                'category' => 'drinks',
                'selling_price' => 65.00,
                'investment_cost' => 45.00,
            ],
            [
                'name' => 'Bottled Water',
                'category' => 'drinks',
                'selling_price' => 15.00,
                'investment_cost' => 8.00,
            ],
            [
                'name' => 'Cheese Burger',
                'category' => 'snacks',
                'selling_price' => 50.00,
                'investment_cost' => 30.00,
            ],
            [
                'name' => 'French Fries',
                'category' => 'snacks',
                'selling_price' => 40.00,
                'investment_cost' => 20.00,
            ],
            [
                'name' => 'Iced Tea',
                'category' => 'drinks',
                'selling_price' => 20.00,
                'investment_cost' => 10.00,
            ],
            [
                'name' => 'Tosilog',
                'category' => 'rice_meals',
                'selling_price' => 70.00,
                'investment_cost' => 42.00,
            ],
            [
                'name' => 'Lumpiang Shanghai',
                'category' => 'snacks',
                'selling_price' => 35.00,
                'investment_cost' => 20.00,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}