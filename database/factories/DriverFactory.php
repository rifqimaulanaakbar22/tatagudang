<?php

namespace Database\Factories;

use App\Models\Driver;
use App\Models\User;
use App\Models\Vehicle;
use App\Enums\DriverStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Driver>
 */
class DriverFactory extends Factory
{
    protected $model = Driver::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->driver(),
            'vehicle_id' => Vehicle::factory(),
            'phone' => '08' . fake()->numerify('##########'),
            'license_number' => fake()->numerify('################'),
            'license_expiry' => fake()->dateTimeBetween('+1 year', '+5 years')->format('Y-m-d'),
            'status' => fake()->randomElement(DriverStatus::cases()),
            'is_active' => true,
        ];
    }
}
