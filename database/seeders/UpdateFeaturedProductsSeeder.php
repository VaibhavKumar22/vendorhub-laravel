<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class UpdateFeaturedProductsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['name' => 'Handmade Leather Wallet', 'image' => 'products/wallet.png'],
            ['name' => 'Organic Arabica Coffee Beans', 'image' => 'products/coffee.png'],
            ['name' => 'Rustic Ceramic Coffee Mug', 'image' => 'products/mug.png'],
            ['name' => 'Soy Wax Lavender Candle', 'image' => 'products/candle.png'],
            ['name' => 'Vintage Brass Desk Lamp', 'image' => 'products/lamp.png'],
            ['name' => 'Woven Cotton Throw Blanket', 'image' => 'products/blanket.png'],
            ['name' => 'Artisan Wooden Cutting Board', 'image' => 'products/wallet.png'],
            ['name' => 'Handcrafted Silver Necklace', 'image' => 'products/lamp.png'],
            ['name' => 'Organic Honey Jar', 'image' => 'products/coffee.png'],
            ['name' => 'Premium Leather Notebook', 'image' => 'products/blanket.png']
        ];
        
        $products = Product::latest()->take(10)->get();
        
        foreach($products as $i => $product) {
            if (isset($data[$i])) {
                $product->update([
                    'name' => $data[$i]['name'],
                    'slug' => Str::slug($data[$i]['name'] . '-' . time()),
                    'image' => $data[$i]['image']
                ]);
            }
        }
        echo "Products updated successfully!\n";
    }
}
