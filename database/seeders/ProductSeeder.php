<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // \App\Models\Product::factory(10)->create();
            $Products = [
                [
                    'name' => 'Product 1',
                    'details' => 'Description for Product 1',
                    'price' => 19.99,
                    'quantity' => 100,
                    'image' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Product 2',
                    'details' => 'Description for Product 2',
                    'price' => 29.99,
                    'quantity' => 50,
                    'image' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Product 3',
                    'details' => 'Description for Product 3',
                    'price' => 9.99,
                    'quantity' => 200,
                    'image' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ];

            //build query to insert data into products table
            DB::table('products')->insert($Products);

    }
}
