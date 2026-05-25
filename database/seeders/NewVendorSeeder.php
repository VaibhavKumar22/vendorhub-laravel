<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Support\Facades\Hash;

class NewVendorSeeder extends Seeder
{
    public function run()
    {
        // Check if it already exists to avoid duplicates
        $user = User::where('email', 'newvendor@gmail.com')->first();
        if (!$user) {
            $user = User::create([
                'name' => 'Brand New Vendor',
                'email' => 'newvendor@gmail.com',
                'password' => Hash::make('passwordnewvendor'),
                'role' => 'vendor',
                'email_verified_at' => now(),
            ]);

            Vendor::create([
                'user_id' => $user->id,
                'shop_name' => 'The New Vendor Shop',
                'address' => '123 New Vendor Street',
                'description' => 'A brand new shop created for testing.',
            ]);
            
            echo "New vendor created successfully!\n";
        } else {
            echo "New vendor already exists!\n";
        }
    }
}
