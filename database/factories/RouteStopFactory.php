<?php

namespace Database\Factories;

use App\Models\RouteStop;
use App\Models\Route;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RouteStop>
 */
class RouteStopFactory extends Factory
{
    protected $model = RouteStop::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $customer = Customer::factory()->create();

        return [
            'route_id' => Route::factory(),
            'customer_id' => $customer->id,
            'stop_order' => rand(1, 5),
            'address' => $customer->address,
            'latitude' => $customer->latitude,
            'longitude' => $customer->longitude,
            'estimated_arrival_minutes' => rand(30, 180),
            'notes' => fake()->optional(0.3)->sentence(),
        ];
    }
}
