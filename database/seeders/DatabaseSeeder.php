<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Waiter User',
            'email' => 'waiter@example.com',
            'password' => 'password123',
            'role' => 'waiter',
        ]);

        User::create([
            'name' => 'Chef User',
            'email' => 'chef@example.com',
            'password' => 'password123',
            'role' => 'chef',
        ]);

        User::create([
            'name' => 'Cashier User',
            'email' => 'cashier@example.com',
            'password' => 'password123',
            'role' => 'cashier',
        ]);

        User::create([
            'name' => 'Manager User',
            'email' => 'manager@example.com',
            'password' => 'password123',
            'role' => 'manager',
        ]);
    }
}
