<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class MenClothesSeeder extends Seeder
{
    public function run()
    {
        // Ensure Men category exists
        $men = Category::firstOrCreate(['slug' => 'men'], ['name' => 'Men']);

        // Create Clothes subcategory under Men
        $clothes = Category::firstOrCreate([
            'slug' => 'men-clothes',
        ], [
            'name' => 'Clothes',
            'parent_id' => $men->id,
        ]);

        // Delete any existing products in this category (optional, if you want a clean slate)
        $clothes->products()->delete();

        // Add hoodie products (based on your images)
        $hoodies = [
            ['TREFOIL ESSENTIALS HOODIE FRENCH TERRY', 4599.00],
            ['SOFT LUX HOODIE', 6999.00],
            ['ANTHONY EDWARDS BELIEVE THAT HOODY', 6999.00],
            ['ORIGINALS SHOEMAKER GRAPHIC HOODIE', 8499.00],
            ['GRAPHIC HOODIE', 3249.50],      // -50% (display as discounted)
            ['ESSENTIALS 3-STRIPES FLEECE HOODIE', 5499.00],
            ['PRIMELIFT GRAPHIC HOODIE', 3574.35],  // -35%
            ['OWN THE RUN SPRAY DYE HOODIE UNITEFIT', 5199.35], // -35%
            ['ADIDAS ADICOLOR SPACER OVERSIZED HOODIE', 8999.00],
            ['ESSENTIALS TREFOIL FULL-ZIP HOODIE', 6999.00],
            ['DESIGNED FOR TRAINING HOODIE', 6999.00],
            ['ESSENTIALS 3-STRIPES FRENCH TERRY HOODIE', 4599.00],
        ];

        foreach ($hoodies as $hoodie) {
            $clothes->products()->create([
                'name'        => $hoodie[0],
                'slug'        => \Illuminate\Support\Str::slug($hoodie[0]),
                'description' => 'Men\'s hoodie from the collection',
                'price'       => $hoodie[1],
                'stock'       => rand(10, 50),
                'image'       => 'https://images.unsplash.com/photo-1578587018450-5cfb3e9b7b7c?w=500', // placeholder, you can change later
            ]);
        }
    }
}