<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Vendor;
use App\Models\Category;
use Illuminate\Support\Str;

class FeaturedProductSeeder extends Seeder
{
    public function run()
    {
        $vendor = Vendor::first();
        $category = Category::first();

        if (!$vendor || !$category) {
            echo "Missing vendor or category. Cannot seed.\n";
            return;
        }

        for ($i = 1; $i <= 10; $i++) {
            Product::create([
                'vendor_id' => $vendor->id,
                'category_id' => $category->id,
                'name' => 'Featured Product ' . $i,
                'slug' => Str::slug('Featured Product ' . time() . '-' . $i),
                'description' => 'Amazing new featured product specifically added for the dashboard display. Get it while it lasts!',
                'price' => rand(10, 100) + 0.99,
                'stock' => rand(10, 50),
            ]);
        }
        
        echo "10 featured products created successfully.\n";
    }
}
