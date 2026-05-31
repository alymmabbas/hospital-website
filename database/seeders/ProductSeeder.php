<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
  public function run(): void
    {
    $products = [
        ['name' => 'Paracetamol 500mg', 'description' => 'Pain reliever and fever reducer', 'price' => 5.00, 'quantity' => 100],
        ['name' => 'Amoxicillin 250mg', 'description' => 'Antibiotic for bacterial infections', 'price' => 15.00, 'quantity' => 50],
        ['name' => 'Ibuprofen 400mg', 'description' => 'Anti-inflammatory pain reliever', 'price' => 8.00, 'quantity' => 80],
        ['name' => 'Omeprazole 20mg', 'description' => 'Reduces stomach acid', 'price' => 12.00, 'quantity' => 60],
        ['name' => 'Metformin 500mg', 'description' => 'Diabetes medication', 'price' => 10.00, 'quantity' => 70],
        ['name' => 'Atorvastatin 10mg', 'description' => 'Cholesterol lowering medication', 'price' => 20.00, 'quantity' => 40],
    ];

    foreach($products as $product) {
        Product::create($product);
    }
    }
}
