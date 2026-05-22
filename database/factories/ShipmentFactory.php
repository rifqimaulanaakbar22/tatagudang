<?php

namespace Database\Factories;

use App\Models\Shipment;
use App\Models\Driver;
use App\Models\Customer;
use App\Models\Route;
use App\Models\User;
use App\Enums\ShipmentStatus;
use App\Enums\ShipmentPriority;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Shipment>
 */
class ShipmentFactory extends Factory
{
    protected $model = Shipment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement(ShipmentStatus::cases());
        $priority = fake()->randomElement(ShipmentPriority::cases());

        $customer = Customer::factory()->create();

        $warehouses = [
            ['name' => 'LogiDispatch Central Warehouse, Cilincing', 'lat' => -6.1214, 'lng' => 106.9602],
            ['name' => 'Marunda Logistics Hub, Jakarta Utara', 'lat' => -6.1154, 'lng' => 106.9782],
            ['name' => 'Halim Cargo Depot, Jakarta Timur', 'lat' => -6.2625, 'lng' => 106.8824],
            ['name' => 'Cikarang Dry Port, Jawa Barat', 'lat' => -6.2912, 'lng' => 107.1685]
        ];
        $warehouse = fake()->randomElement($warehouses);

        $scheduledDate = fake()->dateTimeBetween('-7 days', '+7 days')->format('Y-m-d');
        
        $pickedUpAt = null;
        $deliveredAt = null;
        $failureReason = null;

        if (in_array($status, [ShipmentStatus::PickedUp, ShipmentStatus::InTransit, ShipmentStatus::Arrived, ShipmentStatus::Delivered])) {
            $pickedUpAt = fake()->dateTimeBetween($scheduledDate . ' 08:00:00', $scheduledDate . ' 12:00:00');
        }

        if ($status === ShipmentStatus::Delivered) {
            $deliveredAt = fake()->dateTimeBetween($pickedUpAt, $scheduledDate . ' 17:00:00');
        } elseif ($status === ShipmentStatus::Failed) {
            $failureReason = fake()->randomElement(['Receiver not at home', 'Address not found', 'Traffic accident/vehicle breakdown', 'Weather conditions']);
        }

        return [
            'status' => $status,
            'driver_id' => in_array($status, [ShipmentStatus::Assigned, ShipmentStatus::PickedUp, ShipmentStatus::InTransit, ShipmentStatus::Arrived, ShipmentStatus::Delivered, ShipmentStatus::Failed]) 
                ? Driver::factory() 
                : null,
            'customer_id' => $customer->id,
            'route_id' => Route::factory(),
            'created_by' => User::factory()->dispatcher(),
            'origin_address' => $warehouse['name'],
            'origin_latitude' => $warehouse['lat'],
            'origin_longitude' => $warehouse['lng'],
            'destination_address' => $customer->getFullAddressAttribute(),
            'destination_latitude' => $customer->latitude,
            'destination_longitude' => $customer->longitude,
            'scheduled_date' => $scheduledDate,
            'picked_up_at' => $pickedUpAt,
            'delivered_at' => $deliveredAt,
            'total_weight_kg' => rand(10, 500) / 10,
            'total_items' => rand(1, 15),
            'priority' => $priority,
            'notes' => fake()->optional(0.3)->sentence(),
            'failure_reason' => $failureReason,
        ];
    }
}
