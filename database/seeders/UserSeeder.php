<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin@gmail.com'),
            'contact' => '09484883094',
            'address' => 'San Vicente',
            'role' => 'admin',
        ]);

        // Resident user
        User::create([
            'name' => 'resident',
            'email' => 'resident@gmail.com',
            'password' => Hash::make('resident@gmail.com'),
            'contact' => '09484883094',
            'address' => 'San Vicente',
            'role' => 'resident',
        ]);
    }
}
