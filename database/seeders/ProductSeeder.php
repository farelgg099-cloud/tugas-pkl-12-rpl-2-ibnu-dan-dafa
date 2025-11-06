<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Air Galon',
            'unit_price' => 20000,
        ]);

        Product::create([
            'name' => 'Gas LPG 3 Kg',
            'unit_price' => 25000,
        ]);

        Product::create([
            'name' => 'Gas LPG 12 Kg',
            'unit_price' => 150000,
        ]);
    }
}
