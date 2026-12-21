<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Laptop', 'price' => 799.99, 'stock' => 12],
            ['name' => 'Keyboard', 'price' => 49.99, 'stock' => 30],
            ['name' => 'Mouse', 'price' => 25.50, 'stock' => 45],
            ['name' => 'Monitor', 'price' => 199.99, 'stock' => 8],
            ['name' => 'Headphones', 'price' => 89.99, 'stock' => 20],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
