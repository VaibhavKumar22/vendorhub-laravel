<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $vendorUser = \App\Models\User::factory()->create([
            'name' => 'Vendor User',
            'email' => 'vendor@example.com',
            'password' => bcrypt('password'),
            'role' => 'vendor',
        ]);

        $customer = \App\Models\User::factory()->create([
            'name' => 'Customer User',
            'email' => 'customer@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $vendor = \App\Models\Vendor::create([
            'user_id' => $vendorUser->id,
            'shop_name' => 'Vendor Electronics',
            'description' => 'Best electronics shop',
            'address' => '123 Vendor St, City',
        ]);

        $category1 = \App\Models\Category::create(['name' => 'Electronics', 'slug' => 'electronics']);
        $category2 = \App\Models\Category::create(['name' => 'Clothing', 'slug' => 'clothing']);

        \App\Models\Product::create([
            'vendor_id' => $vendor->id,
            'category_id' => $category1->id,
            'name' => 'Smartphone',
            'slug' => 'smartphone',
            'description' => 'A powerful smartphone',
            'price' => 599.99,
            'stock' => 10,
        ]);

        \App\Models\Product::create([
            'vendor_id' => $vendor->id,
            'category_id' => $category2->id,
            'name' => 'T-Shirt',
            'slug' => 't-shirt',
            'description' => 'Cotton T-Shirt',
            'price' => 19.99,
            'stock' => 50,
        ]);
    }
}
