<?php

namespace Database\Factories;

use App\Models\DriverLocation;
use App\Models\Driver;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DriverLocation>
 */
class DriverLocationFactory extends Factory
{
    protected $model = DriverLocation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Jabodetabek focus
        $centerLat = -6.2088;
        $centerLng = 106.8456;

        return [
            'driver_id' => Driver::factory(),
            'latitude' => $centerLat + (rand(-1500, 1500) / 10000),
            'longitude' => $centerLng + (rand(-1500, 1500) / 10000),
            'speed' => rand(0, 80), // km/h
            'heading' => rand(0, 359), // degrees
            'accuracy' => rand(3, 15), // meters
            'recorded_at' => now()->subMinutes(rand(0, 120)),
        ];
    }
}
