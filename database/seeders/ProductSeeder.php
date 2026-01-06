<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

/**
 * Product Seeder  
 * 
 * Vult de database met testproducten voor ontwikkeling en testing.
 * 
 * @package Database\Seeders
 * @author Arend van Hattem
 * @date 05-01-2026
 */
class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Maakt 5 demo producten aan voor de webshop.
     *
     * @return void
     */
    public function run(): void
    {
        // Eerst de tabel leegmaken
        Product::truncate();

        // Demo producten toevoegen
        $products = [
            [
                'name' => 'Opblaasbare Springkussen',
                'description' => 'Groot springkussen voor kinderen, 5x5 meter',
                'image_url' => 'https://via.placeholder.com/300',
                'max_stock' => 3,
                'current_stock' => 3,
                'status' => 'beschikbaar',
                'seizoen' => 'zomer',
                'price_per_day' => 75.00,
            ],
            [
                'name' => 'Disco Ball',
                'description' => '50cm diameter, met motor en verlichting',
                'image_url' => 'https://via.placeholder.com/300',
                'max_stock' => 10,
                'current_stock' => 8,
                'status' => 'beschikbaar',
                'seizoen' => null,
                'price_per_day' => 15.00,
            ],
            [
                'name' => 'Fotohokje',
                'description' => 'Fotohokje met props en direct print',
                'image_url' => 'https://via.placeholder.com/300',
                'max_stock' => 2,
                'current_stock' => 1,
                'status' => 'verhuurd',
                'seizoen' => null,
                'price_per_day' => 120.00,
            ],
            [
                'name' => 'Kerstverlichting Set',
                'description' => '100 meter LED kerstverlichting',
                'image_url' => 'https://via.placeholder.com/300',
                'max_stock' => 15,
                'current_stock' => 15,
                'status' => 'beschikbaar',
                'seizoen' => 'winter',
                'price_per_day' => 25.00,
            ],
            [
                'name' => 'Cocktail Machine',
                'description' => 'Automatische cocktail machine voor 4 soorten',
                'image_url' => 'https://via.placeholder.com/300',
                'max_stock' => 1,
                'current_stock' => 0,
                'status' => 'onbeschikbaar',
                'seizoen' => null,
                'price_per_day' => 90.00,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}