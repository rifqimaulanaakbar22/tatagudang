<?php

namespace Database\Seeders;

use App\Enums\VehicleStatus;
use App\Enums\VehicleType;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vehicles = [
            [
                'plate_number' => 'B 1234 ABC',
                'type' => VehicleType::Truck,
                'brand' => 'Mitsubishi',
                'model' => 'Colt Diesel FE 74',
                'year' => 2022,
                'capacity_kg' => 5000,
                'status' => VehicleStatus::Available,
            ],
            [
                'plate_number' => 'B 5678 DEF',
                'type' => VehicleType::Van,
                'brand' => 'Daihatsu',
                'model' => 'Gran Max Blind Van',
                'year' => 2023,
                'capacity_kg' => 1000,
                'status' => VehicleStatus::Available,
            ],
            [
                'plate_number' => 'B 9012 GHI',
                'type' => VehicleType::Pickup,
                'brand' => 'Toyota',
                'model' => 'Hilux',
                'year' => 2024,
                'capacity_kg' => 2500,
                'status' => VehicleStatus::Available,
            ],
            [
                'plate_number' => 'B 3456 JKL',
                'type' => VehicleType::Motorcycle,
                'brand' => 'Honda',
                'model' => 'Vario 160',
                'year' => 2024,
                'capacity_kg' => 20,
                'status' => VehicleStatus::Available,
            ],
            [
                'plate_number' => 'B 7890 MNO',
                'type' => VehicleType::Truck,
                'brand' => 'Isuzu',
                'model' => 'Elf NMR 71',
                'year' => 2023,
                'capacity_kg' => 4000,
                'status' => VehicleStatus::Maintenance,
                'notes' => 'Scheduled maintenance - brake pads replacement',
            ],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }
    }
}
