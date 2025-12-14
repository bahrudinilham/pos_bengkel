<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Creates default admin and cashier users.
     */
    public function run(): void
    {
        // Create Admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@bengkel.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Cashier user
        User::create([
            'name' => 'Kasir',
            'email' => 'kasir@bengkel.com',
            'password' => Hash::make('password'),
            'role' => 'cashier',
        ]);
    }
}
