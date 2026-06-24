<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::first();

        if (!$category) {
            return;
        }

        $products = [
            ['name' => 'Classic Sneakers', 'price' => 59.99, 'stock' => 20],
            ['name' => 'Everyday Tote', 'price' => 39.99, 'stock' => 15],
            ['name' => 'Minimal Watch', 'price' => 89.99, 'stock' => 8],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['name' => $product['name']],
                [
                    'category_id' => $category->id,
                    'description' => 'Sample product for the online shop.',
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                ]
            );
        }
    }
}
