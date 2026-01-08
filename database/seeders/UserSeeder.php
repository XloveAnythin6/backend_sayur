<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'username' => 'admin',
            'full_name' => 'System Administrator',
            'role' => 'admin',
            'password' => Hash::make('admin123'),
            'last_login' => now(),
        ]);

        // Create staff user
        User::create([
            'username' => 'staff',
            'full_name' => 'Staff Member',
            'role' => 'staff',
            'password' => Hash::make('staff123'),
            'last_login' => now(),
        ]);

        // Create test customers
        $customers = [
            [
                'username' => 'john_doe',
                'full_name' => 'John Doe',
                'role' => 'staff',
                'password' => Hash::make('password123'),
            ],
            [
                'username' => 'jane_smith',
                'full_name' => 'Jane Smith',
                'role' => 'staff',
                'password' => Hash::make('password123'),
            ],
            [
                'username' => 'bob_wilson',
                'full_name' => 'Bob Wilson',
                'role' => 'staff',
                'password' => Hash::make('password123'),
            ],
        ];

        foreach ($customers as $customer) {
            User::create($customer);
        }
    }
}
