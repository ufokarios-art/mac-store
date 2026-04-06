<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class WomenShoesSeeder extends Seeder
{
    public function run()
    {
        // Ensure Women category exists
        $women = Category::firstOrCreate(['slug' => 'women'], ['name' => 'Women']);

        // Create Shoes subcategory under Women
        $shoes = Category::firstOrCreate([
            'slug' => 'women-shoes',
        ], [
            'name' => 'Shoes',
            'parent_id' => $women->id,
        ]);

        // Delete existing products in this category (optional)
        $shoes->products()->delete();

        $products = [
            // First image (4 shoes)
            ['MEGA GHOSTRIDE RHINESTONE SHOES', 13999.00, 'Women Originals, New'],
            ['TOKYO MARY JANE SNAKE PRINT SHOES', 9499.00, 'Women Originals, New'],
            ['JABBAR HI W SHOES', 9499.00, 'Women Originals, New'],
            ['JABBAR LO SHOE', 8999.00, 'Originals, 2 Colours, New'],

            // Second image (4 shoes, some with discounts)
            ['SUPERSTAR II SHOES', 8999.00, 'Women Originals, -35% off, Buy more save more'],
            ['TAEKWONDO SHOES', 5849.35, 'Women Originals, Buy more save more'],
            ['PREDATOR MUNDIAL SHOES', 6174.35, 'Originals, Buy more save more'],
            ['OZMILLEN SHOES', 5099.40, 'Originals, Buy more save more'],

            // Third image (4 shoes)
            ['RIVALRY LUX LOW SHOES', 5849.35, 'Originals, 2 Colours, -35% off (was 8999)'],
            ['TAEKWONDO LACE SHOES', 8999.00, 'Originals, 3 Colours'],
            ['STADT SHOES', 8999.00, 'Originals, 2 Colours'],
            ['STADT SHOES', 8999.00, 'Originals, 2 Colours'], // duplicate entry? we'll add a unique slug by adding -2 for the duplicate
        ];

        foreach ($products as $index => $product) {
            $slug = \Illuminate\Support\Str::slug($product[0]);
            // If duplicate slug (e.g., "stadt-shoes" appears twice), make it unique
            if ($index >= 10 && $product[0] === 'STADT SHOES') {
                $slug = $slug . '-2';
            }
            $shoes->products()->create([
                'name'        => $product[0],
                'slug'        => $slug,
                'description' => $product[2] ?? 'Women\'s shoes',
                'price'       => $product[1],
                'stock'       => rand(10, 50),
                'image'       => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500', // placeholder
            ]);
        }
    }
}