<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create categories if they don't exist
        $categories = [
            'MEN'   => Category::firstOrCreate(['slug' => 'men'],   ['name' => 'Men']),
            'WOMEN' => Category::firstOrCreate(['slug' => 'women'], ['name' => 'Women']),
            'KIDS'  => Category::firstOrCreate(['slug' => 'kids'],  ['name' => 'Kids']),
            'SALE'  => Category::firstOrCreate(['slug' => 'sale'],  ['name' => 'Sale']),
        ];

        // 2. Define products with category key and external Unsplash images
        $products = [
            // Men
            ['Cosmic Ultraboost', 'Neon galaxy running shoes', 4500, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500', 'men', 50],
            ['UFO Samba OG', 'Classic leather sneakers', 3200, 'https://images.unsplash.com/photo-1581655353564-df123a1eb820?w=500', 'men', 30],
            ['Nebula NMD R1', 'Primeknit lifestyle sneakers', 4200, 'https://images.unsplash.com/photo-1575093833251-d6e63d55fe47?w=500', 'men', 25],
            ['Meteor Track Jacket', 'Lightweight training jacket', 2800, 'https://images.unsplash.com/photo-1542272604-787c3835535a?w=500', 'men', 40],
            ['Orbit Hoodie', 'Oversized galaxy hoodie', 2200, 'https://images.unsplash.com/photo-1520975954732-35dd2229965d?w=500', 'men', 35],
            ['Stellar Tee', 'Breathable training t-shirt', 1200, 'https://images.unsplash.com/photo-1584982751601-97dcc096659c?w=500', 'men', 60],
            ['Quantum Joggers', 'Tapered track pants', 1800, 'https://images.unsplash.com/photo-1543163528-0da48d554b91?w=500', 'men', 45],
            ['Nebula Snapback', 'Adjustable neon cap', 900, 'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=500', 'men', 70],
            // Women
            ['Luna Ultraboost', 'Women\'s responsive running', 4300, 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=500', 'women', 40],
            ['Stella Samba', 'Women\'s classic leather', 3100, 'https://images.unsplash.com/photo-1593778451990-0bb61eecb5d3?w=500', 'women', 28],
            ['Vega NMD', 'Women\'s lifestyle sneakers', 4100, 'https://images.unsplash.com/photo-1544716277-9fd98722b08c?w=500', 'women', 22],
            ['Cosmo Crop Top', 'Training crop top', 1100, 'https://images.unsplash.com/photo-1552673594-d42f996de9d3?w=500', 'women', 55],
            ['Galaxy Leggings', 'High-waist leggings', 1900, 'https://images.unsplash.com/photo-1544356463-91fd367340b8?w=500', 'women', 38],
            ['Nova Hoodie', 'Women\'s cropped hoodie', 2100, 'https://images.unsplash.com/photo-1487222474749-6d22fcea9e7b?w=500', 'women', 32],
            ['Orbit Sports Bra', 'Medium support bra', 1300, 'https://images.unsplash.com/photo-1583743817096-44b64d7a8e1e?w=500', 'women', 48],
            ['Luna Beanie', 'Soft knit beanie', 850, 'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=500', 'women', 65],
            // Kids
            ['Mini Ultraboost', 'Kids running shoes', 2500, 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=500', 'kids', 60],
            ['Kid Samba', 'Kids classic sneakers', 1800, 'https://images.unsplash.com/photo-1571019612992-8f1084ab100d?w=500', 'kids', 45],
            ['Junior NMD', 'Kids lifestyle shoes', 2200, 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=500', 'kids', 35],
            ['Kid Hoodie', 'Kids galaxy hoodie', 1400, 'https://images.unsplash.com/photo-1571019612992-8f1084ab100d?w=500', 'kids', 50],
            ['Junior Tee', 'Kids training t-shirt', 800, 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=500', 'kids', 75],
            ['Kid Track Pants', 'Kids joggers', 1100, 'https://images.unsplash.com/photo-1571019612992-8f1084ab100d?w=500', 'kids', 42],
            ['Mini Cap', 'Kids snapback', 600, 'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=500', 'kids', 80],
            ['Junior Socks', 'Crew socks 3-pack', 400, 'https://images.unsplash.com/photo-1602293589930-67f3c93e12f8?w=500', 'kids', 90],
            // Sale (discounted)
            ['Ultraboost 22', 'Last season - 30% OFF', 3150, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500', 'sale', 20],
            ['Samba Classic', 'Clearance - 40% OFF', 1920, 'https://images.unsplash.com/photo-1581655353564-df123a1eb820?w=500', 'sale', 15],
            ['NMD Sale', 'Final sale - 25% OFF', 3150, 'https://images.unsplash.com/photo-1575093833251-d6e63d55fe47?w=500', 'sale', 12],
            ['Hoodie Sale', 'Winter clearance', 1540, 'https://images.unsplash.com/photo-1520975954732-35dd2229965d?w=500', 'sale', 25],
            ['Tee Pack', '3-pack clearance', 840, 'https://images.unsplash.com/photo-1584982751601-97dcc096659c?w=500', 'sale', 30],
            ['Joggers Sale', 'End of line', 1260, 'https://images.unsplash.com/photo-1543163528-0da48d554b91?w=500', 'sale', 18],
            ['Cap Sale', 'Buy 1 get 1 50%', 630, 'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=500', 'sale', 40],
            ['Socks Sale', '5-pack $20', 280, 'https://images.unsplash.com/photo-1602293589930-67f3c93e12f8?w=500', 'sale', 55],
        ];

        // 3. Insert products
        foreach ($products as $data) {
            Product::create([
                'name'        => $data[0],
                'description' => $data[1],
                'price'       => $data[2],
                'image'       => $data[3],
                'category_id' => $categories[$data[4]]->id,
                'stock'       => $data[5],
                'slug'        => \Illuminate\Support\Str::slug($data[0]),
            ]);
        }

        $this->command->info('✅ 32 PRODUCTS ADDED! (Men:8, Women:8, Kids:8, Sale:8)');
    }
}     
