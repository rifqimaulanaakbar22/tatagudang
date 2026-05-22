<?php

namespace Database\Factories;

use App\Models\Route;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Route>
 */
class RouteFactory extends Factory
{
    protected $model = Route::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $hubs = ['Jakarta Hub Central', 'Bekasi East Terminal', 'Tangerang West Depot', 'Bogor South Center', 'Depok North Hub'];
        $from = fake()->randomElement($hubs);
        $to = fake()->randomElement(array_diff($hubs, [$from]));
        
        $distance = rand(15, 65); // km
        $duration = $distance * rand(2, 4); // minutes (accounting for traffic)

        return [
            'name' => "Route {$from} to {$to}",
            'description' => "Standard logistics dispatch route from {$from} to {$to} serving residential and business centers.",
            'estimated_duration_minutes' => $duration,
            'estimated_distance_km' => $distance,
            'is_active' => true,
            'created_by' => User::factory()->admin(),
        ];
    }
}
