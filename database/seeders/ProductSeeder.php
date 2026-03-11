<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([

            [
                'category_id' => 1,
                'name' => 'Nasi Goreng',
                'price' => 15000,
                'cost_price' => 9000,
                'discount' => 0
            ],

            [
                'category_id' => 1,
                'name' => 'Ayam Geprek',
                'price' => 18000,
                'cost_price' => 10000,
                'discount' => 0
            ],

            [
                'category_id' => 2,
                'name' => 'Es Teh',
                'price' => 5000,
                'cost_price' => 2000,
                'discount' => 0
            ],

            [
                'category_id' => 2,
                'name' => 'Es Kopi Susu',
                'price' => 12000,
                'cost_price' => 6000,
                'discount' => 0
            ],

            [
                'category_id' => 3,
                'name' => 'Kentang Goreng',
                'price' => 10000,
                'cost_price' => 5000,
                'discount' => 0
            ]

        ]);
    }
}
