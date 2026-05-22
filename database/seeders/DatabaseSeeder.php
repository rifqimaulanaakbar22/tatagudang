<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed base users/entities first
        $this->call([
            UserSeeder::class,
            CustomerSeeder::class,
            VehicleSeeder::class,
            ShipmentSeeder::class,
        ]);

        // 2. Populate extra realistic dummy data using Laravel Factories
        
        // Fetch existing records for clean reference-looping
        $dispatchers = \App\Models\User::where('role', \App\Enums\UserRole::Dispatcher)->get();
        $admins = \App\Models\User::where('role', \App\Enums\UserRole::Admin)->get();

        // Create some additional vehicles, drivers, and customers
        \App\Models\Vehicle::factory(10)->create();
        \App\Models\Driver::factory(8)->create();
        \App\Models\Customer::factory(15)->create();

        // Regather all to mix base records with factory records
        $allDrivers = \App\Models\Driver::all();
        $allCustomers = \App\Models\Customer::all();
        
        // Create route networks
        $routes = \App\Models\Route::factory(6)->create([
            'created_by' => fn() => $admins->random()->id,
        ]);

        foreach ($routes as $route) {
            // Add 3-5 stops to each route
            $stopsCount = rand(3, 5);
            for ($i = 1; $i <= $stopsCount; $i++) {
                \App\Models\RouteStop::factory()->create([
                    'route_id' => $route->id,
                    'stop_order' => $i,
                    'customer_id' => $allCustomers->random()->id,
                ]);
            }
        }

        // Generate 40 additional dynamic shipments
        \App\Models\Shipment::factory(40)->create([
            'customer_id' => fn() => $allCustomers->random()->id,
            'driver_id' => fn($attributes) => in_array($attributes['status'], [
                \App\Enums\ShipmentStatus::Assigned,
                \App\Enums\ShipmentStatus::PickedUp,
                \App\Enums\ShipmentStatus::InTransit,
                \App\Enums\ShipmentStatus::Arrived,
                \App\Enums\ShipmentStatus::Delivered
            ]) ? $allDrivers->random()->id : null,
            'route_id' => fn() => $routes->random()->id,
            'created_by' => fn() => $dispatchers->merge($admins)->random()->id,
        ]);

        // Generate location telemetry history for active drivers (for the tracking map!)
        $activeDrivers = \App\Models\Driver::all();
        foreach ($activeDrivers as $driver) {
            // Generate a trail of 5 locations for each driver
            for ($i = 5; $i >= 1; $i--) {
                \App\Models\DriverLocation::factory()->create([
                    'driver_id' => $driver->id,
                    'recorded_at' => now()->subMinutes($i * 15),
                ]);
            }
        }
    }
}
