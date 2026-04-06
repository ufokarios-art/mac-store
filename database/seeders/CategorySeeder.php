<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        // Men category (parent)
        $men = Category::create([
            'name' => 'Men',
            'slug' => 'men',
            'description' => "You've got options with adidas men's shoes. Browse all the styles including casual sneakers, high-performance running shoes and comfy post-workout slides."
        ]);

        // Subcategories under Men
        Category::create(['name' => 'Originals Shoes', 'slug' => 'originals-shoes', 'parent_id' => $men->id]);
        Category::create(['name' => 'Running Shoes',   'slug' => 'running-shoes',   'parent_id' => $men->id]);
        Category::create(['name' => 'Sneakers',       'slug' => 'sneakers',       'parent_id' => $men->id]);
        Category::create(['name' => 'Slides',         'slug' => 'slides',         'parent_id' => $men->id]);
        Category::create(['name' => 'Outdoor Shoes',  'slug' => 'outdoor-shoes',  'parent_id' => $men->id]);
    }
}