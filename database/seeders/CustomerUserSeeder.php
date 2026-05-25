<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CustomerUserSeeder extends Seeder
{
    public function run()
    {
        $customer = User::where('role', 'customer')->first();
        
        if ($customer) {
            $customer->update([
                'email' => 'customer@gmail.com',
                'password' => Hash::make('passwordcustomer')
            ]);
            echo "Customer credentials updated successfully!\n";
        } else {
            User::create([
                'name' => 'Test Customer',
                'email' => 'customer@gmail.com',
                'password' => Hash::make('passwordcustomer'),
                'role' => 'customer',
                'email_verified_at' => now(),
            ]);
            echo "Customer user created successfully!\n";
        }
    }
}
