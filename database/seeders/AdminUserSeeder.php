<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $admin = User::where('role', 'admin')->first();
        
        if ($admin) {
            $admin->update([
                'email' => 'admin@gmail.com',
                'password' => Hash::make('adminpassword')
            ]);
            echo "Admin credentials updated successfully!\n";
        } else {
            User::create([
                'name' => 'System Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('adminpassword'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
            echo "Admin user created successfully!\n";
        }
    }
}
