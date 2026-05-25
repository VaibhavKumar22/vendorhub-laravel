<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class DeleteOldProductsSeeder extends Seeder
{
    public function run()
    {
        $keepIds = Product::latest()->take(10)->pluck('id');
        $deleted = Product::whereNotIn('id', $keepIds)->delete();
        echo "$deleted old products deleted successfully.\n";
    }
}
