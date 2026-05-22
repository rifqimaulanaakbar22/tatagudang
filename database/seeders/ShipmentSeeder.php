<?php

namespace Database\Seeders;

use App\Enums\DriverStatus;
use App\Enums\ShipmentPriority;
use App\Enums\ShipmentStatus;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\TrackingHistory;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class ShipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create driver profiles
        $driverUsers = User::where('role', 'driver')->get();
        $vehicles = Vehicle::where('status', '!=', 'maintenance')->get();

        $drivers = [];
        foreach ($driverUsers as $index => $user) {
            $drivers[] = Driver::create([
                'user_id' => $user->id,
                'vehicle_id' => $vehicles[$index]->id ?? null,
                'phone' => '08' . rand(100000000, 999999999),
                'license_number' => 'SIM-' . strtoupper(substr(md5($user->id), 0, 8)),
                'license_expiry' => now()->addYears(rand(1, 3)),
                'status' => $index < 2 ? DriverStatus::OnDelivery : DriverStatus::Available,
                'is_active' => true,
            ]);
        }

        $customers = Customer::all();
        $adminUser = User::where('role', 'admin')->first();
        $warehouseAddress = 'Gudang Pusat, Jl. Industri Raya No. 1, Cakung, Jakarta Timur';

        $statuses = ShipmentStatus::cases();
        $priorities = ShipmentPriority::cases();
        $itemNames = [
            'Beras Premium 5kg', 'Minyak Goreng 2L', 'Gula Pasir 1kg',
            'Tepung Terigu 1kg', 'Kopi Sachet (Box)', 'Mie Instan (Karton)',
            'Air Mineral (Karton)', 'Sabun Cuci 1kg', 'Deterjen Bubuk 1kg',
            'Susu UHT (Karton)', 'Telur Ayam (Tray)', 'Snack Ringan (Box)',
            'Saus Sambal (Box)', 'Kecap Manis (Box)', 'Margarin (Box)',
            'Tissue (Pack)', 'Obat-obatan', 'Vitamin Pack',
            'Spare Parts Elektronik', 'Alat Tulis Kantor',
        ];

        // Create 50 shipments with varied statuses
        for ($i = 0; $i < 50; $i++) {
            $status = $statuses[array_rand($statuses)];
            $customer = $customers->random();
            $driver = $drivers[array_rand($drivers)];
            $priority = $priorities[array_rand($priorities)];
            $scheduledDate = now()->subDays(rand(0, 14))->addDays(rand(0, 7));

            $shipmentData = [
                'tracking_number' => Shipment::generateTrackingNumber(),
                'status' => $status,
                'customer_id' => $customer->id,
                'created_by' => $adminUser->id,
                'origin_address' => $warehouseAddress,
                'origin_latitude' => -6.1920,
                'origin_longitude' => 106.9200,
                'destination_address' => $customer->address . ', ' . $customer->city,
                'destination_latitude' => $customer->latitude,
                'destination_longitude' => $customer->longitude,
                'scheduled_date' => $scheduledDate,
                'priority' => $priority,
                'notes' => rand(0, 1) ? 'Handle with care' : null,
            ];

            // Only assign driver if status is beyond pending
            if ($status !== ShipmentStatus::Pending) {
                $shipmentData['driver_id'] = $driver->id;
            }

            // Set timestamps based on status
            if (in_array($status, [ShipmentStatus::PickedUp, ShipmentStatus::InTransit, ShipmentStatus::Arrived, ShipmentStatus::Delivered])) {
                $shipmentData['picked_up_at'] = $scheduledDate->copy()->addHours(rand(7, 9));
            }
            if ($status === ShipmentStatus::Delivered) {
                $shipmentData['delivered_at'] = $scheduledDate->copy()->addHours(rand(10, 16));
            }
            if ($status === ShipmentStatus::Failed) {
                $shipmentData['failure_reason'] = collect([
                    'Customer not available',
                    'Wrong address',
                    'Rejected by customer',
                    'Access road blocked',
                ])->random();
            }

            $shipment = Shipment::withoutEvents(function () use ($shipmentData) {
                return Shipment::create($shipmentData);
            });

            // Create 1-5 items per shipment
            $itemCount = rand(1, 5);
            $totalWeight = 0;
            $totalQty = 0;

            for ($j = 0; $j < $itemCount; $j++) {
                $qty = rand(1, 20);
                $weight = round(rand(1, 50) * 0.5, 2);
                $totalWeight += $qty * $weight;
                $totalQty += $qty;

                ShipmentItem::create([
                    'shipment_id' => $shipment->id,
                    'name' => $itemNames[array_rand($itemNames)],
                    'quantity' => $qty,
                    'weight_kg' => $weight,
                    'unit' => collect(['pcs', 'kg', 'box', 'pack'])->random(),
                ]);
            }

            $shipment->update([
                'total_items' => $totalQty,
                'total_weight_kg' => $totalWeight,
            ]);

            // Create tracking history entries
            $this->createTrackingHistory($shipment, $status, $adminUser->id);
        }
    }

    /**
     * Create tracking history entries based on current status.
     */
    private function createTrackingHistory(Shipment $shipment, ShipmentStatus $currentStatus, int $adminId): void
    {
        $statusFlow = [
            ShipmentStatus::Pending,
            ShipmentStatus::Assigned,
            ShipmentStatus::PickedUp,
            ShipmentStatus::InTransit,
            ShipmentStatus::Arrived,
            ShipmentStatus::Delivered,
        ];

        $descriptions = [
            ShipmentStatus::Pending->value => 'Shipment created and awaiting assignment',
            ShipmentStatus::Assigned->value => 'Driver assigned for pickup',
            ShipmentStatus::PickedUp->value => 'Package picked up from warehouse',
            ShipmentStatus::InTransit->value => 'Package in transit to destination',
            ShipmentStatus::Arrived->value => 'Driver arrived at destination',
            ShipmentStatus::Delivered->value => 'Package delivered successfully',
            ShipmentStatus::Failed->value => $shipment->failure_reason ?? 'Delivery failed',
            ShipmentStatus::Returned->value => 'Package returned to warehouse',
        ];

        $baseTime = $shipment->created_at ?? now()->subHours(rand(1, 48));

        // For failed/returned, track up to the point of failure
        if ($currentStatus === ShipmentStatus::Failed) {
            $statusFlow = [ShipmentStatus::Pending, ShipmentStatus::Assigned, ShipmentStatus::PickedUp, ShipmentStatus::InTransit, ShipmentStatus::Failed];
        } elseif ($currentStatus === ShipmentStatus::Returned) {
            $statusFlow = [ShipmentStatus::Pending, ShipmentStatus::Assigned, ShipmentStatus::PickedUp, ShipmentStatus::InTransit, ShipmentStatus::Failed, ShipmentStatus::Returned];
        }

        foreach ($statusFlow as $idx => $flowStatus) {
            TrackingHistory::create([
                'shipment_id' => $shipment->id,
                'status' => $flowStatus,
                'description' => $descriptions[$flowStatus->value] ?? "Status: {$flowStatus->getLabel()}",
                'recorded_by' => $adminId,
                'created_at' => $baseTime->copy()->addMinutes($idx * rand(30, 120)),
                'updated_at' => $baseTime->copy()->addMinutes($idx * rand(30, 120)),
            ]);

            // Stop if we've reached the current status
            if ($flowStatus === $currentStatus) {
                break;
            }
        }
    }
}
