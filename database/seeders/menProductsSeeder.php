<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class NewProductsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure the Men category exists
        $men = Category::firstOrCreate(['slug' => 'men'], ['name' => 'Men']);

        // 2. Create subcategories under Men (if they don't exist)
        $originals = Category::firstOrCreate(
            ['slug' => 'originals'],
            ['name' => 'Originals', 'parent_id' => $men->id]
        );
        $running = Category::firstOrCreate(
            ['slug' => 'running'],
            ['name' => 'Running', 'parent_id' => $men->id]
        );

        // 3. Delete all existing cart items and products (respecting foreign keys)
        \App\Models\CartItem::query()->delete();   // Remove all cart items first
        Product::query()->delete();               // Now safe to delete all products

        // 4. Insert new products
        $products = [
            // Originals
            [
                'name' => 'ADIZERO GOUKANA SHOES',
                'description' => 'Originals',
                'price' => 9499.00,
                'image' => 'https://assets.adidas.com/images/w_450,f_auto,q_auto/98b22e47e2424062bf5bdb02c0fd82c0_9366/KJ7379_00_plp_standard.jpg',
                'category_id' => $originals->id,
                'stock' => 50,
            ],
            [
                'name' => 'ADILETTE OG CF SLIDES',
                'description' => 'Originals, 2 Colours',
                'price' => 2799.00,
                'image' => 'https://www.adidas.com.eg/en/adilette-og-cf-slides/IH6878.html',
                'category_id' => $originals->id,
                'stock' => 40,
            ],
            [
                'name' => 'JABBAR LO SHOE',
                'description' => 'Originals, 2 Colours',
                'price' => 8999.00,
                'image' => 'https://images.unsplash.com/photo-1575093833251-d6e63d55fe47?w=500',
                'category_id' => $originals->id,
                'stock' => 30,
            ],
            [
                'name' => 'JABBAR LO SHOES',
                'description' => 'Originals, New',
                'price' => 8999.00,
                'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535a?w=500',
                'category_id' => $originals->id,
                'stock' => 25,
            ],
            [
                'name' => 'MEGARIDE SHOES',
                'description' => 'Originals',
                'price' => 12999.00,
                'image' => 'https://images.unsplash.com/photo-1520975954732-35dd2229965d?w=500',
                'category_id' => $originals->id,
                'stock' => 20,
            ],
            [
                'name' => 'SAMBA ADV SHOES',
                'description' => 'Men Originals',
                'price' => 9999.00,
                'image' => 'https://images.unsplash.com/photo-1584982751601-97dcc096659c?w=500',
                'category_id' => $originals->id,
                'stock' => 35,
            ],
            [
                'name' => 'ADISTAR XLG 2.0 SHOES',
                'description' => 'Originals',
                'price' => 10999.00,
                'image' => 'https://images.unsplash.com/photo-1543163528-0da48d554b91?w=500',
                'category_id' => $originals->id,
                'stock' => 28,
            ],
            [
                'name' => 'NY 90 SHOES',
                'description' => 'Men Originals',
                'price' => 4899.30,
                'image' => 'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=500',
                'category_id' => $originals->id,
                'stock' => 45,
            ],
            // Running
            [
                'name' => 'GALAXY 7 RUNNING SHOES',
                'description' => 'Men Running, 4 Colours',
                'price' => 4199.00,
                'image' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=500',
                'category_id' => $running->id,
                'stock' => 60,
            ],
            [
                'name' => 'DURAMO SL 2 RUNNING SHOES',
                'description' => 'Men Running, 5 Colours',
                'price' => 3849.30,
                'image' => 'https://images.unsplash.com/photo-1593778451990-0bb61eecb5d3?w=500',
                'category_id' => $running->id,
                'stock' => 55,
            ],
            [
                'name' => 'ADIZERO EVO SL SHOES',
                'description' => 'Men Running, 3 Colours',
                'price' => 11999.00,
                'image' => 'https://images.unsplash.com/photo-1544716277-9fd98722b08c?w=500',
                'category_id' => $running->id,
                'stock' => 42,
            ],
            [
                'name' => 'RUNFALCON 5 RUNNING SHOES',
                'description' => 'Men Running, 5 Colours',
                'price' => 4599.00,
                'image' => 'https://images.unsplash.com/photo-1552673594-d42f996de9d3?w=500',
                'category_id' => $running->id,
                'stock' => 70,
            ],
        ];

        foreach ($products as $productData) {
            Product::create([
                'name'        => $productData['name'],
                'slug'        => \Illuminate\Support\Str::slug($productData['name']),
                'description' => $productData['description'],
                'price'       => $productData['price'],
                'image'       => $productData['image'],
                'category_id' => $productData['category_id'],
                'stock'       => $productData['stock'],
            ]);
        }

        $this->command->info('✅ All old products removed. New products added (Originals: 8, Running: 4).');
    }
}