<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin DistribusiTracking',
            'email' => 'admin@distribusitracking.com',
            'password' => Hash::make('password'),
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);

        // Manager
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'manager@distribusitracking.com',
            'password' => Hash::make('password'),
            'role' => UserRole::Manager,
            'is_active' => true,
        ]);

        // Dispatcher
        User::create([
            'name' => 'Siti Rahayu',
            'email' => 'dispatcher@distribusitracking.com',
            'password' => Hash::make('password'),
            'role' => UserRole::Dispatcher,
            'is_active' => true,
        ]);

        // Driver users (will be linked to driver profiles)
        $drivers = [
            ['name' => 'Ahmad Hidayat', 'email' => 'driver1@distribusitracking.com'],
            ['name' => 'Rizki Pratama', 'email' => 'driver2@distribusitracking.com'],
            ['name' => 'Dedi Kurniawan', 'email' => 'driver3@distribusitracking.com'],
            ['name' => 'Eko Saputra', 'email' => 'driver4@distribusitracking.com'],
            ['name' => 'Faisal Rahman', 'email' => 'driver5@distribusitracking.com'],
        ];

        foreach ($drivers as $driver) {
            User::create([
                'name' => $driver['name'],
                'email' => $driver['email'],
                'password' => Hash::make('password'),
                'role' => UserRole::Driver,
                'is_active' => true,
            ]);
        }
    }
}
