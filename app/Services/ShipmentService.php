<?php

namespace App\Services;

use App\Enums\ShipmentStatus;
use App\Models\Driver;
use App\Models\Shipment;
use App\Models\TrackingHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ShipmentService
{
    /**
     * Assign a driver to a shipment.
     */
    public function assignDriver(Shipment $shipment, Driver $driver): Shipment
    {
        return DB::transaction(function () use ($shipment, $driver) {
            $shipment->update([
                'driver_id' => $driver->id,
                'status' => ShipmentStatus::Assigned,
            ]);

            TrackingHistory::create([
                'shipment_id' => $shipment->id,
                'status' => ShipmentStatus::Assigned,
                'description' => "Shipment assigned to driver: {$driver->user->name}",
                'recorded_by' => Auth::id(),
            ]);

            // Update driver status
            $driver->update(['status' => 'on_delivery']);

            return $shipment->fresh();
        });
    }

    /**
     * Update shipment status with validation and tracking history.
     */
    public function updateStatus(
        Shipment $shipment,
        ShipmentStatus $newStatus,
        ?string $description = null,
        ?float $latitude = null,
        ?float $longitude = null,
        ?string $locationName = null,
        ?string $failureReason = null,
    ): Shipment {
        // Validate the status transition
        if (!$shipment->status->canTransitionTo($newStatus)) {
            throw new \InvalidArgumentException(
                "Cannot transition from {$shipment->status->getLabel()} to {$newStatus->getLabel()}"
            );
        }

        return DB::transaction(function () use ($shipment, $newStatus, $description, $latitude, $longitude, $locationName, $failureReason) {
            $updateData = ['status' => $newStatus];

            // Set timestamps based on status
            if ($newStatus === ShipmentStatus::PickedUp) {
                $updateData['picked_up_at'] = now();
            } elseif ($newStatus === ShipmentStatus::Delivered) {
                $updateData['delivered_at'] = now();
            } elseif ($newStatus === ShipmentStatus::Failed && $failureReason) {
                $updateData['failure_reason'] = $failureReason;
            }

            $shipment->update($updateData);

            // Create tracking history entry
            TrackingHistory::create([
                'shipment_id' => $shipment->id,
                'status' => $newStatus,
                'description' => $description ?? "Status changed to {$newStatus->getLabel()}",
                'latitude' => $latitude,
                'longitude' => $longitude,
                'location_name' => $locationName,
                'recorded_by' => Auth::id(),
            ]);

            // If delivered or failed/returned, free up the driver
            if (in_array($newStatus, [ShipmentStatus::Delivered, ShipmentStatus::Failed, ShipmentStatus::Returned])) {
                $this->checkAndFreeDriver($shipment);
            }

            return $shipment->fresh();
        });
    }

    /**
     * Free up a driver if they have no more active shipments.
     */
    protected function checkAndFreeDriver(Shipment $shipment): void
    {
        if (!$shipment->driver_id) {
            return;
        }

        $activeCount = Shipment::where('driver_id', $shipment->driver_id)
            ->whereNotIn('status', [
                ShipmentStatus::Delivered,
                ShipmentStatus::Failed,
                ShipmentStatus::Returned,
                ShipmentStatus::Pending,
            ])
            ->where('id', '!=', $shipment->id)
            ->count();

        if ($activeCount === 0) {
            $shipment->driver->update(['status' => 'available']);
        }
    }

    /**
     * Get dashboard statistics.
     */
    public function calculateStats(): array
    {
        return [
            'today' => [
                'total' => Shipment::today()->count(),
                'delivered' => Shipment::today()->byStatus(ShipmentStatus::Delivered)->count(),
                'pending' => Shipment::today()->byStatus(ShipmentStatus::Pending)->count(),
                'failed' => Shipment::today()->byStatus(ShipmentStatus::Failed)->count(),
            ],
            'week' => [
                'total' => Shipment::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                'delivered' => Shipment::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                    ->byStatus(ShipmentStatus::Delivered)->count(),
            ],
            'month' => [
                'total' => Shipment::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
                'delivered' => Shipment::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)
                    ->byStatus(ShipmentStatus::Delivered)->count(),
            ],
            'active_drivers' => Driver::where('status', 'on_delivery')->count(),
            'in_progress' => Shipment::inProgress()->count(),
        ];
    }
}
