<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class VendorUserSeeder extends Seeder
{
    public function run()
    {
        $vendor = User::where('role', 'vendor')->first();
        
        if ($vendor) {
            $vendor->update([
                'email' => 'vendor@gmail.com',
                'password' => Hash::make('passwordvendor')
            ]);
            echo "Vendor credentials updated successfully!\n";
        } else {
            User::create([
                'name' => 'Test Vendor',
                'email' => 'vendor@gmail.com',
                'password' => Hash::make('passwordvendor'),
                'role' => 'vendor',
                'email_verified_at' => now(),
            ]);
            echo "Vendor user created successfully!\n";
        }
    }
}
