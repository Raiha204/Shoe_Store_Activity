<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ShoeProduct;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Seed some sample shoe products
        $products = [
            ['name' => 'Air Runner', 'brand' => 'FastFeet', 'category' => 'Running', 'size' => '9', 'color' => 'Black', 'stock_quantity' => 20, 'price' => 79.99, 'description' => 'Lightweight running shoes.'],
            ['name' => 'Street Sneak', 'brand' => 'UrbanWalk', 'category' => 'Sneakers', 'size' => '10', 'color' => 'White', 'stock_quantity' => 15, 'price' => 59.50, 'description' => 'Comfortable everyday sneakers.'],
            ['name' => 'Beach Sandal', 'brand' => 'SunnyStep', 'category' => 'Sandals', 'size' => '8', 'color' => 'Blue', 'stock_quantity' => 30, 'price' => 19.99, 'description' => 'Casual sandals for summer.'],
            ['name' => 'HikeMaster', 'brand' => 'TrailPro', 'category' => 'Boots', 'size' => '11', 'color' => 'Brown', 'stock_quantity' => 8, 'price' => 129.00, 'description' => 'Durable hiking boots.'],
            ['name' => 'Formal Classic', 'brand' => 'Elegant', 'category' => 'Formal', 'size' => '9', 'color' => 'Brown', 'stock_quantity' => 12, 'price' => 99.99, 'description' => 'Classic formal shoes.'],
        ];

        foreach ($products as $p) {
            ShoeProduct::create($p);
        }
    }
}
