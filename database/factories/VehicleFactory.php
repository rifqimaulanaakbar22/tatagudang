<?php

namespace Database\Factories;

use App\Models\Vehicle;
use App\Enums\VehicleType;
use App\Enums\VehicleStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    protected $model = Vehicle::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $vehicleTypes = [
            [
                'type' => VehicleType::Truck,
                'brands' => ['Hino', 'Mitsubishi Fuso', 'Isuzu'],
                'models' => ['Ranger', 'Dutro', 'Fighter', 'ELF', 'Giga'],
                'capacity' => [4000, 8000],
            ],
            [
                'type' => VehicleType::Van,
                'brands' => ['Daihatsu', 'Toyota', 'Suzuki'],
                'models' => ['Gran Max Van', 'HiAce', 'Carry Van'],
                'capacity' => [800, 1500],
            ],
            [
                'type' => VehicleType::Pickup,
                'brands' => ['Mitsubishi', 'Suzuki', 'Daihatsu'],
                'models' => ['L300', 'Carry Pickup', 'Gran Max Pickup'],
                'capacity' => [1000, 2000],
            ],
            [
                'type' => VehicleType::Motorcycle,
                'brands' => ['Honda', 'Yamaha'],
                'models' => ['Supra X', 'Vario 150', 'NMAX', 'Jupiter MX'],
                'capacity' => [50, 100],
            ]
        ];

        $v = fake()->randomElement($vehicleTypes);
        $brand = fake()->randomElement($v['brands']);
        $model = fake()->randomElement($v['models']);
        $capacity = rand($v['capacity'][0], $v['capacity'][1]);

        // Generate Indonesian Plate Number (e.g. B 9312 TZA)
        $regions = ['B', 'F', 'D', 'T']; // Jabodetabek region prefixes
        $prefix = fake()->randomElement($regions);
        $number = rand(1000, 9999);
        $suffix = fake()->lexify('???');
        $plateNumber = "{$prefix} {$number} " . strtoupper($suffix);

        return [
            'plate_number' => $plateNumber,
            'type' => $v['type'],
            'brand' => $brand,
            'model' => $model,
            'year' => rand(2018, 2025),
            'capacity_kg' => $capacity,
            'status' => fake()->randomElement(VehicleStatus::cases()),
            'notes' => fake()->optional(0.2)->sentence(),
        ];
    }
}
