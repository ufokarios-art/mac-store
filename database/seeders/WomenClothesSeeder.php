<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class WomenClothesSeeder extends Seeder
{
    public function run()
    {
        // Ensure Women category exists
        $women = Category::firstOrCreate(['slug' => 'women'], ['name' => 'Women']);

        // Create Clothes subcategory under Women
        $clothes = Category::firstOrCreate([
            'slug' => 'women-clothes',
        ], [
            'name' => 'Clothes',
            'parent_id' => $women->id,
        ]);

        // Delete existing products in this category (optional)
        $clothes->products()->delete();

        // Products based on your images
        $products = [
            // First image (crop tops, tank tops)
            ['ADI365 RUNNING ESSENTIALS CROP T-SHIRT', 1799.00, 'Women Running, 30% OFF'],
            ['ESSENTIALS RIBBED TANK TOP', 2399.00, 'Women Originals'],
            ['ADIDAS BY STELLA MCCARTNEY STUDIO SPAGHETTI CROP TOP', 2399.00, 'Originally 6,999.00'],
            ['TREFOIL TANK TOP', 1679.30, 'Women Originals'],

            // Second image (hoodies)
            ['SOFT LUX FULL-ZIP HOODIE', 6999.00, 'Women Sportswear, 2 Colours'],
            ['ADIDAS Z.N.E. FULL-ZIP HOODIE', 9999.00, 'Women Sportswear, 5 Colours'],
            ['FUTURE ICONS 3-STRIPES FULL-ZIP HOODIE', 6999.00, 'Women Sportswear'],
            ['DESIGNED 4 TRAINING FULL-ZIP HOODIED SWEATSHIRT', 3249.50, 'Women Training, 4 Colours'],

            // Third image (sports bras, with discounts)
            ['TLRD IMPACT TRAINING HIGH SUPPORT BRA', 2729.35, 'Women Training, 35% OFF'],
            ['RUN POCKET MEDIUM-SUPPORT ALLOVER PRINT BRA', 2749.45, 'Women Training, 45% OFF'],
            ['ADIDAS ALL ME ESSENTIALS MEDIUM SUPPORT BRA', 1679.40, 'Women Training, 40% OFF'],
            ['AEROIMPACT LUXE TRAINING LIGHT-SUPPORT BRA', 1869.45, 'Women Training, 45% OFF'],
        ];

        foreach ($products as $product) {
            $clothes->products()->create([
                'name'        => $product[0],
                'slug'        => \Illuminate\Support\Str::slug($product[0]),
                'description' => $product[2] ?? 'Women\'s clothing',
                'price'       => $product[1],
                'stock'       => rand(10, 50),
                'image'       => 'https://images.unsplash.com/photo-1578587018450-5cfb3e9b7b7c?w=500', // placeholder, replace later
            ]);
        }
    }
}