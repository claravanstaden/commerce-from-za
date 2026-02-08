<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $electronics = Category::where('name', 'Electronics')->first();
        $clothing = Category::where('name', 'Clothing')->first();
        $home = Category::where('name', 'Home & Garden')->first();

        $products = [
            [
                'category_id' => $electronics->id,
                'name' => 'Wireless Bluetooth Headphones',
                'description' => 'High-quality wireless headphones with noise cancellation and 30-hour battery life.',
                'price' => 79.99,
                'sku' => 'ELEC-001',
                'stock' => 50,
                'is_active' => true,
            ],
            [
                'category_id' => $electronics->id,
                'name' => 'USB-C Fast Charger',
                'description' => '65W fast charging adapter compatible with laptops, tablets, and phones.',
                'price' => 29.99,
                'sku' => 'ELEC-002',
                'stock' => 100,
                'is_active' => true,
            ],
            [
                'category_id' => $clothing->id,
                'name' => 'Cotton T-Shirt',
                'description' => 'Comfortable 100% cotton t-shirt available in multiple colors.',
                'price' => 19.99,
                'sku' => 'CLTH-001',
                'stock' => 200,
                'is_active' => true,
            ],
            [
                'category_id' => $clothing->id,
                'name' => 'Denim Jeans',
                'description' => 'Classic fit denim jeans with stretch comfort.',
                'price' => 49.99,
                'sku' => 'CLTH-002',
                'stock' => 75,
                'is_active' => true,
            ],
            [
                'category_id' => $home->id,
                'name' => 'LED Desk Lamp',
                'description' => 'Adjustable LED desk lamp with multiple brightness levels and USB charging port.',
                'price' => 34.99,
                'sku' => 'HOME-001',
                'stock' => 40,
                'is_active' => true,
            ],
            [
                'category_id' => $home->id,
                'name' => 'Indoor Plant Pot Set',
                'description' => 'Set of 3 ceramic plant pots with drainage holes, perfect for indoor plants.',
                'price' => 24.99,
                'sku' => 'HOME-002',
                'stock' => 60,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
